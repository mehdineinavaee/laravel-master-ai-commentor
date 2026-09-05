<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function listNotifications(Request $request)
    {
        $user = auth('api')->user();

        $notifications = $user->notifications()
            ->orderBy('id', 'desc')
            ->paginate($request->rows ?? 10);

        $unreadCount = $user->notifications()->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    public static function markAllRead($userId)
    {
        return Notification::where('user_id', $userId)->delete();
    }

    public function markRead($id)
    {
        $user = auth('api')->user();
        $notification = $user->notifications()->findOrFail($id);
        $notification->delete();

        return $notification;
    }

    public function unreadCount()
    {
        return response()->json([
            'unread_count' => auth('api')->user()->notifications()->count()
        ]);
    }

    public static function send($userId, $type, $title, $message, $data = [])
    {
        if ($type === 'homework') {

            $old = Notification::withTrashed()
                ->where('user_id', $userId)
                ->where('type', $type)
                ->where('data->classroom_id', $data['classroom_id'])
                ->first();

            // اگر قبلاً نوتیف وجود داشته
            if ($old) {

                // اگر قبلاً خوانده شده بود → بازگردان
                if ($old->trashed()) {
                    $old->restore();
                }

                // homework_ids قبلی
                $oldIds = $old->data['homework_ids'] ?? [];

                // homework_ids جدید
                $newIds = $data['homework_ids'] ?? [];

                // ادغام + حذف تکراری
                $merged = array_values(array_unique(array_merge($oldIds, $newIds)));

                // ذخیره نسخه جدید data
                $data['homework_ids'] = $merged;

                // آپدیت نوتیف
                $old->update([
                    'title'   => $title,
                    'message' => $message,
                    'data'    => $data,
                ]);

                return $old;
            }

            // اگر قبلاً هیچ نوتیفی نبود → ایجاد جدید
            return Notification::create([
                'user_id' => $userId,
                'type'    => $type,
                'title'   => $title,
                'message' => $message,
                'data'    => $data,
            ]);
        }

        // ----------------------------
        // سایر انواع نوتیف مانند role
        // ----------------------------

        $singleTypes = ['role', 'class_join_request_status'];

        if (!in_array($type, $singleTypes)) {
            return Notification::create([
                'user_id' => $userId,
                'type'    => $type,
                'title'   => $title,
                'message' => $message,
                'data'    => $data,
            ]);
        }

        $old = Notification::withTrashed()
            ->where('user_id', $userId)
            ->where('type', $type)
            ->first();

        if ($old) {
            if ($old->trashed())
                $old->restore();

            $old->update([
                'title' => $title,
                'message' => $message,
                'data' => $data,
            ]);

            return $old;
        }

        return Notification::create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'data'    => $data,
        ]);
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
    public function show(Notification $notification)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Notification $notification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notification $notification)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notification $notification)
    {
        //
    }
}
