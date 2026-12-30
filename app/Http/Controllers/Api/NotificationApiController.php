<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationApiController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->notifications()
            ->take(50)
            ->get()
            ->map(function (DatabaseNotification $n) {
                $data = $n->data;
                unset($data['token']);

                return [
                    'id' => $n->id,
                    'read_at' => $n->read_at,
                    'created_at' => $n->created_at,
                    'data' => $data,
                ];
            });

        return response()->json(['data' => $notifications]);
    }

    public function unreadCount(Request $request)
    {
        return response()->json([
            'count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function markRead(Request $request, DatabaseNotification $notification)
    {
        if (
            $notification->notifiable_id !== $request->user()->id ||
            $notification->notifiable_type !== get_class($request->user())
        ) {
            abort(403);
        }

        $notification->markAsRead();

        return response()->json(['status' => 'ok']);
    }
}
