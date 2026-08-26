@extends('layouts.app')
@section('content')
<div class="max-w-xl mx-auto">
    <div class="card p-6">
        <h1 class="text-xl font-bold mb-4">Reçu d'abonnement</h1>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Réf:</span><span class="font-medium">#{{ $payment->id }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Montant:</span><span class="font-medium">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Statut:</span><span class="badge-green">{{ $payment->status }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Date:</span><span class="font-medium">{{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}</span></div>
        </div>
        <a href="{{ route('subscription.index') }}" class="btn-secondary mt-6">Retour</a>
    </div>
</div>
@endsection
