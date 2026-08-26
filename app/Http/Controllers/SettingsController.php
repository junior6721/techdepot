<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $settings = [
            'workshop_name' => config('app.name', 'TechDepot'),
            'workshop_email' => config('mail.from.address', ''),
            'workshop_address' => config('workshop.address', ''),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'workshop_name' => 'required|string|max:255',
            'workshop_email' => 'nullable|email|max:255',
            'workshop_address' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $user->update(['meta->workshop_name' => $validated['workshop_name']]);
        $user->update(['meta->workshop_email' => $validated['workshop_email']]);
        $user->update(['meta->workshop_address' => $validated['workshop_address']]);

        return redirect()->route('settings.index')
            ->with('success', 'Paramètres mis à jour avec succès.');
    }
}
