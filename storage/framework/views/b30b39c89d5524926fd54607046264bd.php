<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? config('app.name', 'TechDepot')); ?> — Super Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet"/>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="font-sans antialiased">
<div class="admin-layout flex min-h-screen" x-data="{ sidebarOpen: false }">

    
    <aside class="admin-sidebar fixed inset-y-0 left-0 z-40 w-72 flex flex-col transition-transform duration-300 lg:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

        
        <div class="h-18 flex items-center gap-3.5 px-6 flex-shrink-0 py-5">
            <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-amber-500/20">
                <svg class="w-5.5 h-5.5 text-amber-950" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
            </div>
            <div>
                <div class="text-sm font-extrabold tracking-tight leading-none text-white">TECHDEPOT</div>
                <div class="text-[10px] font-semibold text-amber-400/80 leading-tight mt-1 tracking-wide uppercase">Super Admin</div>
            </div>
        </div>

        <div class="admin-divider mx-4"></div>

        
        <nav class="flex-1 overflow-y-auto py-4 px-4 space-y-0.5 text-sm scrollbar-thin">

            
            <div class="px-3 pt-2 pb-2.5"><div class="admin-section-label">Tableau de bord</div></div>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1v-2zM14 13a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1h-4a1 1 0 01-1-1v-5z"/></svg>
                Tableau de bord
            </a>

            
            <div class="px-3 pt-6 pb-2.5"><div class="admin-section-label">Plateforme</div></div>
            <a href="<?php echo e(route('admin.workshops.index')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.workshops*') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Ateliers
            </a>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.users*') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Utilisateurs
            </a>
            <a href="<?php echo e(route('admin.search.index')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.search.index') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Recherche globale
            </a>

            
            <div class="px-3 pt-6 pb-2.5"><div class="admin-section-label">Abonnements</div></div>
            <a href="<?php echo e(route('admin.subscriptions')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.subscriptions*') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Abonnements
            </a>
            <a href="<?php echo e(route('admin.payments.index')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.payments*') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Paiements
            </a>
            <a href="<?php echo e(route('admin.fedapay.index')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.fedapay*') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                FedaPay
            </a>

            
            <div class="px-3 pt-6 pb-2.5"><div class="admin-section-label">Analytique</div></div>
            <a href="<?php echo e(route('admin.stats.index')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.stats*') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Statistiques
            </a>

            
            <div class="px-3 pt-6 pb-2.5"><div class="admin-section-label">Sécurité</div></div>
            <a href="<?php echo e(route('admin.audit.index')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.audit*') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                Journal d'audit
            </a>
            <a href="<?php echo e(route('admin.notifications.index')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.notifications*') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                Notifications
            </a>

            
            <div class="px-3 pt-6 pb-2.5"><div class="admin-section-label">Système</div></div>
            <a href="<?php echo e(route('admin.settings.index')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('admin.settings*') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Paramètres
            </a>

            
            <div class="px-3 pt-6 pb-2.5"><div class="admin-section-label">Compte</div></div>
            <a href="<?php echo e(route('profile.edit')); ?>" class="admin-sidebar-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Mon profil
            </a>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="admin-sidebar-link w-full text-left">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Déconnexion
                </button>
            </form>
        </nav>

        
        <div class="flex-shrink-0 px-4 py-4">
            <div class="admin-divider mb-4"></div>
            <div class="flex items-center gap-3 px-1">
                <div class="w-9 h-9 rounded-xl admin-avatar flex-shrink-0">
                    <?php echo e(substr(Auth::user()->name, 0, 2)); ?>

                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-semibold text-white truncate"><?php echo e(Auth::user()->name); ?></div>
                    <div class="text-[10px] text-amber-400/80 font-semibold truncate mt-0.5">SUPER ADMIN</div>
                </div>
                <div class="flex-shrink-0 w-2 h-2 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/40"></div>
            </div>
        </div>
    </aside>

    
    <div class="flex-1 lg:ml-72 flex flex-col min-h-screen">

        
        <header class="admin-topbar h-16 flex items-center px-4 sm:px-6 flex-shrink-0 sticky top-0 z-30">
            
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 -ml-2 text-gray-400 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            
            <div class="flex-1 max-w-xl mx-4 hidden sm:block">
                <form action="<?php echo e(route('admin.search.index')); ?>" method="GET">
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Rechercher un atelier, utilisateur..."
                               class="admin-input pl-11 pr-4 py-2.5" />
                    </div>
                </form>
            </div>

            
            <div class="flex items-center gap-2 sm:gap-3 ml-auto">
                
                <span class="admin-badge hidden sm:inline-flex">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    SUPER ADMIN
                </span>

                
                <button class="relative p-2.5 text-gray-400 hover:text-white hover:bg-white/5 rounded-xl transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 rounded-full text-[9px] text-white font-bold flex items-center justify-center hidden">0</span>
                </button>

                
                <div class="flex items-center gap-3 pl-3 border-l border-white/10">
                    <div class="w-9 h-9 rounded-xl admin-avatar flex-shrink-0">
                        <?php echo e(substr(Auth::user()->name, 0, 2)); ?>

                    </div>
                    <div class="hidden sm:block">
                        <div class="text-sm font-semibold text-white leading-none"><?php echo e(Auth::user()->name); ?></div>
                        <div class="text-[11px] text-amber-400/80 font-semibold mt-1">Super Admin</div>
                    </div>
                </div>
            </div>
        </header>

        
        <?php if(session('impersonating')): ?>
        <div class="bg-gradient-to-r from-amber-500 via-amber-600 to-orange-500 px-4 py-3 text-center text-sm text-white font-medium flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            MODE SUPPORT — Atelier : <strong><?php echo e(session('impersonating_name')); ?></strong>
            <a href="<?php echo e(route('admin.impersonate.exit')); ?>" class="ml-2 underline font-bold hover:text-white/80 underline-offset-2">Quitter</a>
        </div>
        <?php endif; ?>

        
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\HP\Desktop\techdepot\resources\views/layouts/admin.blade.php ENDPATH**/ ?>