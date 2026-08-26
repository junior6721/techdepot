@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Paiements</h1>
            <p class="text-sm text-gray-500">Historique des paiements reçus</p>
        </div>
        <a href="{{ route('payments.create') }}" class="btn-primary">+ Nouveau paiement</a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Référence</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Client</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Dépôt</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Montant</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Méthode</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Statut</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $payment->reference ?? '—' }}</td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-gray-900">{{ $payment->deposit->client->name ?? '—' }}</div>
                        </td>
                        <td class="px-5 py-3">
                            <a href="{{ route('deposits.show', $payment->deposit) }}" class="font-mono text-xs font-semibold text-primary-600 hover:text-primary-700">{{ $payment->deposit->depot_number ?? 'N/A' }}</a>
                        </td>
                        <td class="px-5 py-3 text-gray-900 font-medium">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</td>
                        <td class="px-5 py-3">
                            @php
                                $methodColors = ['cash' => 'bg-emerald-100 text-emerald-700', 'momo' => 'bg-orange-100 text-orange-700', 'om' => 'bg-yellow-100 text-yellow-700', 'carte' => 'bg-blue-100 text-blue-700'];
                            @endphp
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $methodColors[$payment->method] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst($payment->method) }}</span>
                        </td>
                        <td class="px-5 py-3">
                            @php
                                $statusColors = ['paid' => 'bg-emerald-100 text-emerald-700', 'pending' => 'bg-amber-100 text-amber-700', 'failed' => 'bg-red-100 text-red-700'];
                                $statusLabels = ['paid' => 'Payé', 'pending' => 'En attente', 'failed' => 'Échoué'];
                            @endphp
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">{{ $statusLabels[$payment->status] ?? $payment->status }}</span>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : $payment->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <p class="text-sm">Aucun paiement enregistré.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
        <div class="px-5 py-3 border-t border-gray-100">{{ $payments->links() }}</div>
        @endif
    </div>
</div>
@endsection
