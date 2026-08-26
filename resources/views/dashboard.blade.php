@extends('layouts.app')
@section('content')
<div class="space-y-6">

    {{-- GREETING --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Bonjour, {{ Auth::user()->name }} 👋</h1>
        <p class="text-sm text-gray-500 mt-1">Voici l'activité de votre atelier aujourd'hui. <span class="text-gray-400">{{ now()->translatedFormat('l d F Y') }}</span></p>
    </div>

    {{-- STAT CARDS --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg></div>
                <div><div class="text-2xl font-bold text-gray-900">{{ $totalDeposits }}</div><div class="text-xs text-gray-500">Appareils en réparation</div></div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center"><svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <div><div class="text-2xl font-bold text-gray-900">{{ $waitingDiag }}</div><div class="text-xs text-gray-500">En attente</div></div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center"><svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <div><div class="text-2xl font-bold text-gray-900">{{ $completed }}</div><div class="text-xs text-gray-500">Réparés</div></div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center"><svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                <div><div class="text-2xl font-bold text-gray-900">{{ $totalClients }}</div><div class="text-xs text-gray-500">Clients</div></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-cyan-50 flex items-center justify-center"><svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div>
                <div><div class="text-2xl font-bold text-gray-900">{{ $todayDeposits }}</div><div class="text-xs text-gray-500">Dépôts aujourd'hui</div></div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center"><svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
                <div><div class="text-2xl font-bold text-gray-900">{{ number_format($totalRevenue) }} <span class="text-sm font-normal text-gray-500">FCFA</span></div><div class="text-xs text-gray-500">Chiffre d'affaires</div></div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center"><svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg></div>
                <div><div class="text-2xl font-bold text-gray-900">{{ $inRepair }}</div><div class="text-xs text-gray-500">En cours</div></div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center"><svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg></div>
                <div><div class="text-2xl font-bold text-gray-900">{{ $totalDeposits }}</div><div class="text-xs text-gray-500">Total dépôts</div></div>
            </div>
        </div>
    </div>

    {{-- ACTIONS RAPIDES --}}
    <div class="card p-5">
        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Actions rapides</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('deposits.create') }}" class="btn-primary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouveau dépôt
            </a>
            <a href="{{ route('clients.create') }}" class="btn-secondary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Nouveau client
            </a>
            <a href="{{ route('repairs.create') }}" class="btn-secondary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Nouvelle réparation
            </a>
            <a href="{{ route('invoices.create') }}" class="btn-secondary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                Créer une facture
            </a>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">

        {{-- RÉPARATIONS RÉCENTES --}}
        <div class="card">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Réparations récentes</h2>
                <a href="{{ route('repairs.index') }}" class="text-xs font-medium text-primary-600 hover:text-primary-700">Voir tout →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentRepairs as $repair)
                <div class="px-5 py-3.5 hover:bg-gray-50/50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-gray-900 truncate">{{ $repair->deposit->depot_number ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $repair->deposit->client->name ?? 'Client' }} · {{ $repair->deposit->device->brand ?? '' }} {{ $repair->deposit->device->model ?? '' }}</div>
                        </div>
                        <div class="flex-shrink-0 ml-3">
                            @php
                                $statusColors = ['pending'=>'bg-gray-100 text-gray-700','in_progress'=>'bg-amber-100 text-amber-700','completed'=>'bg-emerald-100 text-emerald-700'];
                                $statusLabels = ['pending'=>'En attente','in_progress'=>'En cours','completed'=>'Terminé'];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $statusColors[$repair->status] ?? 'bg-gray-100 text-gray-700' }}">{{ $statusLabels[$repair->status] ?? $repair->status }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-sm text-gray-400">Aucune réparation en cours</div>
                @endforelse
            </div>
        </div>

        {{-- DÉPÔTS RÉCENTS --}}
        <div class="card">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Dépôts récents</h2>
                <a href="{{ route('deposits.index') }}" class="text-xs font-medium text-primary-600 hover:text-primary-700">Voir tout →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentDeposits as $deposit)
                <a href="{{ route('deposits.show', $deposit) }}" class="block px-5 py-3.5 hover:bg-gray-50/50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-gray-900 truncate">{{ $deposit->depot_number }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $deposit->client->name ?? 'Client' }} · {{ $deposit->device->brand ?? '' }} {{ $deposit->device->model ?? '' }}</div>
                        </div>
                        <div class="flex-shrink-0 ml-3">
                            @php
                                $dStatusColors = ['depose'=>'bg-blue-100 text-blue-700','a_diagnostiquer'=>'bg-amber-100 text-amber-700','diagnostic'=>'bg-orange-100 text-orange-700','en_reparation'=>'bg-purple-100 text-purple-700','pret_a_recuperer'=>'bg-teal-100 text-teal-700','reparation_terminee'=>'bg-emerald-100 text-emerald-700','restitue'=>'bg-slate-100 text-slate-700','annule'=>'bg-red-100 text-red-700'];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $dStatusColors[$deposit->status] ?? 'bg-gray-100 text-gray-700' }}">{{ $deposit->status_label }}</span>
                        </div>
                    </div>
                </a>
                @empty
                <div class="px-5 py-8 text-center text-sm text-gray-400">Aucun dépôt récent</div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- CHARTS --}}
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="card p-5">
            <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Dépôts par statut</h2>
            <div class="relative" style="height:260px"><canvas id="chartStatus"></canvas></div>
        </div>
        <div class="card p-5">
            <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Dépôts (7 derniers jours)</h2>
            <div class="relative" style="height:260px"><canvas id="chartWeek"></canvas></div>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusData = @json($depositsByStatus);
    const dayData = @json($depositsByDay);

    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData).map(s => s.replace(/_/g, ' ')),
            datasets: [{ data: Object.values(statusData), backgroundColor: ['#3b82f6','#f59e0b','#f97316','#a855f7','#14b8a6','#10b981','#64748b','#ef4444'] }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true, pointStyle: 'circle', font: { size: 11 } } } } }
    });

    new Chart(document.getElementById('chartWeek'), {
        type: 'bar',
        data: {
            labels: Object.keys(dayData).map(d => { const dt = new Date(d); return dt.toLocaleDateString('fr-FR', {weekday:'short', day:'numeric'}); }),
            datasets: [{ label: 'Dépôts', data: Object.values(dayData), backgroundColor: '#3b82f6', borderRadius: 8, barThickness: 28 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: '#f1f5f9' } }, x: { grid: { display: false }, ticks: { font: { size: 11 } } } } }
    });
});
</script>
@endpush
@endsection
