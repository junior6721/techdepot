@extends('layouts.app')

@section('title', 'Activation requise — TechDepot')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Message d'alerte --}}
    @if(session('warning'))
    <div class="mb-6 bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-center gap-3">
        <svg class="w-5 h-5 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        <span class="text-sm text-amber-800">{{ session('warning') }}</span>
    </div>
    @endif

    {{-- Hero --}}
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-primary-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-3">Activez votre abonnement</h1>
        <p class="text-gray-500 text-lg max-w-md mx-auto">
            Votre compte TechDepot a été créé. Pour commencer à utiliser votre atelier, activez votre abonnement.
        </p>
    </div>

    {{-- Card abonnement --}}
    <div class="card overflow-hidden">
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-primary-200 text-sm font-medium">Plan</div>
                    <div class="text-white text-2xl font-bold">{{ $planName }}</div>
                </div>
                <div class="text-right">
                    <div class="text-white text-3xl font-extrabold">{{ number_format($price, 0, ',', ' ') }} <span class="text-lg font-medium text-primary-200">{{ $currency }}</span></div>
                    <div class="text-primary-200 text-sm">{{ $duration }} jours</div>
                </div>
            </div>
        </div>

        <div class="p-8">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Ce que vous obtenez</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-8">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-gray-700">Gestion des clients</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-gray-700">Gestion des appareils</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-gray-700">Dépôts & réparations</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-gray-700">Devis & factures</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-gray-700">Paiements & restitutions</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-gray-700">Signature électronique</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-gray-700">Documents & historique</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm text-gray-700">Statistiques & rapports</span>
                </div>
            </div>

            <form method="POST" action="{{ route('subscription.pay') }}">
                @csrf
                <button type="submit" class="btn-primary w-full justify-center text-base py-3">
                    Payer {{ number_format($price, 0, ',', ' ') }} {{ $currency }}
                </button>
            </form>

            <p class="text-xs text-gray-400 text-center mt-4">
                Paiement sécurisé via FedaPay. Vous pouvez annuler à tout moment.
            </p>
        </div>
    </div>
</div>
@endsection
