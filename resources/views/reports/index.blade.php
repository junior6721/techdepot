@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Rapports</h1>
        <p class="text-sm text-gray-500">Génération de rapports personnalisés</p>
    </div>

    <div class="card p-6">
        <form method="GET" action="{{ route('reports.generate') }}" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de début</label>
                    <input type="date" name="date_from" value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de fin</label>
                    <input type="date" name="date_to" value="{{ request('date_to', now()->format('Y-m-d')) }}"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary">
                    Générer le rapport
                </button>
            </div>
        </form>
    </div>

    @if(isset($report))
    <div class="space-y-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card p-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                        <span class="text-lg">📦</span>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-900">{{ number_format($report['total_deposits']) }}</div>
                        <div class="text-xs text-gray-500">Dépôts</div>
                    </div>
                </div>
            </div>
            <div class="card p-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center">
                        <span class="text-lg">🔧</span>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-900">{{ number_format($report['total_repairs']) }}</div>
                        <div class="text-xs text-gray-500">Réparations terminées</div>
                    </div>
                </div>
            </div>
            <div class="card p-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center">
                        <span class="text-lg">💰</span>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-900">{{ number_format($report['total_revenue'], 0, ',', ' ') }}</div>
                        <div class="text-xs text-gray-500">CA (FCFA)</div>
                    </div>
                </div>
            </div>
            <div class="card p-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
                        <span class="text-lg">✓</span>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-900">{{ number_format($report['total_payments'], 0, ',', ' ') }}</div>
                        <div class="text-xs text-gray-500">Encaissé (FCFA)</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Détails du rapport</h2>
                <p class="text-sm text-gray-500">Du {{ \Carbon\Carbon::parse($report['date_from'])->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($report['date_to'])->format('d/m/Y') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="text-left px-5 py-3 font-semibold text-gray-600">Métrique</th>
                            <th class="text-right px-5 py-3 font-semibold text-gray-600">Valeur</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-50">
                            <td class="px-5 py-3 text-gray-700">Nouveaux dépôts</td>
                            <td class="px-5 py-3 text-right font-medium text-gray-900">{{ $report['total_deposits'] }}</td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="px-5 py-3 text-gray-700">Nouveaux clients</td>
                            <td class="px-5 py-3 text-right font-medium text-gray-900">{{ $report['new_clients'] }}</td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="px-5 py-3 text-gray-700">Réparations terminées</td>
                            <td class="px-5 py-3 text-right font-medium text-gray-900">{{ $report['completed_repairs'] }}</td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="px-5 py-3 text-gray-700">Taux de complétion</td>
                            <td class="px-5 py-3 text-right font-medium text-gray-900">{{ $report['completion_rate'] }}%</td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="px-5 py-3 text-gray-700">Chiffre d'affaires</td>
                            <td class="px-5 py-3 text-right font-medium text-green-600">{{ number_format($report['total_revenue'], 0, ',', ' ') }} FCFA</td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="px-5 py-3 text-gray-700">Encaissements</td>
                            <td class="px-5 py-3 text-right font-medium text-blue-600">{{ number_format($report['total_payments'], 0, ',', ' ') }} FCFA</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-700">Solde impayé</td>
                            <td class="px-5 py-3 text-right font-medium text-red-600">{{ number_format($report['outstanding_balance'], 0, ',', ' ') }} FCFA</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="card p-12 text-center">
        <div class="text-gray-400 mb-4">
            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25A2.25 2.25 0 015.25 3h13.5A2.25 2.25 0 0121 5.25z"/></svg>
        </div>
        <p class="text-gray-500 font-medium">Sélectionnez une période et cliquez sur "Générer le rapport"</p>
    </div>
    @endif
</div>
@endsection
