@extends('layouts.admin')
@section('title', 'Fiche atelier - Admin TechDepot')

@section('content')
<div class="space-y-6">
    {{-- Back + Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.workshops.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $workshop->name }}</h1>
                    @php
                        $statusClass = match($workshop->status ?? 'active') {
                            'active' => 'badge-green',
                            'suspended' => 'badge-red',
                            default => 'badge-slate',
                        };
                        $statusLabel = match($workshop->status ?? 'active') {
                            'active' => 'Actif',
                            'suspended' => 'Suspendu',
                            default => 'Inconnu',
                        };
                    @endphp
                    <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                </div>
                <p class="text-sm text-gray-500">Inscrit le {{ $workshop->created_at->format('d/m/Y à H:i') }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if(($workshop->status ?? 'active') === 'active')
                <button type="button" onclick="document.getElementById('suspendModal').classList.remove('hidden')" class="btn-danger">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    Suspendre
                </button>
            @else
                <button type="button" onclick="document.getElementById('reactivateModal').classList.remove('hidden')" class="btn-primary">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Réactiver
                </button>
            @endif
            <a href="{{ route('admin.workshops.impersonate', $workshop) }}" class="btn-secondary" onclick="return confirm('Se connecter en tant que {{ $workshop->name }} ?')">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Se connecter en tant que ce technicien
            </a>
        </div>
    </div>

    {{-- Informations --}}
    <div class="card p-6">
        <h2 class="section-title mb-4">Informations</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Nom</p>
                <p class="mt-1 text-sm text-gray-900">{{ $workshop->name }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Logo</p>
                <div class="mt-1">
                    @if($workshop->avatar)
                        <img src="{{ $workshop->avatar }}" alt="Logo" class="w-12 h-12 rounded-lg object-cover">
                    @else
                        <span class="text-sm text-gray-400">Aucun logo</span>
                    @endif
                </div>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Adresse</p>
                <p class="mt-1 text-sm text-gray-900">{{ $workshop->address ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Téléphone</p>
                <p class="mt-1 text-sm text-gray-900">{{ $workshop->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</p>
                <p class="mt-1 text-sm text-gray-900">{{ $workshop->email }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Date création</p>
                <p class="mt-1 text-sm text-gray-900">{{ $workshop->created_at->format('d/m/Y à H:i') }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Statut</p>
                <div class="mt-1">
                    <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Utilisateur --}}
    <div class="card p-6">
        <h2 class="section-title mb-4">Utilisateur</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Technicien propriétaire</p>
                <p class="mt-1 text-sm text-gray-900">{{ $workshop->name }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</p>
                <p class="mt-1 text-sm text-gray-900">{{ $workshop->email }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Téléphone</p>
                <p class="mt-1 text-sm text-gray-900">{{ $workshop->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Dernière connexion</p>
                <p class="mt-1 text-sm text-gray-900">{{ $workshop->last_login_at ? $workshop->last_login_at->diffForHumans() : 'Jamais' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Statut du compte</p>
                <div class="mt-1">
                    @if($workshop->email_verified_at)
                        <span class="badge-green">Vérifié</span>
                    @else
                        <span class="badge-amber">Non vérifié</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card :value="$clients->count()" label="Clients" color="blue"/>
        <x-stat-card :value="$deposits->total()" label="Dépôts" color="purple"/>
        <x-stat-card :value="$repairs->total()" label="Réparations" color="orange"/>
        <x-stat-card :value="$payments->total()" label="Paiements" color="green"/>
    </div>

    {{-- Abonnement --}}
    <div class="card p-6">
        <h2 class="section-title mb-4">Abonnement</h2>
        @if($workshop->activeSubscription)
            @php $sub = $workshop->activeSubscription; @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Offre actuelle</p>
                    <p class="mt-1 text-sm font-medium text-gray-900">{{ $sub->plan?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Prix payé</p>
                    <p class="mt-1 text-sm text-gray-900">{{ number_format($sub->amount ?? 0, 0, ',', ' ') }} FCFA</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Date début</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $sub->starts_at?->format('d/m/Y') ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Date expiration</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $sub->ends_at?->format('d/m/Y') ?? '—' }}</p>
                </div>
            </div>
        @else
            <p class="text-sm text-gray-500 mb-6">Aucun abonnement actif.</p>
        @endif

        {{-- Historique des abonnements --}}
        @if($workshop->subscriptions->count())
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Historique des abonnements</h3>
            <div class="table-container mb-6">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Offre</th>
                            <th>Montant</th>
                            <th>Début</th>
                            <th>Fin</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($workshop->subscriptions as $subscription)
                            <tr>
                                <td class="font-medium text-gray-900">{{ $subscription->plan?->name ?? '—' }}</td>
                                <td class="text-gray-700">{{ number_format($subscription->amount ?? 0, 0, ',', ' ') }} FCFA</td>
                                <td class="text-gray-500">{{ $subscription->starts_at?->format('d/m/Y') ?? '—' }}</td>
                                <td class="text-gray-500">{{ $subscription->ends_at?->format('d/m/Y') ?? '—' }}</td>
                                <td>
                                    @php
                                        $subStatusClass = match($subscription->status) {
                                            'active' => 'badge-green',
                                            'expired' => 'badge-red',
                                            'cancelled' => 'badge-slate',
                                            default => 'badge-slate',
                                        };
                                    @endphp
                                    <span class="{{ $subStatusClass }}">{{ ucfirst($subscription->status) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Historique des paiements --}}
        @if($payments->count())
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Historique des paiements</h3>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Méthode</th>
                            <th>Référence</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td class="text-gray-500">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-gray-700">{{ number_format($payment->amount ?? 0, 0, ',', ' ') }} FCFA</td>
                                <td class="text-gray-500">{{ $payment->method ?? '—' }}</td>
                                <td class="font-mono text-xs text-gray-500">{{ $payment->reference ?? '—' }}</td>
                                <td>
                                    @php
                                        $payStatusClass = match($payment->status ?? 'pending') {
                                            'completed' => 'badge-green',
                                            'pending' => 'badge-amber',
                                            'failed' => 'badge-red',
                                            default => 'badge-slate',
                                        };
                                    @endphp
                                    <span class="{{ $payStatusClass }}">{{ ucfirst($payment->status ?? 'pending') }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($payments->hasPages())
                <div class="mt-3">
                    {{ $payments->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Actions --}}
    <div class="card p-6">
        <h2 class="section-title mb-4">Actions</h2>
        <div class="flex flex-wrap gap-3">
            @if(($workshop->status ?? 'active') === 'active')
                <button type="button" onclick="document.getElementById('suspendModal').classList.remove('hidden')" class="btn-danger">
                    Suspendre l'atelier
                </button>
            @else
                <button type="button" onclick="document.getElementById('reactivateModal').classList.remove('hidden')" class="btn-primary">
                    Réactiver l'atelier
                </button>
            @endif
            <a href="{{ route('admin.workshops.impersonate', $workshop) }}" class="btn-secondary" onclick="return confirm('Se connecter en tant que {{ $workshop->name }} ?')">
                Se connecter en tant que ce technicien
            </a>
        </div>
    </div>
</div>

{{-- Modals --}}
@include('admin.workshops.partials.suspend-modal')
@include('admin.workshops.partials.reactivate-modal')
@endsection
