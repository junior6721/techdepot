@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Statistiques</h1>
        <p class="text-sm text-gray-500">Analyse de l'activité de votre atelier</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card :value="number_format($stats['total_revenue'], 0, ',', ' ')" label="CA Total (FCFA)" color="primary"><x-slot name="icon">◆</x-slot></x-stat-card>
        <x-stat-card :value="$stats['total_deposits']" label="Dépôts" color="blue"><x-slot name="icon">📦</x-slot></x-stat-card>
        <x-stat-card :value="number_format($stats['avg_repair_time'], 1)" label="Temps moyen rép. (j)" color="purple"><x-slot name="icon">⏱</x-slot></x-stat-card>
        <x-stat-card :value="$stats['total_clients']" label="Clients" color="green"><x-slot name="icon">👤</x-slot></x-stat-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Chiffre d'affaires par mois</h2>
            <div class="h-64">
                <canvas id="chartMonthlyRevenue"></canvas>
            </div>
        </div>
        <div class="card p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Dépôts par statut</h2>
            <div class="h-64">
                <canvas id="chartDepositsByStatus"></canvas>
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Types d'appareils</h2>
        <div class="h-64">
            <canvas id="chartDeviceTypes"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const monthlyRevenueData = @json($charts['monthly_revenue']);
    const depositsByStatusData = @json($charts['deposits_by_status']);
    const deviceTypesData = @json($charts['device_types']);

    new Chart(document.getElementById('chartMonthlyRevenue'), {
        type: 'bar',
        data: {
            labels: monthlyRevenueData.labels,
            datasets: [{
                label: 'Chiffre d\'affaires (FCFA)',
                data: monthlyRevenueData.data,
                backgroundColor: 'rgba(59, 130, 246, 0.5)',
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                        }
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('chartDepositsByStatus'), {
        type: 'doughnut',
        data: {
            labels: depositsByStatusData.labels,
            datasets: [{
                data: depositsByStatusData.data,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.7)',
                    'rgba(249, 115, 22, 0.7)',
                    'rgba(234, 179, 8, 0.7)',
                    'rgba(34, 197, 94, 0.7)',
                    'rgba(168, 85, 247, 0.7)',
                    'rgba(236, 72, 153, 0.7)',
                    'rgba(107, 114, 128, 0.7)',
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    new Chart(document.getElementById('chartDeviceTypes'), {
        type: 'pie',
        data: {
            labels: deviceTypesData.labels,
            datasets: [{
                data: deviceTypesData.data,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.7)',
                    'rgba(168, 85, 247, 0.7)',
                    'rgba(234, 179, 8, 0.7)',
                    'rgba(34, 197, 94, 0.7)',
                    'rgba(249, 115, 22, 0.7)',
                    'rgba(236, 72, 153, 0.7)',
                    'rgba(20, 184, 166, 0.7)',
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>
@endpush
@endsection