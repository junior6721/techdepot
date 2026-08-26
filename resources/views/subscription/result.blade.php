@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card p-6 text-center">
        @if($success)
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Succès</h1>
        @else
            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Échec du paiement</h1>
        @endif
        <p class="text-gray-500 mb-2">{{ $message }}</p>
        @if(!$success && isset($status))
            <p class="text-sm text-gray-400 mb-4">Statut : {{ $status }}</p>
        @endif
        <a href="{{ route('subscription.index') }}" class="btn-primary mt-4">
            Retour à l'abonnement
        </a>
    </div>
</div>
@endsection
