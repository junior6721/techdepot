<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AdminSettingsController extends Controller
{
    public function index(): View
    {
        $settings = Cache::remember('platform_settings', 60 * 60, function () {
            return [
                'platform_name' => config('app.name', 'TechDepot'),
                'platform_email' => config('app.admin_email', ''),
                'platform_phone' => config('app.admin_phone', ''),
                'platform_address' => config('app.admin_address', ''),
                'currency' => config('app.currency', 'XOF'),
                'subscription_reminder_days' => config('subscription.expiring_soon_days', 30),
                'maintenance_mode' => config('app.maintenance_mode', false),
            ];
        });

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'platform_name' => 'required|string|max:255',
            'platform_email' => 'required|email|max:255',
            'platform_phone' => 'nullable|string|max:50',
            'platform_address' => 'nullable|string|max:500',
            'currency' => 'required|string|max:10',
            'subscription_reminder_days' => 'required|integer|min:1|max:90',
            'maintenance_mode' => 'boolean',
        ]);

        $settings = $request->only([
            'platform_name',
            'platform_email',
            'platform_phone',
            'platform_address',
            'currency',
            'subscription_reminder_days',
            'maintenance_mode',
        ]);

        Cache::put('platform_settings', $settings, 60 * 60);

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'settings.updated',
            'subject_type' => null,
            'subject_id' => null,
            'properties' => ['settings' => $settings],
        ]);

        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
    }
}
