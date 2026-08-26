<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $deposits = $user->deposits()->with(['client', 'device'])->latest()->paginate(10);
        $subscriptions = $user->subscriptions()->latest()->paginate(10);

        return view('admin.users.show', compact('user', 'deposits', 'subscriptions'));
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'status')) {
            $newStatus = $user->status === 'active' ? 'inactive' : 'active';
            $user->update(['status' => $newStatus]);
        } else {
            $newStatus = $user->is_active ? 'inactive' : 'active';
            $user->update(['is_active' => !$user->is_active]);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'user.status_toggled',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => ['new_status' => $newStatus],
        ]);

        return redirect()->back()->with('success', 'Statut de l\'utilisateur mis à jour.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $request->validate([
            'role' => 'required|in:admin,technicien,client',
        ]);

        $oldRole = $user->role;
        $user->update(['role' => $request->role]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'user.role_updated',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'properties' => ['old_role' => $oldRole, 'new_role' => $request->role],
        ]);

        return redirect()->back()->with('success', 'Rôle de l\'utilisateur mis à jour.');
    }
}
