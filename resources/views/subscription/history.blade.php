@extends('layouts.app')
@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Historique des abonnements</h1>
    @forelse($payments as $sub)
        <div class="card p-4 mb-3">
            <div class="flex justify-between">
                <div>
                    <div class="font-semibold">{{ $sub->plan_name ?? 'TechDepot Pro' }}</div>
                    <div class="text-sm text-gray-500">{{ $sub->created_at->format('d/m/Y') }}</div>
                </div>
                <span class="badge-green">Terminé</span>
            </div>
        </div>
    @empty
        <div class="card p-6 text-center text-gray-500">Aucun historique.</div>
    @endforelse
    {{ $payments->links() }}
</div>
@endsection
