@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Mon abonnement</h1>
        <p class="text-sm text-gray-500">Gestion de votre abonnement TechDepot</p>
    </div>

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Colonne principale --}}
        <div class="lg:col-span-2 space-y-6">
            @if($activeSubscription)
                <div class="card p-6 border-l-4 border-l-green-500">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Abonnement actif</h2>
                            <p class="text-sm text-gray-500 mt-1">Plan {{ $activeSubscription->plan_name ?? $planName }}</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                            Actif
                        </span>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500">Date de début</p>
                            <p class="text-sm font-medium text-gray-900">{{ $activeSubscription->starts_at?->format('d/m/Y') ?? '—' }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500">Date de fin</p>
                            <p class="text-sm font-medium text-gray-900">{{ $activeSubscription->ends_at?->format('d/m/Y') ?? '—' }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500">Durée</p>
                            <p class="text-sm font-medium text-gray-900">{{ $activeSubscription->duration_days ?? $duration }} jours</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500">Jours restants</p>
                            <p class="text-sm font-medium text-gray-900">{{ $activeSubscription->daysRemaining() }}</p>
                        </div>
                    </div>
                    @if($activeSubscription->isExpiringSoon())
                        <div class="mt-4 bg-amber-50 border border-amber-200 rounded-xl p-3 text-sm text-amber-700">
                            Cet abonnement expire bientôt. Pensez à le renouveler.
                        </div>
                    @endif
                </div>
            @else
                <div class="card p-6 border-l-4 border-l-amber-500">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Pas d'abonnement actif</h3>
                            <p class="text-sm text-gray-500">Souscrivez un abonnement pour débloquer toutes les fonctionnalités.</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('subscription.checkout') }}" class="btn-primary">
                            Souscrire maintenant
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            <div class="card p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Informations du plan</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Plan</span>
                        <span class="font-medium text-gray-900">{{ $planName }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Prix</span>
                        <span class="font-medium text-gray-900">{{ number_format($price, 0, ',', ' ') }} {{ $currency }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Durée</span>
                        <span class="font-medium text-gray-900">{{ $duration }} jours</span>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('subscription.checkout') }}" class="btn-primary w-full justify-center">
                        {{ $activeSubscription ? 'Renouveler' : 'S\'abonner' }}
                    </a>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Aide</h3>
                <p class="text-sm text-gray-500">Votre abonnement est lié à votre atelier. Contactez l'administrateur pour toute question.</p>
            </div>
        </div>
    </div>
</div>
@endsection
