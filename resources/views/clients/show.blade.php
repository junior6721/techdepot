@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $client->name }}</h1>
            <p class="text-sm text-gray-500">Fiche client.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('clients.edit', $client) }}" class="btn-secondary">Modifier</a>
            <a href="{{ route('clients.index') }}" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Infos client --}}
        <div class="lg:col-span-1">
            <div class="card p-6">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl font-bold">
                        {{ strtoupper(substr($client->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="text-lg font-bold text-gray-900">{{ $client->name }}</div>
                        <div class="text-sm text-gray-500">Client depuis {{ $client->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-gray-500 text-sm">📞</div>
                        <div>
                            <div class="text-xs text-gray-500">Telephone</div>
                            <div class="text-sm font-medium text-gray-900">{{ $client->phone ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-gray-500 text-sm">✉️</div>
                        <div>
                            <div class="text-xs text-gray-500">Email</div>
                            <div class="text-sm font-medium text-gray-900">{{ $client->email ?? '—' }}</div>
                        </div>
                    </div>
                    @if($client->address)
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-gray-500 text-sm">📍</div>
                        <div>
                            <div class="text-xs text-gray-500">Adresse</div>
                            <div class="text-sm font-medium text-gray-900">{{ $client->address }}</div>
                        </div>
                    </div>
                    @endif
                    @if($client->notes)
                    <div class="pt-4 border-t border-gray-100">
                        <div class="text-xs text-gray-500 mb-1">Notes</div>
                        <p class="text-sm text-gray-900 whitespace-pre-line">{{ $client->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Depots du client --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="section-title">Depots</h2>
                    <a href="{{ route('deposits.create', ['client_id' => $client->id]) }}" class="btn-primary text-xs px-3 py-1.5">+ Nouveau depot</a>
                </div>

                @if($client->deposits && $client->deposits->count())
                <div class="space-y-3">
                    @foreach($client->deposits as $deposit)
                    <a href="{{ route('deposits.show', $deposit) }}" class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50/30 transition-all group">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-gray-100 group-hover:bg-blue-100 flex items-center justify-center font-mono text-xs text-gray-600 group-hover:text-blue-600 transition-colors">
                                {{ strtoupper(substr($deposit->reference, 0, 4)) }}
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">{{ $deposit->device_brand ?? '' }} {{ $deposit->device_model ?? '' }}</div>
                                <div class="text-xs text-gray-500">#{{ $deposit->reference }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            @php
                                $statusColors = [
                                    'depose' => 'bg-blue-100 text-blue-700',
                                    'en_reparation' => 'bg-orange-100 text-orange-700',
                                    'diagnostique' => 'bg-yellow-100 text-yellow-700',
                                    'termine' => 'bg-green-100 text-green-700',
                                    'livre' => 'bg-purple-100 text-purple-700',
                                    'annule' => 'bg-gray-100 text-gray-700',
                                ];
                                $status = $deposit->status->value ?? $deposit->status;
                            @endphp
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ str_replace('_', ' ', ucfirst($status)) }}
                            </span>
                            <span class="text-xs text-gray-400">{{ $deposit->created_at->format('d/m/Y') }}</span>
                            <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 text-gray-400">
                    <div class="text-3xl mb-2">📦</div>
                    <p>Aucun depot pour ce client.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
