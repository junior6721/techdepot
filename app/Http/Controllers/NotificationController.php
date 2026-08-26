<?php

namespace App\Http\Controllers;

use App\Models\PlatformNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $notifications = PlatformNotification::forUser($userId)->latest()->paginate(20);
        $unreadCount = PlatformNotification::forUser($userId)->unread()->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    public function markRead($id)
    {
        $notification = PlatformNotification::forUser(Auth::id())->findOrFail($id);
        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notification marquée comme lue.');
    }

    public function markAllRead()
    {
        PlatformNotification::forUser(Auth::id())->unread()->update(['is_read' => true]);

        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}
