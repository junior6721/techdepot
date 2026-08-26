<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? config('app.name', 'TechDepot')); ?></title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet"/>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="font-sans antialiased bg-slate-50">
<?php
    $user = Auth::user();
    $hasSub = $user->hasActiveSubscription();
?>
<div class="flex min-h-screen" x-data="{ sidebarOpen: false, searchOpen: false }">

    
    <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-white flex flex-col transition-transform duration-200"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        
        <div class="h-16 flex items-center gap-3 px-5 border-b border-slate-700/50 flex-shrink-0">
            <div class="w-9 h-9 bg-primary-600 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
            </div>
            <div>
                <div class="text-sm font-bold tracking-tight leading-none">TECHDEPOT</div>
                <div class="text-[10px] text-slate-400 leading-tight mt-0.5">Service de maintenance et réparation</div>
            </div>
        </div>

        
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 text-sm">

            
            <div class="px-3 pt-1 pb-2"><div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Principal</div></div>
            <?php if($hasSub): ?>
            <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Tableau de bord
            </a>
            <?php else: ?>
            <a href="<?php echo e(route('subscription.required')); ?>" class="sidebar-link">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Tableau de bord
                <span class="ml-auto text-[9px] text-slate-500">🔒</span>
            </a>
            <?php endif; ?>

            
            <div class="px-3 pt-5 pb-2"><div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Gestion</div></div>
            <?php if($hasSub): ?>
            <a href="<?php echo e(route('clients.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('clients.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Clients
            </a>
            <a href="<?php echo e(route('devices.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('devices.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Appareils
            </a>
            <a href="<?php echo e(route('deposits.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('deposits.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Dépôts
            </a>
            <a href="<?php echo e(route('repairs.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('repairs.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Réparations
            </a>
            <a href="<?php echo e(route('exit-slips.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('exit-slips.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                Bons de sortie
            </a>
            <?php else: ?>
            <a href="<?php echo e(route('subscription.required')); ?>" class="sidebar-link opacity-50 cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Clients
                <span class="ml-auto text-[9px] text-slate-500">🔒</span>
            </a>
            <a href="<?php echo e(route('subscription.required')); ?>" class="sidebar-link opacity-50 cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Appareils
                <span class="ml-auto text-[9px] text-slate-500">🔒</span>
            </a>
            <a href="<?php echo e(route('subscription.required')); ?>" class="sidebar-link opacity-50 cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Dépôts
                <span class="ml-auto text-[9px] text-slate-500">🔒</span>
            </a>
            <a href="<?php echo e(route('subscription.required')); ?>" class="sidebar-link opacity-50 cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Réparations
                <span class="ml-auto text-[9px] text-slate-500">🔒</span>
            </a>
            <a href="<?php echo e(route('subscription.required')); ?>" class="sidebar-link opacity-50 cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                Bons de sortie
                <span class="ml-auto text-[9px] text-slate-500">🔒</span>
            </a>
            <?php endif; ?>

            
            <div class="px-3 pt-5 pb-2"><div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Finances</div></div>
            <?php if($hasSub): ?>
            <a href="<?php echo e(route('invoices.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('invoices.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                Factures
            </a>
            <a href="<?php echo e(route('payments.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('payments.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Paiements
            </a>
            <?php else: ?>
            <a href="<?php echo e(route('subscription.required')); ?>" class="sidebar-link opacity-50 cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                Factures
                <span class="ml-auto text-[9px] text-slate-500">🔒</span>
            </a>
            <a href="<?php echo e(route('subscription.required')); ?>" class="sidebar-link opacity-50 cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Paiements
                <span class="ml-auto text-[9px] text-slate-500">🔒</span>
            </a>
            <?php endif; ?>

            
            <div class="px-3 pt-5 pb-2"><div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Analytique</div></div>
            <?php if($hasSub): ?>
            <a href="<?php echo e(route('stats.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('stats.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Statistiques
            </a>
            <a href="<?php echo e(route('reports.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Rapports
            </a>
            <?php else: ?>
            <a href="<?php echo e(route('subscription.required')); ?>" class="sidebar-link opacity-50 cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Statistiques
                <span class="ml-auto text-[9px] text-slate-500">🔒</span>
            </a>
            <a href="<?php echo e(route('subscription.required')); ?>" class="sidebar-link opacity-50 cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Rapports
                <span class="ml-auto text-[9px] text-slate-500">🔒</span>
            </a>
            <?php endif; ?>

            
            <div class="px-3 pt-5 pb-2"><div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Compte</div></div>
            <a href="<?php echo e(route('notifications.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('notifications.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                Notifications
            </a>
            <a href="<?php echo e(route('subscription.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('subscription.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Mon abonnement
                <?php $sub = Auth::user()->activeSubscription()->first(); ?>
                <?php if($sub && $sub->isExpiringSoon()): ?>
                    <span class="ml-auto text-[9px] bg-amber-500 text-white px-1.5 py-0.5 rounded-full font-bold"><?php echo e($sub->daysRemaining()); ?>j</span>
                <?php elseif(!$sub || !$sub->isActive()): ?>
                    <span class="ml-auto text-[9px] bg-red-500 text-white px-1.5 py-0.5 rounded-full font-bold">REQUIS</span>
                <?php endif; ?>
            </a>
            <a href="<?php echo e(route('profile.edit')); ?>" class="sidebar-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Mon profil
            </a>
            <a href="<?php echo e(route('settings.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('settings.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Paramètres
            </a>

            
            <?php if(Auth::user()->isAdmin()): ?>
            <div class="px-3 pt-5 pb-2"><div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Administration</div></div>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.*') ? 'active' : ''); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Administration
            </a>
            <?php endif; ?>
        </nav>

        
        <div class="flex-shrink-0 border-t border-slate-700/50 p-3">
            <div class="flex items-center gap-3 px-2">
                <div class="w-8 h-8 rounded-full bg-primary-600 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                    <?php echo e(substr(Auth::user()->name, 0, 2)); ?>

                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-semibold text-white truncate"><?php echo e(Auth::user()->name); ?></div>
                    <div class="text-[10px] text-slate-400 truncate"><?php echo e(ucfirst(Auth::user()->role)); ?></div>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="flex-shrink-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-slate-400 hover:text-white transition-colors" title="Déconnexion">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    
    <div class="flex-1 lg:ml-64 flex flex-col min-h-screen">

        
        <header class="h-16 bg-white border-b border-gray-100 flex items-center px-4 sm:px-6 flex-shrink-0 sticky top-0 z-30">
            
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 -ml-2 text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            
            <div class="flex-1 max-w-xl mx-4 hidden sm:block">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" placeholder="Rechercher un client, appareil, dépôt..."
                           class="w-full pl-10 pr-4 py-2 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-400 transition-colors"
                           x-data="" @keydown.escape="$el.blur()" />
                </div>
            </div>

            
            <div class="flex items-center gap-2 sm:gap-3 ml-auto">
                
                <?php $subActive = Auth::user()->activeSubscription()->first(); ?>
                <?php if($subActive && $subActive->isActive()): ?>
                    <span class="hidden sm:inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold border border-emerald-100">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                        Actif
                    </span>
                <?php else: ?>
                    <a href="<?php echo e(route('subscription.index')); ?>" class="hidden sm:inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-[11px] font-semibold border border-red-100 hover:bg-red-100 transition-colors">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                        Inactif
                    </a>
                <?php endif; ?>

                
                <div class="relative" x-data="{ notifOpen: false, notifs: [], unreadCount: 0 }" x-init="
                    fetch('<?php echo e(route('notifications.unread-count')); ?>').then(r => r.json()).then(d => unreadCount = d.count);
                    $watch('notifOpen', v => { if(v) fetch('<?php echo e(route('notifications.recent')); ?>').then(r => r.json()).then(d => notifs = d); });
                ">
                    <button @click="notifOpen = !notifOpen" class="relative p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-50 rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <template x-if="unreadCount > 0">
                            <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 rounded-full text-[9px] text-white font-bold flex items-center justify-center" x-text="unreadCount"></span>
                        </template>
                    </button>
                    <template x-if="notifOpen">
                        <div @click.outside="notifOpen = false" class="absolute right-0 top-full mt-2 w-80 bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden z-50">
                            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                                <span class="text-sm font-bold text-gray-900">Notifications</span>
                                <a href="<?php echo e(route('notifications.index')); ?>" class="text-xs text-primary-600 hover:text-primary-700 font-medium">Voir tout</a>
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-gray-50">
                                <template x-if="notifs.length === 0">
                                    <div class="px-4 py-8 text-center text-sm text-gray-400">Aucune notification</div>
                                </template>
                                <template x-for="n in notifs" :key="n.id">
                                    <div class="px-4 py-3 hover:bg-gray-50/50 transition-colors" :class="!n.is_read ? 'bg-primary-50/30' : ''">
                                        <div class="flex items-start gap-3">
                                            <div class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0"
                                                 :class="n.type === 'urgent' ? 'bg-red-500' : n.type === 'warning' ? 'bg-amber-500' : n.type === 'success' ? 'bg-emerald-500' : 'bg-blue-500'"></div>
                                            <div class="min-w-0">
                                                <div class="text-sm font-semibold text-gray-900" x-text="n.title"></div>
                                                <div class="text-xs text-gray-500 mt-0.5 line-clamp-2" x-text="n.message"></div>
                                                <div class="text-[10px] text-gray-400 mt-1" x-text="new Date(n.created_at).toLocaleDateString('fr-FR', {day:'numeric', month:'short', hour:'2-digit', minute:'2-digit'})"></div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                
                <div class="flex items-center gap-2.5 pl-3 border-l border-gray-100">
                    <div class="w-8 h-8 rounded-full bg-primary-600 flex items-center justify-center text-xs font-bold text-white">
                        <?php echo e(substr(Auth::user()->name, 0, 2)); ?>

                    </div>
                    <div class="hidden sm:block">
                        <div class="text-sm font-semibold text-gray-900 leading-none"><?php echo e(Auth::user()->name); ?></div>
                        <div class="text-[11px] text-gray-500 mt-0.5"><?php echo e(ucfirst(Auth::user()->role)); ?></div>
                    </div>
                </div>
            </div>
        </header>

        
        <?php if(!$subActive || !$subActive->isActive()): ?>
        <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-4 py-2.5 text-center text-sm text-white font-medium">
            Votre abonnement TechDepot a expiré.
            <a href="<?php echo e(route('subscription.index')); ?>" class="ml-2 underline font-bold hover:text-white/80">Renouveler pour 2 000 FCFA</a>
        </div>
        <?php elseif($subActive && $subActive->isExpiringSoon()): ?>
        <div class="bg-amber-50 border-b border-amber-100 px-4 py-2.5 text-center text-sm text-amber-800">
            Votre abonnement expire dans <strong><?php echo e($subActive->daysRemaining()); ?> jours</strong>.
            <a href="<?php echo e(route('subscription.index')); ?>" class="ml-1 font-bold text-amber-700 underline hover:text-amber-900">Renouveler</a>
        </div>
        <?php endif; ?>

        
        <main class="flex-1 p-4 sm:p-6">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\HP\Desktop\techdepot\resources\views/layouts/app.blade.php ENDPATH**/ ?>