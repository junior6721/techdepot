<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $query = PlatformNotification::with('sender', 'user')->latest();

        if ($status = $request->input('status')) {
            if ($status === 'read') $query->where('is_read', true);
            if ($status === 'unread') $query->where('is_read', false);
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $notifications = $query->paginate(20);
        $users = User::where('role', 'technicien')->orderBy('name')->get();

        return view('admin.notifications.index', compact('notifications', 'users'));
    }

    public function create(): View
    {
        $users = User::where('role', 'technicien')->orderBy('name')->get();
        return view('admin.notifications.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'type' => 'required|in:info,warning,success,urgent',
            'target' => 'required|in:all,specific',
            'user_id' => 'nullable|required_if:target,specific|exists:users,id',
        ]);

        $senderId = auth()->id();

        if ($validated['target'] === 'all') {
            $users = User::where('role', 'technicien')->pluck('id');
            foreach ($users as $uid) {
                PlatformNotification::create([
                    'sender_id' => $senderId,
                    'user_id' => $uid,
                    'is_broadcast' => false,
                    'title' => $validated['title'],
                    'message' => $validated['message'],
                    'type' => $validated['type'],
                ]);
            }
            PlatformNotification::create([
                'sender_id' => $senderId,
                'user_id' => null,
                'is_broadcast' => true,
                'title' => $validated['title'],
                'message' => $validated['message'],
                'type' => $validated['type'],
            ]);
        } else {
            PlatformNotification::create([
                'sender_id' => $senderId,
                'user_id' => $validated['user_id'],
                'is_broadcast' => false,
                'title' => $validated['title'],
                'message' => $validated['message'],
                'type' => $validated['type'],
            ]);
        }

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification envoyée avec succès.');
    }

    public function destroy(PlatformNotification $notification): RedirectResponse
    {
        $notification->delete();

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification supprimée.');
    }

    public function markAsRead(PlatformNotification $notification): RedirectResponse
    {
        $notification->update(['is_read' => true]);

        return redirect()->back()->with('success', 'Notification marquée comme lue.');
    }
}
