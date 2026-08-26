@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Clients</h1>
            <p class="text-sm text-gray-500">Gestion de vos clients.</p>
        </div>
        <a href="{{ route('clients.create') }}" class="btn-primary">Nouveau client</a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Nom</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Telephone</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Email</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">Depots</th>
                        <th class="text-right px-5 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3">
                            <div class="font-medium text-gray-900">{{ $client->name }}</div>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $client->phone ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $client->email ?? '—' }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-50 text-blue-700 text-xs font-bold">
                                {{ $client->deposits_count ?? $client->deposits->count() ?? 0 }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('clients.show', $client) }}" class="text-gray-400 hover:text-blue-600 transition-colors" title="Voir">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('clients.edit', $client) }}" class="text-gray-400 hover:text-blue-600 transition-colors" title="Modifier">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-gray-400">
                            <div class="text-3xl mb-2">👤</div>
                            <p>Aucun client pour le moment.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($clients->hasPages())
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $clients->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
