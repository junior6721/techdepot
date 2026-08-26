<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeviceController extends Controller
{
    public function index(): View
    {
        $userId = auth()->id();
        $devices = Device::whereHas('deposits', fn ($q) => $q->where('user_id', $userId))
            ->with('client')->latest()->paginate(15);

        return view('devices.index', compact('devices'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'serial' => 'nullable|string|max:255',
            'imei' => 'nullable|string|max:255',
        ]);

        Device::create($validated);

        return redirect()->back()->with('success', 'Appareil créé avec succès.');
    }

    public function show(Device $device): View
    {
        $device->load(['client', 'deposits']);

        return view('devices.show', compact('device'));
    }

    public function update(Request $request, Device $device): RedirectResponse
    {
        $validated = $request->validate([
            'brand' => 'sometimes|string|max:255',
            'model' => 'sometimes|string|max:255',
            'type' => 'nullable|string|max:255',
            'serial' => 'nullable|string|max:255',
            'imei' => 'nullable|string|max:255',
        ]);

        $device->update($validated);

        return redirect()->route('devices.show', $device)
            ->with('success', 'Appareil mis à jour avec succès.');
    }

    public function destroy(Device $device): RedirectResponse
    {
        $device->delete();

        return redirect()->route('devices.index')
            ->with('success', 'Appareil supprimé avec succès.');
    }
}
