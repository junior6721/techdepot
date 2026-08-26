@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Acheter l'abonnement</h1>
            <p class="text-sm text-gray-500 mt-1">Souscrivez au plan {{ $planName }}</p>
        </div>

        <div class="bg-gray-50 rounded-xl p-5 space-y-3">
            <div class="flex justify-between">
                <span class="text-sm text-gray-600">Plan</span>
                <span class="text-sm font-semibold text-gray-900">{{ $planName }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-600">Prix</span>
                <span class="text-sm font-semibold text-gray-900">{{ number_format($price, 0, ',', ' ') }} {{ $currency }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-600">Durée</span>
                <span class="text-sm font-semibold text-gray-900">{{ $duration }} jours</span>
            </div>
        </div>

        <p class="text-sm text-gray-500">
            Vous serez facturé {{ number_format($price, 0, ',', ' ') }} {{ $currency }} au terme de chaque période d'abonnement ({{ $duration }} jours).
        </p>

        <div class="space-y-3">
            <form method="POST" action="{{ route('subscription.pay') }}">
                @csrf
                <button type="submit" class="btn-primary w-full justify-center">
                    Payer maintenant — {{ number_format($price, 0, ',', ' ') }} {{ $currency }}
                </button>
            </form>
            <a href="{{ route('subscription.index') }}" class="btn-secondary w-full justify-center">
                Continuer sans abonnement
            </a>
        </div>
    </div>
</div>
@endsection
