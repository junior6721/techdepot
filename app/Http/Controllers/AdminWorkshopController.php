<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminWorkshopController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', 'technicien')
            ->with('activeSubscription');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            switch ($status) {
                case 'active':
                    $query->whereHas('activeSubscription', function ($q) {
                        $q->where('status', 'active')->where('ends_at', '>', now());
                    });
                    break;
                case 'suspended':
                    if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'status')) {
                        $query->where('status', 'suspended');
                    }
                    break;
                case 'expired':
                    $query->whereHas('subscriptions', function ($q) {
                        $q->where('status', 'expired')
                            ->orWhere(function ($q2) {
                                $q2->where('status', 'active')->where('ends_at', '<=', now());
                            });
                    });
                    break;
                case 'new':
                    $query->where('created_at', '>=', now()->subDays(30));
                    break;
            }
        }

        $workshops = $query->latest()->paginate(15)->withQueryString();

        return view('admin.workshops.index', compact('workshops'));
    }

    public function show(User $workshop): View
    {
        abort_unless($workshop->isTechnician(), 404);

        $workshop->load([
            'subscriptions' => fn ($q) => $q->latest()->limit(5),
            'activeSubscription',
        ]);

        $deposits = $workshop->deposits()->with(['client', 'device'])->latest()->paginate(10);
        $clients = $workshop->deposits()->with('client')->get()->pluck('client')->unique('id')->values();
        $payments = $workshop->payments()->latest()->paginate(10);
        $repairs = \App\Models\Repair::where('technician_id', $workshop->id)
            ->with('deposit')
            ->latest()
            ->paginate(10);

        return view('admin.workshops.show', compact('workshop', 'deposits', 'clients', 'payments', 'repairs'));
    }

    public function suspend(Request $request, User $workshop): RedirectResponse
    {
        abort_unless($workshop->isTechnician(), 404);

        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'status')) {
            $workshop->update(['status' => 'suspended']);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'workshop.suspended',
            'subject_type' => User::class,
            'subject_id' => $workshop->id,
            'properties' => ['reason' => $request->reason],
        ]);

        return redirect()->back()->with('success', 'L\'atelier a été suspendu avec succès.');
    }

    public function reactivate(Request $request, User $workshop): RedirectResponse
    {
        abort_unless($workshop->isTechnician(), 404);

        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'status')) {
            $workshop->update(['status' => 'active']);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'workshop.reactivated',
            'subject_type' => User::class,
            'subject_id' => $workshop->id,
            'properties' => [],
        ]);

        return redirect()->back()->with('success', 'L\'atelier a été réactivé avec succès.');
    }

    public function impersonate(User $workshop): RedirectResponse
    {
        abort_unless($workshop->isTechnician(), 404);

        session([
            'impersonator_id' => Auth::id(),
            'impersonating_name' => $workshop->name,
        ]);

        Auth::login($workshop);

        ActivityLog::create([
            'user_id' => $workshop->id,
            'action' => 'workshop.impersonated',
            'subject_type' => User::class,
            'subject_id' => $workshop->id,
            'properties' => ['impersonator_id' => session('impersonator_id')],
        ]);

        return redirect()->route('dashboard')->with('impersonation', true);
    }

    public function impersonateExit(): RedirectResponse
    {
        $impersonatorId = session('impersonator_id');

        if (!$impersonatorId) {
            return redirect()->route('admin.dashboard');
        }

        Auth::logout();
        session()->forget('impersonator_id');

        $admin = User::find($impersonatorId);
        if ($admin && $admin->isAdmin()) {
            Auth::login($admin);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'impersonation.ended',
            'subject_type' => User::class,
            'subject_id' => Auth::id(),
            'properties' => [],
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Mode support désactivé.');
    }
}
