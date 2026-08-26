@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Depot #{{ $deposit->reference }}</h1>
            <p class="text-sm text-gray-500">Detail du depot.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('deposits.edit', $deposit) }}" class="btn-secondary">Modifier</a>
            <a href="{{ route('deposits.index') }}" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Infos principales --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <h2 class="section-title mb-4">Informations</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-xs font-medium text-gray-500 mb-1">Reference</div>
                        <div class="font-mono text-gray-900">{{ $deposit->reference }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-gray-500 mb-1">Statut</div>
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
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ str_replace('_', ' ', ucfirst($status)) }}
                        </span>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-gray-500 mb-1">Client</div>
                        <a href="{{ route('clients.show', $deposit->client) }}" class="text-blue-600 hover:underline font-medium">{{ $deposit->client->name ?? '—' }}</a>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-gray-500 mb-1">Appareil</div>
                        <div class="text-gray-900">{{ $deposit->device_brand ?? '' }} {{ $deposit->device_model ?? '' }}</div>
                        <div class="text-xs text-gray-500">{{ $deposit->device_type ?? '' }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-gray-500 mb-1">Date de depot</div>
                        <div class="text-gray-900">{{ $deposit->created_at->format('d/m/Y à H:i') }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-gray-500 mb-1">Derniere MAJ</div>
                        <div class="text-gray-900">{{ $deposit->updated_at->format('d/m/Y à H:i') }}</div>
                    </div>
                </div>
                @if($deposit->problem_description)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="text-xs font-medium text-gray-500 mb-1">Description du probleme</div>
                    <p class="text-gray-900 whitespace-pre-line">{{ $deposit->problem_description }}</p>
                </div>
                @endif
            </div>

            {{-- Etat de l'appareil --}}
            @if($deposit->deviceCondition)
            <div class="card p-6">
                <h2 class="section-title mb-4">Etat de l'appareil</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @if($deposit->deviceCondition->screen_state)
                    <div class="flex items-start gap-2">
                        <span class="text-sm text-gray-500">Ecran:</span>
                        <span class="text-sm text-gray-900">{{ $deposit->deviceCondition->screen_state }}</span>
                    </div>
                    @endif
                    @if($deposit->deviceCondition->body_state)
                    <div class="flex items-start gap-2">
                        <span class="text-sm text-gray-500">Chassis:</span>
                        <span class="text-sm text-gray-900">{{ $deposit->deviceCondition->body_state }}</span>
                    </div>
                    @endif
                    @if($deposit->deviceCondition->battery_state)
                    <div class="flex items-start gap-2">
                        <span class="text-sm text-gray-500">Batterie:</span>
                        <span class="text-sm text-gray-900">{{ $deposit->deviceCondition->battery_state }}</span>
                    </div>
                    @endif
                    @if($deposit->deviceCondition->password_locked !== null)
                    <div class="flex items-start gap-2">
                        <span class="text-sm text-gray-500">Verrouillage:</span>
                        <span class="text-sm text-gray-900">{{ $deposit->deviceCondition->password_locked ? 'Oui' : 'Non' }}</span>
                    </div>
                    @endif
                    @if($deposit->deviceCondition->passcode)
                    <div class="flex items-start gap-2">
                        <span class="text-sm text-gray-500">Code:</span>
                        <span class="font-mono text-sm text-gray-900">{{ $deposit->deviceCondition->passcode }}</span>
                    </div>
                    @endif
                    @if($deposit->deviceCondition->notes)
                    <div class="col-span-full mt-2 pt-2 border-t border-gray-100">
                        <div class="text-xs font-medium text-gray-500 mb-1">Notes</div>
                        <p class="text-sm text-gray-900 whitespace-pre-line">{{ $deposit->deviceCondition->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Accessoires --}}
            @if($deposit->accessories && $deposit->accessories->count())
            <div class="card p-6">
                <h2 class="section-title mb-4">Accessoires</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($deposit->accessories as $accessory)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                        {{ $accessory->name ?? $accessory }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Photos --}}
            @if($deposit->photos && $deposit->photos->count())
            <div class="card p-6">
                <h2 class="section-title mb-4">Photos</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach($deposit->photos as $photo)
                    <div class="aspect-square rounded-xl overflow-hidden bg-gray-100">
                        <img src="{{ asset('storage/' . $photo->path ?? $photo) }}" alt="Photo du depot" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Colonne droite --}}
        <div class="space-y-6">
            {{-- Historique des statuts --}}
            <div class="card p-6">
                <h2 class="section-title mb-4">Historique</h2>
                @if($deposit->statusHistory && $deposit->statusHistory->count())
                <div class="space-y-0">
                    @foreach($deposit->statusHistory as $index => $history)
                    <div class="flex gap-3 relative">
                        @if(!$loop->last)
                        <div class="absolute left-[7px] top-5 w-0.5 h-full bg-gray-200"></div>
                        @endif
                        <div class="w-3.5 h-3.5 rounded-full bg-blue-600 mt-1 flex-shrink-0 relative z-10 {{ $loop->last ? 'ring-4 ring-blue-50' : '' }}"></div>
                        <div class="pb-4">
                            <div class="text-sm font-medium text-gray-900">{{ str_replace('_', ' ', ucfirst($history->status->value ?? $history->status)) }}</div>
                            <div class="text-xs text-gray-500">{{ $history->created_at->format('d/m/Y à H:i') }}</div>
                            @if($history->notes)
                            <p class="text-xs text-gray-600 mt-1">{{ $history->notes }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-gray-400">Aucun historique.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
