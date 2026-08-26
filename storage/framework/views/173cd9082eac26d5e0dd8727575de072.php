<?php $__env->startSection('title', 'Tableau de bord - Super Admin TechDepot'); ?>

<?php $__env->startSection('content'); ?>
<?php \Carbon\Carbon::setLocale('fr'); ?>
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Tableau de bord</h1>
        <p class="text-sm text-gray-400 mt-1">Vue globale de la plateforme TechDepot</p>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-amber-500/10">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Total Ateliers</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['total_workshops'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-indigo-500/10">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Techniciens</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['total_technicians'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-emerald-500/10">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Clients</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['total_clients'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-orange-500/10">
                    <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Appareils</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['total_devices'])); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-blue-500/10">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Dépôts total</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['total_deposits'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-emerald-500/10">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Dépôts aujourd'hui</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['deposits_today'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-violet-500/10">
                    <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Réparations</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['total_repairs'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-teal-500/10">
                    <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Restitutions</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['total_restitutions'])); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-emerald-500/10">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Abonnements actifs</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['active_subscriptions'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-red-500/10">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Abonnements expirés</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['expired_subscriptions'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-amber-500/10">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Expirent bientôt</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['expiring_soon_subscriptions'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-cyan-500/10">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Nouveaux ce mois</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['new_subscriptions_this_month'])); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-emerald-500/10">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Revenus du jour</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['revenue_today'], 0, ',', ' ')); ?> <span class="text-xs font-normal text-gray-500">FCFA</span></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-blue-500/10">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Revenus du mois</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['revenue_month'], 0, ',', ' ')); ?> <span class="text-xs font-normal text-gray-500">FCFA</span></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-indigo-500/10">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Revenus de l'année</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['revenue_year'], 0, ',', ' ')); ?> <span class="text-xs font-normal text-gray-500">FCFA</span></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-amber-500/10">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Revenus cumulés</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['revenue_total'], 0, ',', ' ')); ?> <span class="text-xs font-normal text-gray-500">FCFA</span></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-emerald-500/10">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Paiements réussis</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['successful_payments'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-red-500/10">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Paiements échoués</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['failed_payments'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-amber-500/10">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Nouveaux ateliers 24h</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['new_workshops_alert'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-red-500/10">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Abonnements expirent 7j</p>
                    <p class="text-xl font-bold text-white"><?php echo e(number_format($stats['expiring_soon_alert'])); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="admin-card p-6">
            <h2 class="text-base font-semibold text-white mb-4">Dépôts (7 derniers jours)</h2>
            <div style="height: 300px;">
                <canvas id="depositsByDayChart"></canvas>
            </div>
        </div>
        <div class="admin-card p-6">
            <h2 class="text-base font-semibold text-white mb-4">Dépôts par statut</h2>
            <div style="height: 300px;">
                <canvas id="depositsByStatusChart"></canvas>
            </div>
        </div>
    </div>

    
    <?php if(
        $stats['new_workshops_alert'] > 0 ||
        $stats['expiring_soon_alert'] > 0 ||
        $stats['failed_payments_alert'] > 0 ||
        $stats['suspended_accounts_alert'] > 0
    ): ?>
    <div class="admin-card p-6 border-amber-500/20">
        <div class="flex items-center gap-3 mb-4">
            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            <h2 class="text-base font-semibold text-amber-400">Alertes</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php if($stats['new_workshops_alert'] > 0): ?>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-amber-500/10 border border-amber-500/20">
                <span class="admin-badge"><?php echo e($stats['new_workshops_alert']); ?></span>
                <span class="text-sm text-gray-300">Ateliers nouvellement inscrits</span>
            </div>
            <?php endif; ?>
            <?php if($stats['expiring_soon_alert'] > 0): ?>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-amber-500/10 border border-amber-500/20">
                <span class="admin-badge"><?php echo e($stats['expiring_soon_alert']); ?></span>
                <span class="text-sm text-gray-300">Abonnements bientôt expirés</span>
            </div>
            <?php endif; ?>
            <?php if($stats['failed_payments_alert'] > 0): ?>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-red-500/10 border border-red-500/20">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-500/20 text-red-400 border border-red-500/30"><?php echo e($stats['failed_payments_alert']); ?></span>
                <span class="text-sm text-gray-300">Paiements échoués récents</span>
            </div>
            <?php endif; ?>
            <?php if($stats['suspended_accounts_alert'] > 0): ?>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-red-500/10 border border-red-500/20">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-500/20 text-red-400 border border-red-500/30"><?php echo e($stats['suspended_accounts_alert']); ?></span>
                <span class="text-sm text-gray-300">Comptes suspendus</span>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="admin-card">
            <div class="p-6 pb-0">
                <h2 class="text-base font-semibold text-white">Activité récente</h2>
            </div>
            <div class="mx-6 mb-6 mt-4 rounded-xl border border-white/5 overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-white/5">
                            <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Qui</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Action</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Quoi</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Quand</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php $__empty_1 = true; $__currentLoopData = $recentActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="px-4 py-3 text-sm font-medium text-gray-300"><?php echo e($log->user->name ?? 'N/A'); ?></td>
                            <td class="px-4 py-3"><span class="admin-badge"><?php echo e($log->action); ?></span></td>
                            <td class="px-4 py-3 text-sm text-gray-400"><?php echo e(class_basename($log->subject_type ?? 'N/A')); ?></td>
                            <td class="px-4 py-3 text-sm text-gray-500"><?php echo e($log->created_at->diffForHumans()); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center text-sm text-gray-500">Aucune activité récente</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card">
            <div class="p-6 pb-0">
                <h2 class="text-base font-semibold text-white">Dépôts récents</h2>
            </div>
            <div class="mx-6 mb-6 mt-4 rounded-xl border border-white/5 overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-white/5">
                            <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">N° Dépôt</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Client</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Appareil</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php $__empty_1 = true; $__currentLoopData = $recentDeposits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="px-4 py-3 text-sm font-medium text-gray-300"><?php echo e($d->depot_number); ?></td>
                            <td class="px-4 py-3 text-sm text-gray-400"><?php echo e($d->client->name ?? 'N/A'); ?></td>
                            <td class="px-4 py-3 text-sm text-gray-400"><?php echo e($d->device->brand ?? 'N/A'); ?></td>
                            <td class="px-4 py-3">
                                <?php switch($d->status):
                                    case ('en_attente'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">En attente</span>
                                        <?php break; ?>
                                    <?php case ('en_cours'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-500/20 text-blue-400 border border-blue-500/30">En cours</span>
                                        <?php break; ?>
                                    <?php case ('repare'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">Réparé</span>
                                        <?php break; ?>
                                    <?php case ('restitue'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-green-500/20 text-green-400 border border-green-500/30">Restitué</span>
                                        <?php break; ?>
                                    <?php case ('annule'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-500/20 text-red-400 border border-red-500/30">Annulé</span>
                                        <?php break; ?>
                                    <?php default: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-gray-500/20 text-gray-400 border border-gray-500/30"><?php echo e($d->status); ?></span>
                                <?php endswitch; ?>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500"><?php echo e($d->created_at->format('d/m/Y')); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-sm text-gray-500">Aucun dépôt récent</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const depositsByDayData = <?php echo json_encode($depositsByDay, 15, 512) ?>;
    const dayLabels = Object.keys(depositsByDayData).map(function (d) {
        var date = new Date(d);
        var days = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
        return days[date.getDay()] + ' ' + date.getDate() + '/' + (date.getMonth() + 1);
    });
    const dayValues = Object.values(depositsByDayData);

    new Chart(document.getElementById('depositsByDayChart'), {
        type: 'bar',
        data: {
            labels: dayLabels,
            datasets: [{
                label: 'Dépôts',
                data: dayValues,
                backgroundColor: '#f59e0b',
                borderRadius: 6,
                maxBarThickness: 48
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, color: '#6b7280' },
                    grid: { color: 'rgba(255,255,255,0.04)' }
                },
                x: {
                    ticks: { color: '#6b7280' },
                    grid: { display: false }
                }
            }
        }
    });

    const depositsByStatusData = <?php echo json_encode($depositsByStatus, 15, 512) ?>;
    const statusLabels = Object.keys(depositsByStatusData);
    const statusValues = Object.values(depositsByStatusData);
    const statusColors = {
        a_diagnostiquer: '#f59e0b',
        en_reparation: '#3b82f6',
        pret_a_recuperer: '#8b5cf6',
        restitue: '#10b981',
        en_attente: '#f59e0b',
        en_cours: '#3b82f6',
        repare: '#10b981',
        restitue: '#22c55e',
        annule: '#ef4444'
    };

    new Chart(document.getElementById('depositsByStatusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels.map(function (s) {
                var map = {
                    a_diagnostiquer: 'À diagnostiquer',
                    en_reparation: 'En réparation',
                    pret_a_recuperer: 'Prêt à récupérer',
                    restitue: 'Restitué',
                    en_attente: 'En attente',
                    en_cours: 'En cours',
                    repare: 'Réparé',
                    annule: 'Annulé'
                };
                return map[s] || s;
            }),
            datasets: [{
                data: statusValues,
                backgroundColor: statusLabels.map(function (s) { return statusColors[s] || '#6b7280'; }),
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 16, usePointStyle: true, pointStyle: 'circle', color: '#9ca3af' }
                }
            },
            cutout: '65%'
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Desktop\techdepot\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>