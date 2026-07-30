<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Notification::orderBy('created_at', 'desc');

        if ($user instanceof \App\Models\Admin) {
            $query->where('admin_id', $user->id);
        } else {
            $query->where('customer_id', $user->id);
        }

        $notifications = $query->get();

        return response()->json($notifications);
    }

    public function markRead($id)
    {
        $notification = Notification::find($id);

        if (!$notification) {
            return response()->json(['message' => 'Notification not found'], 404);
        }

        $notification->update(['read' => true]);

        return response()->json($notification);
    }

    public function markAllRead(Request $request)
    {
        $user = $request->user();

        $query = Notification::where('read', false);

        if ($user instanceof \App\Models\Admin) {
            $query->where('admin_id', $user->id);
        } else {
            $query->where('customer_id', $user->id);
        }

        $query->update(['read' => true]);

        return response()->json(['message' => 'All notifications marked as read']);
    }
}
