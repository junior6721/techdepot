@extends('layouts.admin')
@section('title', 'Statistiques - Admin TechDepot')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-headline-xl">Statistiques de la plateforme</h1>
        <p class="text-on-surface-variant text-body-md mt-1">Vue analytique complète de TechDepot.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #d6e0f1;">
                    <svg class="w-6 h-6" style="color: #1e3a8a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Utilisateurs totaux</p>
                    <p class="text-headline-lg">{{ number_format($totalUsers) }}</p>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #e0e7ff;">
                    <svg class="w-6 h-6" style="color: #3730a3;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Techniciens</p>
                    <p class="text-headline-lg">{{ number_format($totalTechnicians) }}</p>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #d1fae5;">
                    <svg class="w-6 h-6" style="color: #065f46;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Clients</p>
                    <p class="text-headline-lg">{{ number_format($totalClients) }}</p>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #fff3e0;">
                    <svg class="w-6 h-6" style="color: #e65100;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Appareils</p>
                    <p class="text-headline-lg">{{ number_format($totalDevices) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #d1fae5;">
                    <svg class="w-6 h-6" style="color: #065f46;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Abonnements actifs</p>
                    <p class="text-headline-lg">{{ number_format($activeSubscriptions) }}</p>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #ffdad6;">
                    <svg class="w-6 h-6" style="color: #93000a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Abonnements expirés</p>
                    <p class="text-headline-lg">{{ number_format($expiredSubscriptions) }}</p>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #d1fae5;">
                    <svg class="w-6 h-6" style="color: #065f46;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Paiements approuvés</p>
                    <p class="text-headline-lg">{{ number_format($approvedPayments) }}</p>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #ffdad6;">
                    <svg class="w-6 h-6" style="color: #93000a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Paiements échoués</p>
                    <p class="text-headline-lg">{{ number_format($failedPayments) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #d1fae5;">
                    <svg class="w-6 h-6" style="color: #065f46;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Revenus ce mois</p>
                    <p class="text-headline-lg">{{ number_format($revenueMonth, 0, ',', ' ') }} <span class="text-body-sm font-normal text-on-surface-variant">FCFA</span></p>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #e0e7ff;">
                    <svg class="w-6 h-6" style="color: #3730a3;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Revenus cette année</p>
                    <p class="text-headline-lg">{{ number_format($revenueYear, 0, ',', ' ') }} <span class="text-body-sm font-normal text-on-surface-variant">FCFA</span></p>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #d6e0f1;">
                    <svg class="w-6 h-6" style="color: #1e3a8a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <p class="text-body-sm text-on-surface-variant">Revenus cumulés</p>
                    <p class="text-headline-lg">{{ number_format($revenueTotal, 0, ',', ' ') }} <span class="text-body-sm font-normal text-on-surface-variant">FCFA</span></p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card p-6">
            <h2 class="section-title mb-4">Revenus mensuels (12 derniers mois)</h2>
            <div style="height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
        <div class="card p-6">
            <h2 class="section-title mb-4">Dépôts par jour (30 derniers jours)</h2>
            <div style="height: 300px;">
                <canvas id="depositsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card p-6">
            <h2 class="section-title mb-4">Dépôts par statut</h2>
            <div style="height: 300px;">
                <canvas id="depositsStatusChart"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="p-6 pb-0">
                <h2 class="section-title">Top techniciens</h2>
            </div>
            <div class="table-container mx-4 mb-4">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Technicien</th>
                            <th>Dépôts</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topTechnicians as $tech)
                            <tr>
                                <td class="font-medium">{{ $tech->name }}</td>
                                <td><span class="badge-primary">{{ $tech->deposits_count }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-4 py-8 text-center text-on-surface-variant">Aucun technicien.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const revenueData = @json($revenueByMonth);
    const revenueLabels = Object.keys(revenueData);
    const revenueValues = Object.values(revenueData);

    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: revenueLabels.map(function(m) {
                var parts = m.split('-');
                var months = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
                return months[parseInt(parts[1])-1] + ' ' + parts[0].slice(2);
            }),
            datasets: [{
                label: 'Revenus (FCFA)',
                data: revenueValues,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#3b82f6'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#e5e7eb' } },
                x: { grid: { display: false } }
            }
        }
    });

    const depositsDayData = @json($depositsByDay);
    const dayLabels = Object.keys(depositsDayData);
    const dayValues = Object.values(depositsDayData);

    new Chart(document.getElementById('depositsChart'), {
        type: 'bar',
        data: {
            labels: dayLabels.map(function(d) {
                var date = new Date(d);
                var days = ['Dim','Lun','Mar','Mer','Jeu','Ven','Sam'];
                return days[date.getDay()] + ' ' + date.getDate() + '/' + (date.getMonth()+1);
            }),
            datasets: [{
                label: 'Dépôts',
                data: dayValues,
                backgroundColor: '#3b82f6',
                borderRadius: 6,
                maxBarThickness: 48
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#e5e7eb' } },
                x: { grid: { display: false } }
            }
        }
    });

    const statusData = @json($depositsByStatus);
    const statusLabels = Object.keys(statusData);
    const statusValues = Object.values(statusData);
    const statusColors = { en_attente: '#f59e0b', en_cours: '#3b82f6', repare: '#10b981', restitue: '#22c55e', annule: '#ef4444' };

    new Chart(document.getElementById('depositsStatusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels.map(function(s) {
                return { en_attente: 'En attente', en_cours: 'En cours', repare: 'Réparé', restitue: 'Restitué', annule: 'Annulé' }[s] || s;
            }),
            datasets: [{
                data: statusValues,
                backgroundColor: statusLabels.map(function(s) { return statusColors[s] || '#6b7280'; }),
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true, pointStyle: 'circle' } } },
            cutout: '65%'
        }
    });
});
</script>
@endsection
