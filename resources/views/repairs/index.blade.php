@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Réparations</h1>
            <p class="text-sm text-gray-500">Suivi des réparations en cours</p>
        </div>
        <a href="{{ route('repairs.create') }}" class="btn-primary">+ Nouvelle réparation</a>
    </div>

    <div class="card p-4">
        <form method="GET" action="{{ route('repairs.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select name="status" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('status') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="diagnostic" {{ request('status') === 'diagnostic' ? 'selected' : '' }}>Diagnostic</option>
                    <option value="en_cours" {{ request('status') === 'en_cours' ? 'selected' : '' }}>En cours</option>
                    <option value="controle" {{ request('status') === 'controle' ? 'selected' : '' }}>Contrôle</option>
                    <option value="termine" {{ request('status') === 'termine' ? 'selected' : '' }}>Terminé</option>
                    <option value="pret" {{ request('status') === 'pret' ? 'selected' : '' }}>Prêt</option>
                    <option value="livre" {{ request('status') === 'livre' ? 'selected' : '' }}>Livré</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Technicien</label>
                <select name="technician_id" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous les techniciens</option>
                    @foreach($technicians as $technician)
                        <option value="{{ $technician->id }}" {{ request('technician_id') == $technician->id ? 'selected' : '' }}>
                            {{ $technician->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-primary w-full">Filtrer</button>
            </div>
        </form>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Réf</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Client</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Appareil</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Problème</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Technicien</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Statut</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Date dépôt</th>
                        <th class="text-right px-5 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($repairs as $repair)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $repair->deposit->reference }}</td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-gray-900">{{ $repair->deposit->client->name ?? '—' }}</div>
                            <div class="text-xs text-gray-500">{{ $repair->deposit->client->phone ?? '' }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <div class="text-gray-900">{{ $repair->deposit->device_brand ?? '' }} {{ $repair->deposit->device_model ?? '' }}</div>
                            <div class="text-xs text-gray-500">{{ $repair->deposit->device_type ?? '' }}</div>
                        </td>
                        <td class="px-5 py-3 text-gray-700 max-w-xs truncate">{{ $repair->problem_description ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $repair->technician->name ?? '—' }}</td>
                        <td class="px-5 py-3">
                            @php
                                $statusColors = [
                                    'en_attente' => 'bg-gray-100 text-gray-700',
                                    'diagnostic' => 'bg-yellow-100 text-yellow-700',
                                    'en_cours' => 'bg-blue-100 text-blue-700',
                                    'controle' => 'bg-purple-100 text-purple-700',
                                    'termine' => 'bg-green-100 text-green-700',
                                    'pret' => 'bg-indigo-100 text-indigo-700',
                                    'livre' => 'bg-emerald-100 text-emerald-700',
                                ];
                                $status = $repair->status->value ?? $repair->status;
                            @endphp
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ str_replace('_', ' ', ucfirst($status)) }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $repair->deposit->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('repairs.show', $repair) }}" class="text-gray-400 hover:text-blue-600 transition-colors" title="Voir">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-gray-400">
                            <div class="text-3xl mb-2">🔧</div>
                            <p>Aucune réparation pour le moment.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($repairs->hasPages())
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $repairs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection