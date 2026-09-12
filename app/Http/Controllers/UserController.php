<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function listUsers(Request $request)
    {
        $users = User::with(['roles', 'province', 'country', 'city'])
            ->orderBy('first_name', 'asc')
            ->orderBy('last_name', 'asc')
            ->paginate($request->rows);
        return $users;
    }

    public function updateProfileImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,jpg,png|max:1024',
        ]);

        $user = auth('api')->user();

        $profile = $user->profile;

        if (!$profile) {
            return response()->json([
                'status' => 404,
                'message' => 'پروفایل کاربر یافت نشد',
            ], 404);
        }

        $file = $request->file('image');

        $fileName = 'image_' . time() . '.' . $file->getClientOriginalExtension();

        // حذف تصویر قبلی
        $oldFileName = $profile->image;

        // ذخیره تصویر جدید
        $file->storeAs('profile_images', $fileName, 'public');

        // آپدیت دیتابیس
        $profile->update([
            'image' => $fileName,
        ]);

        // حذف تصویر قبلی بعد از موفقیت
        if (
            !empty($oldFileName) &&
            Storage::disk('public')->exists('profile_images/' . $oldFileName)
        ) {
            Storage::disk('public')->delete('profile_images/' . $oldFileName);
        }

        $user = $user->fresh(['profile']);

        return response()->json([
            'status' => 200,
            'message' => 'تصویر پروفایل با موفقیت بروزرسانی شد',
            'user' => $user,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'regex:/^[\pL\s\-\x{200c}]+$/u', 'max:100'],
            'last_name' => ['required', 'regex:/^[\pL\s\-\x{200c}]+$/u', 'max:100'],

            'province_id' => ['required', 'integer', 'exists:provinces,id'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],

            'address' => ['required', 'max:255'],
            'zip_code' => ['required'],
        ]);

        $user = auth('api')->user();

        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
        ]);

        $user->profile->update([
            'province_id' => $request->province_id,
            'city_id' => $request->city_id,
            'address' => $request->address,
            'zip_code' => $request->zip_code,
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'اطلاعات پروفایل با موفقیت بروزرسانی شد',
            'user' => $user->load('profile'),
        ]);
    }

    public function updateUserRoles(Request $request, User $user)
    {
        $roleIDs = Role::whereIn('role_name', $request->roles)->pluck('id')->toArray();

        $roleIDs = Role::whereIn('role_name', $request->roles)
            ->pluck('id')
            ->unique()
            ->values()
            ->toArray();

        if (empty($roleIDs)) {
            abort(422);
        }

        return DB::transaction(function () use ($user, $roleIDs) {
            // نقش‌های فعلی کاربر
            $currentRoles = DB::table('user_role')
                ->where('user_id', $user->id)
                ->whereNull('deleted_at')
                ->pluck('role_id')
                ->toArray();

            // نقش‌هایی که باید حذف منطقی شوند
            $rolesToSoftDelete = array_diff($currentRoles, $roleIDs);

            // نقش‌هایی که باید افزوده یا بازگردانده شوند
            $rolesToAddOrRestore = array_diff($roleIDs, $currentRoles);

            // 🔹 حذف منطقی
            if (!empty($rolesToSoftDelete)) {
                DB::table('user_role')
                    ->where('user_id', $user->id)
                    ->whereIn('role_id', $rolesToSoftDelete)
                    ->update(['deleted_at' => now(), 'updated_at' => now()]);
            }

            // 🔹 بازگرداندن نقش‌هایی که دوباره انتخاب شده‌اند (اگر soft deleted بودند)
            if (!empty($rolesToAddOrRestore)) {
                foreach ($rolesToAddOrRestore as $roleId) {
                    $existing = DB::table('user_role')
                        ->where('user_id', $user->id)
                        ->where('role_id', $roleId)
                        ->first();

                    if ($existing) {
                        // اگر رکوردی وجود دارد (فقط restore کن)
                        DB::table('user_role')
                            ->where('id', $existing->id)
                            ->update(['deleted_at' => null, 'updated_at' => now()]);
                    } else {
                        // اگر جدید است، insert کن
                        DB::table('user_role')->insert([
                            'user_id' => $user->id,
                            'role_id' => $roleId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            $user->touch(); // به‌روزرسانی زمان

            $roleNames = Role::whereIn('id', $roleIDs)
                ->pluck('role_name')
                ->toArray();

            $message = "نقش کاربری شما به (" . implode(' و ', $roleNames) . ")، تغییر یافت";

            NotificationController::send(
                $user->id,
                'role',
                'تغییر نقش کاربری',
                $message,
                [
                    'role_ids'   => $roleIDs,
                ]
            );

            return User::with('roles')->find($user->id);
        });
    }

    public function suspend(Request $request, User $user)
    {
        $user->fill($request->only(['is_suspended']));
        $user->save();
        return $user;
    }

    public function block(Request $request, User $user)
    {
        $user->fill($request->only(['is_blocked']));
        $user->save();
        return $user;
    }

    public function activate(Request $request, User $user)
    {
        $user->fill($request->only(['is_active', 'temporary_code', 'code_sent_at']));
        $user->temporary_code = null;
        $user->code_sent_at = null;
        $user->save();
        return $user;
    }

    public function show(User $user)
    {
        $user = User::where('id', $user->id)
            ->with(['categories', 'roles', 'province', 'country', 'city'])
            ->first();
        if ($user) {
            $courses = null;
            foreach ($user->roles as $role) {
                if ($role->role_key === 'instructor') {
                    $courses = Course::with('category')
                        ->where('user_id', $user->id)
                        ->orderBy('promotion_fee_percentage', 'desc')
                        ->orderBy('id', 'asc')
                        ->get();
                }
            }
            return response()->json([
                'user' => $user,
                'courses' => $courses,
            ]);
        } else {
            return abort(404);
        }
    }
}
