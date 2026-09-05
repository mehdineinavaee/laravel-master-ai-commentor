<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use App\Models\PermissionRole;

class PermissionController extends Controller
{
    public function listByRole(Request $request, $role)
    {
        // 1) گرفتن permission_id های Active (حذف نشده)
        $selected = PermissionRole::where('role_id', $role)
            ->pluck('permission_id')
            ->toArray();

        // 2) گرفتن لیست کامل مجوزها
        $permissions = Permission::orderBy('id', 'asc')->paginate($request->rows ?? 10);

        return response()->json([
            "data" => $permissions->items(),
            "selected" => $selected,
            "from" => $permissions->firstItem(),
            "to" => $permissions->lastItem(),
            "total" => $permissions->total(),
            "last_page" => $permissions->lastPage(),
        ]);
    }

    public function modifyPermissions(Request $request, $role)
    {
        $permissionIds = $request->permission_ids ?? [];

        // 1) SoftDelete کردن همه permissionهای قبلی
        PermissionRole::where('role_id', $role)->delete();

        // 2) برای هر permission انتخاب شده:
        foreach ($permissionIds as $pid) {

            // اگر قبلاً وجود داشته (حتی اگر SoftDeleted شده باشد)
            $existing = PermissionRole::withTrashed()
                ->where('role_id', $role)
                ->where('permission_id', $pid)
                ->first();

            if ($existing) {
                // restore
                $existing->restore();
            } else {
                // ایجاد رکورد جدید
                PermissionRole::create([
                    'role_id' => $role,
                    'permission_id' => $pid,
                ]);
            }
        }

        return response()->json(["message" => "Permissions updated"]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        //
    }
}
