@extends('layouts.admin')
@section('title', 'Recherche globale - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-headline-xl">Recherche globale</h1>
        <p class="text-on-surface-variant text-body-md mt-1">Recherchez dans l'ensemble de la plateforme.</p>
    </div>

    <form method="GET" action="{{ route('admin.search.index') }}">
        <div class="card p-4">
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-on-surface-variant" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ $query }}" placeholder="Rechercher un atelier, client, dépôt, appareil, paiement..."
                       class="w-full pl-12 pr-4 py-3 rounded-lg border border-outline-variant text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500"
                       autofocus>
            </div>
        </div>
    </form>

    @if(strlen($query) >= 2 && count($results) > 0)
        <div class="flex flex-wrap gap-3 text-sm">
            @if(isset($results['workshops']) && $results['workshops']->count())
                <span class="badge-primary">{{ $results['workshops']->count() }} atelier(s)</span>
            @endif
            @if(isset($results['clients']) && $results['clients']->count())
                <span class="badge-blue">{{ $results['clients']->count() }} client(s)</span>
            @endif
            @if(isset($results['deposits']) && $results['deposits']->count())
                <span class="badge-amber">{{ $results['deposits']->count() }} dépôt(s)</span>
            @endif
            @if(isset($results['devices']) && $results['devices']->count())
                <span class="badge-purple">{{ $results['devices']->count() }} appareil(s)</span>
            @endif
            @if(isset($results['payments']) && $results['payments']->count())
                <span class="badge-green">{{ $results['payments']->count() }} paiement(s)</span>
            @endif
        </div>

        @if(isset($results['workshops']) && $results['workshops']->count())
            <div class="card overflow-hidden">
                <div class="p-5 pb-0">
                    <h2 class="section-title">Ateliers</h2>
                </div>
                <div class="table-container mx-4 mb-4">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Date création</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results['workshops'] as $workshop)
                                <tr class="cursor-pointer" onclick="window.location='{{ route('admin.workshops.show', $workshop) }}'">
                                    <td class="font-medium">{{ $workshop->name }}</td>
                                    <td class="text-on-surface-variant">{{ $workshop->email }}</td>
                                    <td class="text-on-surface-variant">{{ $workshop->phone ?? '—' }}</td>
                                    <td class="text-on-surface-variant">{{ $workshop->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(isset($results['clients']) && $results['clients']->count())
            <div class="card overflow-hidden">
                <div class="p-5 pb-0">
                    <h2 class="section-title">Clients</h2>
                </div>
                <div class="table-container mx-4 mb-4">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Téléphone</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results['clients'] as $client)
                                <tr>
                                    <td class="font-medium">{{ $client->name }}</td>
                                    <td class="text-on-surface-variant">{{ $client->phone ?? '—' }}</td>
                                    <td class="text-on-surface-variant">{{ $client->email ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(isset($results['deposits']) && $results['deposits']->count())
            <div class="card overflow-hidden">
                <div class="p-5 pb-0">
                    <h2 class="section-title">Dépôts</h2>
                </div>
                <div class="table-container mx-4 mb-4">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>N° Dépôt</th>
                                <th>Client</th>
                                <th>Problème déclaré</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results['deposits'] as $deposit)
                                <tr>
                                    <td class="font-medium">{{ $deposit->depot_number }}</td>
                                    <td class="text-on-surface-variant">{{ $deposit->client->name ?? '—' }}</td>
                                    <td class="text-on-surface-variant">{{ Str::limit($deposit->probleme_declare, 50) }}</td>
                                    <td class="text-on-surface-variant">{{ $deposit->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(isset($results['devices']) && $results['devices']->count())
            <div class="card overflow-hidden">
                <div class="p-5 pb-0">
                    <h2 class="section-title">Appareils</h2>
                </div>
                <div class="table-container mx-4 mb-4">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Marque</th>
                                <th>Modèle</th>
                                <th>Série</th>
                                <th>IMEI</th>
                                <th>Client</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results['devices'] as $device)
                                <tr>
                                    <td class="font-medium">{{ $device->brand }}</td>
                                    <td class="text-on-surface-variant">{{ $device->model ?? '—' }}</td>
                                    <td class="text-on-surface-variant text-xs font-mono">{{ $device->serial ?? '—' }}</td>
                                    <td class="text-on-surface-variant text-xs font-mono">{{ $device->imei ?? '—' }}</td>
                                    <td class="text-on-surface-variant">{{ $device->client->name ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(isset($results['payments']) && $results['payments']->count())
            <div class="card overflow-hidden">
                <div class="p-5 pb-0">
                    <h2 class="section-title">Paiements</h2>
                </div>
                <div class="table-container mx-4 mb-4">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Atelier</th>
                                <th>Montant</th>
                                <th>Référence</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results['payments'] as $payment)
                                <tr>
                                    <td class="font-medium">#{{ $payment->id }}</td>
                                    <td class="text-on-surface-variant">{{ $payment->user->name ?? '—' }}</td>
                                    <td class="font-medium">{{ number_format($payment->amount, 0, ',', ' ') }} {{ $payment->currency }}</td>
                                    <td class="text-on-surface-variant text-xs font-mono">{{ $payment->reference ?? $payment->transaction_id ?? '—' }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($payment->status) {
                                                'approved' => 'badge-green',
                                                'failed' => 'badge-red',
                                                'pending' => 'badge-amber',
                                                default => 'badge-slate',
                                            };
                                        @endphp
                                        <span class="{{ $statusClass }}">{{ $payment->status }}</span>
                                    </td>
                                    <td class="text-on-surface-variant">{{ $payment->paid_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @elseif(strlen($query) >= 2)
        <div class="card p-12 text-center">
            <svg class="w-12 h-12 mx-auto text-on-surface-variant/40 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <p class="text-on-surface-variant">Aucun résultat pour « {{ $query }} ».</p>
        </div>
    @elseif(strlen($query) > 0)
        <div class="card p-12 text-center">
            <p class="text-on-surface-variant">Veuillez saisir au moins 2 caractères pour lancer la recherche.</p>
        </div>
    @endif
</div>
@endsection
