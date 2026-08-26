<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Deposit;
use App\Models\Device;
use App\Models\DevicePhoto;
use App\Models\Diagnostic;
use App\Models\Intervention;
use App\Models\Repair;
use App\Models\RepairPhoto;
use App\Models\Restitution;
use App\Models\Signature;
use App\Models\StatusHistory;
use App\Models\TechnicalNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TechnicianController extends Controller
{
    private function verifyRepairOwnership(Repair $repair): void
    {
        if (Auth::user()->role !== 'admin' && $repair->technician_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }
    }

    public function dashboard()
    {
        $technicianId = Auth::id();

        $totalRepairs = Repair::where('technician_id', $technicianId)->count();

        $pendingToday = Repair::where('technician_id', $technicianId)
            ->whereIn('status', ['assigned', 'diagnostic'])->count();

        $inProgress = Repair::where('technician_id', $technicianId)
            ->where('status', 'in_progress')->count();

        $completedToday = Repair::where('technician_id', $technicianId)
            ->where('status', 'completed')
            ->whereDate('updated_at', today())->count();

        $urgentRepairs = Repair::where('technician_id', $technicianId)
            ->whereIn('priority', ['urgent', 'high'])
            ->whereIn('status', ['assigned', 'diagnostic', 'in_progress'])
            ->latest()->take(5)->get();

        $recentRepairs = Repair::where('technician_id', $technicianId)
            ->with(['deposit.client', 'deposit.device'])
            ->latest()->take(5)->get();

        $todayInterventions = Intervention::where('technician_id', $technicianId)
            ->whereDate('created_at', today())
            ->with('repair.deposit')
            ->latest()
            ->get();

        $todayDiagnostics = Deposit::whereHas('repairs', fn ($q) => $q->where('technician_id', $technicianId))
            ->whereDate('updated_at', today())
            ->get();

        return view('technician.dashboard', compact(
            'totalRepairs', 'pendingToday', 'inProgress', 'completedToday',
            'urgentRepairs', 'recentRepairs', 'todayInterventions', 'todayDiagnostics'
        ));
    }

    public function repairs(Request $request)
    {
        $query = Repair::where('technician_id', Auth::id())
            ->with(['deposit.client', 'deposit.device']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('deposit', function ($q) use ($search) {
                $q->where('depot_number', 'like', "%{$search}%")
                    ->orWhereHas('client', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $repairs = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('technician.repairs', compact('repairs'));
    }

    public function repairShow(Repair $repair)
    {
        $this->verifyRepairOwnership($repair);

        $repair->load([
            'deposit.client',
            'deposit.device',
            'deposit.photos',
            'deposit.deviceCondition',
            'deposit.depositAccessories',
            'interventions.technician',
            'repairPhotos',
            'technicalNotes',
        ]);

        $statusHistories = StatusHistory::where('deposit_id', $repair->deposit_id)
            ->with('user')
            ->orderByDesc('created_at')
            ->get();

        return view('technician.repair-show', compact('repair', 'statusHistories'));
    }

    public function repairUpdateStatus(Repair $repair, Request $request)
    {
        $this->verifyRepairOwnership($repair);

        $validated = $request->validate([
            'status' => 'required|in:diagnostic,waiting_part,in_progress,quality_check,completed,ready',
        ]);

        $fromStatus = $repair->status;
        $repair->update(['status' => $validated['status']]);

        StatusHistory::create([
            'deposit_id' => $repair->deposit_id,
            'from_status' => $fromStatus,
            'to_status' => $validated['status'],
            'changed_by' => Auth::id(),
            'notes' => "Statut modifié par le technicien.",
        ]);

        return back()->with('success', 'Statut mis à jour avec succès.');
    }

    public function repairDiagnostic(Repair $repair, Request $request)
    {
        $this->verifyRepairOwnership($repair);

        $validated = $request->validate([
            'symptoms' => 'nullable|string|max:1000',
            'diagnosis' => 'nullable|string|max:2000',
            'cause' => 'nullable|string|max:1000',
            'tests' => 'nullable|string|max:1000',
            'recommendation' => 'nullable|string|max:1000',
        ]);

        $notes = collect();
        if (!empty($validated['symptoms'])) $notes->push("Symptômes: {$validated['symptoms']}");
        if (!empty($validated['diagnosis'])) $notes->push("Diagnostic: {$validated['diagnosis']}");
        if (!empty($validated['cause'])) $notes->push("Cause: {$validated['cause']}");
        if (!empty($validated['tests'])) $notes->push("Tests: {$validated['tests']}");
        if (!empty($validated['recommendation'])) $notes->push("Recommandation: {$validated['recommendation']}");

        $diagnosticText = $notes->implode("\n");

        $repair->deposit->update(['diagnostic_notes' => $diagnosticText]);

        Diagnostic::updateOrCreate(
            ['deposit_id' => $repair->deposit_id, 'technician_id' => Auth::id()],
            [
                'notes' => $diagnosticText,
                'status' => 'completed',
            ]
        );

        return back()->with('success', 'Diagnostic enregistré avec succès.');
    }

    public function repairAddIntervention(Repair $repair, Request $request)
    {
        $this->verifyRepairOwnership($repair);

        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'duration_minutes' => 'nullable|integer|min:0',
            'parts_used' => 'nullable|json',
            'observations' => 'nullable|string|max:1000',
        ]);

        Intervention::create([
            'repair_id' => $repair->id,
            'technician_id' => Auth::id(),
            'type' => $validated['type'],
            'description' => $validated['description'],
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'parts_used' => !empty($validated['parts_used']) ? json_decode($validated['parts_used'], true) : null,
            'observations' => $validated['observations'] ?? null,
        ]);

        return back()->with('success', 'Intervention ajoutée avec succès.');
    }

    public function repairAddPhoto(Repair $repair, Request $request)
    {
        $this->verifyRepairOwnership($repair);

        $validated = $request->validate([
            'photo' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
            'type' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:500',
        ]);

        $file = $request->file('photo');
        $filename = time() . '_' . Auth::id() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('repair-photos', $filename, 'public');

        RepairPhoto::create([
            'repair_id' => $repair->id,
            'technician_id' => Auth::id(),
            'file_path' => 'repair-photos/' . $filename,
            'type' => $validated['type'] ?? null,
            'caption' => $validated['caption'] ?? null,
        ]);

        return back()->with('success', 'Photo ajoutée avec succès.');
    }

    public function repairAddNote(Repair $repair, Request $request)
    {
        $this->verifyRepairOwnership($repair);

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        TechnicalNote::create([
            'repair_id' => $repair->id,
            'technician_id' => Auth::id(),
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Note technique ajoutée avec succès.');
    }

    public function repairQualityCheck(Repair $repair, Request $request)
    {
        $this->verifyRepairOwnership($repair);

        $validated = $request->validate([
            'quality_check' => 'required|array|min:1',
            'quality_check.*' => 'string|max:500',
        ]);

        $repair->update(['quality_check' => $validated['quality_check']]);

        return back()->with('success', 'Contrôle qualité enregistré avec succès.');
    }

    public function repairComplete(Repair $repair, Request $request)
    {
        $this->verifyRepairOwnership($repair);

        $fromStatus = $repair->status;
        $repair->update([
            'status' => 'completed',
            'end_date' => now(),
        ]);

        StatusHistory::create([
            'deposit_id' => $repair->deposit_id,
            'from_status' => $fromStatus,
            'to_status' => 'completed',
            'changed_by' => Auth::id(),
            'notes' => 'Réparation terminée par le technicien.',
        ]);

        return back()->with('success', 'Réparation marquée comme terminée.');
    }

    public function devices()
    {
        $devices = Device::whereHas('deposits.repairs', function ($q) {
            $q->where('technician_id', Auth::id());
        })
            ->with(['deposits' => function ($q) {
                $q->whereHas('repairs', function ($q2) {
                    $q2->where('technician_id', Auth::id());
                });
            }])
            ->paginate(15);

        return view('technician.devices', compact('devices'));
    }

    public function deviceShow(Device $device)
    {
        $device->load(['deposits' => function ($q) {
            $q->whereHas('repairs', function ($q2) {
                $q2->where('technician_id', Auth::id());
            })->with(['client', 'repairs' => function ($q3) {
                $q3->where('technician_id', Auth::id());
            }]);
        }]);

        return view('technician.device-show', compact('device'));
    }

    public function diagnostics()
    {
        $diagnostics = Diagnostic::where('technician_id', Auth::id())
            ->with(['deposit.client', 'deposit.device'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('technician.diagnostics', compact('diagnostics'));
    }

    public function interventions()
    {
        $interventions = Intervention::where('technician_id', Auth::id())
            ->with(['repair.deposit.client', 'repair.deposit.device'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('technician.interventions', compact('interventions'));
    }

    public function history()
    {
        $repairs = Repair::where('technician_id', Auth::id())
            ->with(['deposit.client', 'deposit.device'])
            ->orderByDesc('updated_at')
            ->paginate(15);

        return view('technician.history', compact('repairs'));
    }

    public function notifications()
    {
        $notifications = Auth::user()->notifications()->latest()->paginate(20);

        return view('technician.notifications', compact('notifications'));
    }

    public function notificationMarkRead($id)
    {
        Auth::user()->notifications()->where('id', $id)->markAsRead();

        return back()->with('success', 'Notification marquée comme lue.');
    }

    public function notificationMarkAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    public function profile()
    {
        $user = Auth::user();

        return view('technician.profile', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:50',
        ]);

        Auth::user()->update($validated);

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function search(Request $request)
    {
        $query = $request->input('query', '');
        $results = collect();

        if (strlen($query) >= 2) {
            $technicianId = Auth::id();

            $deposits = Deposit::whereHas('repairs', function ($q) use ($technicianId) {
                $q->where('technician_id', $technicianId);
            })
                ->where(function ($q) use ($query) {
                    $q->where('depot_number', 'like', "%{$query}%");
                })
                ->with(['client', 'device'])
                ->get()
                ->map(fn($d) => ['type' => 'deposit', 'data' => $d]);

            $devices = Device::whereHas('deposits.repairs', function ($q) use ($technicianId) {
                $q->where('technician_id', $technicianId);
            })
                ->where(function ($q) use ($query) {
                    $q->where('brand', 'like', "%{$query}%")
                        ->orWhere('model', 'like', "%{$query}%")
                        ->orWhere('imei', 'like', "%{$query}%");
                })
                ->with('client')
                ->get()
                ->map(fn($d) => ['type' => 'device', 'data' => $d]);

            $clients = Client::whereHas('deposits.repairs', function ($q) use ($technicianId) {
                $q->where('technician_id', $technicianId);
            })
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                        ->orWhere('phone', 'like', "%{$query}%");
                })
                ->get()
                ->map(fn($c) => ['type' => 'client', 'data' => $c]);

            $results = $deposits->merge($devices)->merge($clients);
        }

        return view('technician.search', compact('results', 'query'));
    }

    public function livraison(Deposit $deposit)
    {
        $repair = $deposit->repairs()->where('technician_id', Auth::id())->latest()->first();
        abort_unless($repair, 404, 'Aucune réparation assignée.');

        $restitution = $deposit->restitution;

        return view('technician.livraison', compact('deposit', 'repair', 'restitution'));
    }

    public function saveSignature(Deposit $deposit, Request $request)
    {
        $repair = $deposit->repairs()->where('technician_id', Auth::id())->latest()->first();
        abort_unless($repair, 404);

        $validated = $request->validate([
            'signature_data' => 'required|string',
            'visual_check' => 'required|in:0,1',
            'functionality_check' => 'required|in:0,1',
        ]);

        $imageData = $validated['signature_data'];
        if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
            $imageData = substr($imageData, strpos($imageData, ',') + 1);
        }
        $imageData = base64_decode($imageData);
        if ($imageData === false) {
            return back()->with('error', 'Signature invalide.');
        }

        $filename = 'signatures/' . $deposit->depot_number . '_' . time() . '.png';
        Storage::disk('public')->put($filename, $imageData);

        $notes = [];
        if ($validated['visual_check'] === '1') $notes[] = 'visual:ok';
        if ($validated['functionality_check'] === '1') $notes[] = 'func:ok';

        $restitution = Restitution::updateOrCreate(
            ['deposit_id' => $deposit->id],
            [
                'restitution_date' => now(),
                'returned_by' => Auth::id(),
                'notes' => implode(', ', $notes),
            ]
        );

        Signature::updateOrCreate(
            ['deposit_id' => $deposit->id],
            [
                'image_path' => $filename,
                'signed_at' => now(),
            ]
        );

        $deposit->update(['status' => 'restitue']);

        StatusHistory::create([
            'deposit_id' => $deposit->id,
            'from_status' => 'pret_a_recuperer',
            'to_status' => 'restitue',
            'changed_by' => Auth::id(),
            'notes' => 'Appareil restitué au client avec signature.',
        ]);

        return redirect()->route('exit-slips.show', $restitution)
            ->with('success', 'Restitution validée avec succès. Signature enregistrée.');
    }

    public function photos(Deposit $deposit)
    {
        $repair = $deposit->repairs()->where('technician_id', Auth::id())->latest()->first();
        abort_unless($repair, 404);

        $photos = $deposit->photos()->latest()->get();

        return view('technician.photos', compact('deposit', 'repair', 'photos'));
    }

    public function photosUpload(Repair $repair, Request $request)
    {
        $this->verifyRepairOwnership($repair);

        $validated = $request->validate([
            'photo' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
            'type' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:500',
        ]);

        $file = $request->file('photo');
        $filename = time() . '_' . Auth::id() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('device-photos', $filename, 'public');

        DevicePhoto::create([
            'deposit_id' => $repair->deposit_id,
            'file_path' => 'device-photos/' . $filename,
            'type' => $validated['type'] ?? 'reception',
            'caption' => $validated['caption'] ?? null,
        ]);

        return back()->with('success', 'Photo de l\'appareil ajoutée avec succès.');
    }
}
