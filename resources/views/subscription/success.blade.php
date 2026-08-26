@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card p-6 text-center">
        @if($success)
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Abonnement activé !</h1>
            <p class="text-gray-500 mb-4">Votre abonnement a été activé avec succès. Vous avez maintenant accès à toutes les fonctionnalités.</p>
            @if($subscription)
                <div class="bg-gray-50 rounded-xl p-4 mb-6 text-sm">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-500">Plan</span>
                        <span class="font-medium">{{ $subscription->plan_name }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-500">Du</span>
                        <span class="font-medium">{{ $subscription->starts_at?->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Au</span>
                        <span class="font-medium">{{ $subscription->ends_at?->format('d/m/Y') }}</span>
                    </div>
                </div>
            @endif
        @else
            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Échec</h1>
            <p class="text-gray-500 mb-4">{{ $message ?? 'Une erreur est survenue.' }}</p>
            <p class="text-sm text-gray-400">Veuillez réessayer ou contactez le support.</p>
        @endif
        <a href="{{ route('subscription.index') }}" class="btn-primary mt-4">
            Retour à l'abonnement
        </a>
    </div>
</div>
@endsection
