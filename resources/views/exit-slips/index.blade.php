@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Bons de sortie</h1>
            <p class="text-sm text-gray-500">Gestion des sorties d'appareils réparés</p>
        </div>
        <a href="{{ route('exit-slips.create') }}" class="btn-primary">+ Nouveau bon</a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Dépôt</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Client</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Appareil</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Date restitution</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Notes</th>
                        <th class="text-right px-5 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($restitutions as $restitution)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3">
                            <a href="{{ route('deposits.show', $restitution->deposit) }}" class="font-mono text-xs font-semibold text-primary-600 hover:text-primary-700">
                                {{ $restitution->deposit->depot_number ?? 'N/A' }}
                            </a>
                        </td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-gray-900">{{ $restitution->deposit->client->name ?? '—' }}</div>
                            <div class="text-xs text-gray-500">{{ $restitution->deposit->client->phone ?? '' }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <div class="text-gray-900">{{ $restitution->deposit->device->brand ?? '' }} {{ $restitution->deposit->device->model ?? '' }}</div>
                            <div class="text-xs text-gray-500">{{ $restitution->deposit->device->type ?? '' }}</div>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $restitution->restitution_date ? \Carbon\Carbon::parse($restitution->restitution_date)->format('d/m/Y') : '—' }}</td>
                        <td class="px-5 py-3 text-gray-500 text-xs max-w-[200px] truncate">{{ $restitution->notes ?? '—' }}</td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('exit-slips.show', $restitution) }}" class="text-gray-400 hover:text-primary-600 transition-colors" title="Voir">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-gray-400">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <p class="text-sm">Aucun bon de sortie pour le moment.</p>
                            <a href="{{ route('exit-slips.create') }}" class="mt-3 inline-flex btn-primary text-xs">+ Créer un bon</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($restitutions, 'hasPages') && $restitutions->hasPages())
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $restitutions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
