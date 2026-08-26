<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TechDepot — Gestion, traçabilité et preuve documentaire du parcours d'un appareil en maintenance.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechDepot — Traçabilité des réparations, simplifiée</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white font-sans text-gray-800 antialiased">

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- NAVBAR --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <header x-data="{ open: false }" class="sticky top-0 z-50 bg-white/90 backdrop-blur-lg border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="#accueil" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 bg-primary-600 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    </span>
                    <span class="text-lg font-bold text-gray-900 tracking-tight">TechDepot</span>
                </a>
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#fonctionnalites" class="text-sm font-medium text-gray-600 hover:text-primary-700 transition-colors">Fonctionnalités</a>
                    <a href="#comment-ca-marche" class="text-sm font-medium text-gray-600 hover:text-primary-700 transition-colors">Comment ça marche</a>
                    <a href="#tarifs" class="text-sm font-medium text-gray-600 hover:text-primary-700 transition-colors">Tarifs</a>
                    <a href="#faq" class="text-sm font-medium text-gray-600 hover:text-primary-700 transition-colors">FAQ</a>
                </nav>
                <div class="hidden md:flex items-center gap-3">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 hover:text-primary-700 transition-colors">Se connecter</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex items-center px-5 py-2.5 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-sm transition-all">Commencer</a>
                    @endif
                </div>
                <button @click="open = !open" class="md:hidden p-2 text-gray-600 hover:text-gray-900">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
        <div x-show="open" x-cloak x-transition.opacity class="md:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-4 space-y-1">
                <a href="#fonctionnalites" @click="open = false" class="block px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-lg">Fonctionnalités</a>
                <a href="#comment-ca-marche" @click="open = false" class="block px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-lg">Comment ça marche</a>
                <a href="#tarifs" @click="open = false" class="block px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-lg">Tarifs</a>
                <a href="#faq" @click="open = false" class="block px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-lg">FAQ</a>
                <div class="pt-3 border-t border-gray-100 flex flex-col gap-2">
                    @if (Route::has('login'))<a href="{{ route('login') }}" class="block px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-lg">Se connecter</a>@endif
                    @if (Route::has('register'))<a href="{{ route('register') }}" class="block px-3 py-2.5 text-sm font-semibold text-center text-white bg-primary-600 rounded-xl">Commencer</a>@endif
                </div>
            </div>
        </div>
    </header>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- HERO --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section id="accueil" class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-primary-50">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-primary-100/40 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-primary-50/60 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-50 border border-primary-100 text-primary-700 text-xs font-semibold tracking-wide uppercase">La traçabilité des réparations, simplifiée</span>
                    <h1 class="mt-6 text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-[1.1]">
                        Chaque appareil mérite<br> une preuve de son état.
                    </h1>
                    <p class="mt-6 text-lg text-gray-600 max-w-xl leading-relaxed">
                        Documentez l'état d'un appareil dès sa réception, suivez chaque étape de la réparation et conservez un historique complet. Fini les disputes.
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row gap-3">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3.5 text-base font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-lg shadow-primary-600/25 transition-all">
                                Commencer maintenant
                                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        @endif
                        <a href="/suivi" class="inline-flex items-center justify-center px-6 py-3.5 text-base font-semibold text-gray-700 bg-white border border-gray-200 hover:border-gray-300 hover:bg-gray-50 rounded-xl transition-all">
                            Suivre un appareil
                        </a>
                    </div>
                    <div class="mt-8 flex items-center gap-6 text-sm text-gray-500">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Gratuit pour démarrer
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Sans engagement
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            2 000 FCFA/an
                        </div>
                    </div>
                </div>

                {{-- ═══ APERÇU FICHE DE DÉPÔT ═══ --}}
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-r from-primary-100/50 to-primary-50/30 rounded-3xl blur-2xl"></div>
                    <div class="relative bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-4 flex items-center justify-between">
                            <div>
                                <div class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Fiche de dépôt</div>
                                <div class="text-lg font-bold text-white">DEP-2026-000184</div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-semibold">
                                <span class="w-1.5 h-1.5 bg-amber-400 rounded-full animate-pulse"></span>
                                En réparation
                            </span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">HP EliteBook 840 G9</div>
                                    <div class="text-xs text-gray-500">Client : Koné Amadou</div>
                                </div>
                            </div>
                            <div class="border-t border-gray-100 pt-4">
                                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">État à la réception</div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="flex items-center gap-2 text-sm">
                                        <span class="w-5 h-5 rounded-full bg-emerald-50 flex items-center justify-center"><svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                                        <span class="text-gray-700">Écran intact</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm">
                                        <span class="w-5 h-5 rounded-full bg-amber-50 flex items-center justify-center"><svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                                        <span class="text-gray-700">Coque rayée</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm">
                                        <span class="w-5 h-5 rounded-full bg-emerald-50 flex items-center justify-center"><svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                                        <span class="text-gray-700">Clavier OK</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm">
                                        <span class="w-5 h-5 rounded-full bg-emerald-50 flex items-center justify-center"><svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                                        <span class="text-gray-700">Batterie 82%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="border-t border-gray-100 pt-4 mt-4 flex items-center justify-between">
                                <div class="text-xs text-gray-500">Reçu le 25/08/2026</div>
                                <div class="flex gap-1">
                                    <div class="w-2 h-2 rounded-full bg-primary-600"></div>
                                    <div class="w-2 h-2 rounded-full bg-primary-600"></div>
                                    <div class="w-2 h-2 rounded-full bg-primary-300"></div>
                                    <div class="w-2 h-2 rounded-full bg-gray-200"></div>
                                    <div class="w-2 h-2 rounded-full bg-gray-200"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- PHOTOS — "Une image vaut mieux qu'une discussion." --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section id="photos" class="bg-gray-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="max-w-2xl">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">Une image vaut mieux qu'une discussion.</h2>
                <p class="mt-4 text-lg text-gray-600">Documentez visuellement l'état de l'appareil dès la réception. 5 angles, zéro ambiguïté.</p>
            </div>
            <div class="mt-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <div class="relative group">
                    <div class="aspect-[4/5] rounded-2xl overflow-hidden shadow-sm bg-gradient-to-br from-gray-100 to-gray-200 group-hover:shadow-md transition-shadow">
                        <svg viewBox="0 0 200 250" class="w-full h-full"><rect width="200" height="250" fill="#f8fafc"/><rect x="50" y="15" width="100" height="220" rx="14" fill="#e2e8f0" stroke="#cbd5e1" stroke-width="1"/><rect x="54" y="22" width="92" height="206" rx="4" fill="#111"/><g opacity="0.8"><path d="M80 40 L95 42 L92 85 L105 82 L88 130 L100 125 L75 200 L88 195 L108 80 Z" fill="none" stroke="#f8fafc" stroke-width="1.5"/></g></svg>
                    </div>
                    <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 text-xs font-semibold text-gray-800 shadow-sm">Écran</span>
                </div>
                <div class="relative group">
                    <div class="aspect-[4/5] rounded-2xl overflow-hidden shadow-sm bg-gradient-to-br from-gray-100 to-gray-200 group-hover:shadow-md transition-shadow">
                        <svg viewBox="0 0 200 250" class="w-full h-full"><rect width="200" height="250" fill="#f8fafc"/><rect x="50" y="15" width="100" height="220" rx="14" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/><circle cx="82" cy="48" r="12" fill="#0f172a"/><circle cx="104" cy="40" r="3" fill="#fbbf24"/><text x="100" y="195" text-anchor="middle" fill="#94a3b8" font-size="5" letter-spacing="2">APPLE</text></svg>
                    </div>
                    <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 text-xs font-semibold text-gray-800 shadow-sm">Arrière</span>
                </div>
                <div class="relative group">
                    <div class="aspect-[4/5] rounded-2xl overflow-hidden shadow-sm bg-gradient-to-br from-gray-100 to-gray-200 group-hover:shadow-md transition-shadow">
                        <svg viewBox="0 0 200 250" class="w-full h-full"><rect width="200" height="250" fill="#f8fafc"/><rect x="93" y="15" width="14" height="220" rx="3" fill="#e2e8f0" stroke="#cbd5e1" stroke-width="1"/><rect x="94" y="70" width="12" height="18" rx="2" fill="#475569"/></svg>
                    </div>
                    <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 text-xs font-semibold text-gray-800 shadow-sm">Côté</span>
                </div>
                <div class="relative group">
                    <div class="aspect-[4/5] rounded-2xl overflow-hidden shadow-sm bg-gradient-to-br from-gray-100 to-gray-200 group-hover:shadow-md transition-shadow">
                        <svg viewBox="0 0 200 250" class="w-full h-full"><rect width="200" height="250" fill="#f8fafc"/><rect x="50" y="15" width="100" height="220" rx="14" fill="#1e293b"/><rect x="54" y="22" width="92" height="206" rx="4" fill="#0f172a"/><g opacity="0.9"><path d="M60 30 L85 60 L70 65 L100 110 L80 115 L110 180 L90 185 L120 230" fill="none" stroke="#111" stroke-width="3"/></g></svg>
                    </div>
                    <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 text-xs font-semibold text-gray-800 shadow-sm">Dommage</span>
                </div>
                <div class="relative group">
                    <div class="aspect-[4/5] rounded-2xl overflow-hidden shadow-sm bg-gradient-to-br from-gray-100 to-gray-200 group-hover:shadow-md transition-shadow">
                        <svg viewBox="0 0 200 250" class="w-full h-full"><rect width="200" height="250" fill="#f8fafc"/><rect x="25" y="35" width="150" height="180" rx="6" fill="white" stroke="#e2e8f0" stroke-width="1"/><text x="100" y="58" text-anchor="middle" fill="#0f172a" font-size="8" font-weight="bold">SAMSUNG</text><text x="40" y="80" fill="#475569" font-size="5" font-family="monospace">MODEL</text><text x="155" y="80" text-anchor="end" fill="#0f172a" font-size="5.5" font-family="monospace" font-weight="bold">SM-A546B</text><text x="40" y="98" fill="#475569" font-size="5" font-family="monospace">IMEI</text><text x="155" y="98" text-anchor="end" fill="#0f172a" font-size="5.5" font-family="monospace" font-weight="bold">356938035643809</text><g transform="translate(45,152) scale(0.7,0.8)"><rect x="0" width="2" height="40" fill="#0f172a"/><rect x="7" width="3" height="40" fill="#0f172a"/><rect x="15" width="2" height="40" fill="#0f172a"/><rect x="27" width="1" height="40" fill="#0f172a"/></g></svg>
                    </div>
                    <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 text-xs font-semibold text-gray-800 shadow-sm">N° de série</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- FONCTIONNALITÉS --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section id="fonctionnalites" class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">Tout ce dont votre atelier a besoin.</h2>
                <p class="mt-4 text-lg text-gray-600">Un seul outil pour gérer clients, appareils, réparations et facturation.</p>
            </div>
            <div class="mt-14 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-lg hover:shadow-primary-50 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Gestion clients</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">Base de données complète avec historique de tous les dépôts et réparations par client.</p>
                </div>
                <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-lg hover:shadow-primary-50 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Appareils</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">Marque, modèle, IMEI, numéro de série. Chaque appareil est identifié et traçable.</p>
                </div>
                <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-lg hover:shadow-primary-50 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center group-hover:bg-amber-100 transition-colors">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Réparations</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">Suivi complet de diagnostic à la restitution. Notes, coûts estimés et étapes validations.</p>
                </div>
                <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-lg hover:shadow-primary-50 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Bons de dépôt</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">Générez des fiches de dépôt numérotées avec état détaillé, photos et QR code de suivi.</p>
                </div>
                <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-lg hover:shadow-primary-50 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-rose-50 flex items-center justify-center group-hover:bg-rose-100 transition-colors">
                        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Facturation</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">Devis, paiements et reçus. Suivez l'état de paiement de chaque dépôt en temps réel.</p>
                </div>
                <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-lg hover:shadow-primary-50 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center group-hover:bg-cyan-100 transition-colors">
                        <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Statistiques</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">Tableau de bord avec vue d'ensemble de l'activité, revenus et appareils en cours.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- COMMENT ÇA MARCHE ? --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section id="comment-ca-marche" class="bg-gray-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">Comment ça marche ?</h2>
                <p class="mt-4 text-lg text-gray-600">Du dépôt à la restitution, tout est documenté.</p>
            </div>
            <div class="mt-14 relative">
                <div class="hidden lg:block absolute top-12 left-[12%] right-[12%] h-0.5 bg-gradient-to-r from-primary-200 via-primary-400 to-primary-200"></div>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="relative text-center">
                        <div class="relative z-10 w-24 h-24 mx-auto rounded-2xl bg-white shadow-lg border border-gray-100 flex items-center justify-center">
                            <svg class="w-10 h-10 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div class="mt-4 text-xs font-bold text-primary-600 uppercase tracking-wider">Étape 1</div>
                        <h3 class="mt-2 text-lg font-bold text-gray-900">Dépôt</h3>
                        <p class="mt-2 text-sm text-gray-600">Enregistrez l'appareil, photographiez son état et créez la fiche de dépôt.</p>
                    </div>
                    <div class="relative text-center">
                        <div class="relative z-10 w-24 h-24 mx-auto rounded-2xl bg-white shadow-lg border border-gray-100 flex items-center justify-center">
                            <svg class="w-10 h-10 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <div class="mt-4 text-xs font-bold text-primary-600 uppercase tracking-wider">Étape 2</div>
                        <h3 class="mt-2 text-lg font-bold text-gray-900">Diagnostic</h3>
                        <p class="mt-2 text-sm text-gray-600">Identifiez le problème, notez les observations et établissez un devis.</p>
                    </div>
                    <div class="relative text-center">
                        <div class="relative z-10 w-24 h-24 mx-auto rounded-2xl bg-white shadow-lg border border-gray-100 flex items-center justify-center">
                            <svg class="w-10 h-10 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="mt-4 text-xs font-bold text-primary-600 uppercase tracking-wider">Étape 3</div>
                        <h3 class="mt-2 text-lg font-bold text-gray-900">Réparation</h3>
                        <p class="mt-2 text-sm text-gray-600">Intervenez sur l'appareil et mettez à jour l'état d'avancement en temps réel.</p>
                    </div>
                    <div class="relative text-center">
                        <div class="relative z-10 w-24 h-24 mx-auto rounded-2xl bg-white shadow-lg border border-gray-100 flex items-center justify-center">
                            <svg class="w-10 h-10 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="mt-4 text-xs font-bold text-primary-600 uppercase tracking-wider">Étape 4</div>
                        <h3 class="mt-2 text-lg font-bold text-gray-900">Restitution</h3>
                        <p class="mt-2 text-sm text-gray-600">Remettez l'appareil avec un reçu complet et conservez l'historique.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- PRIX --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section id="tarifs" class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="max-w-lg mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">Un seul plan. Simple et transparent.</h2>
                <p class="mt-4 text-lg text-gray-600">Pas de frais cachés. Pas de surprises.</p>
            </div>
            <div class="mt-12 max-w-md mx-auto">
                <div class="relative rounded-2xl border-2 border-primary-600 bg-white shadow-xl shadow-primary-600/10 overflow-hidden">
                    <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-5 text-center">
                        <div class="text-sm font-semibold text-primary-100 uppercase tracking-wider">TechDepot Pro</div>
                    </div>
                    <div class="px-8 py-8 text-center">
                        <div class="flex items-baseline justify-center gap-1">
                            <span class="text-5xl font-extrabold text-gray-900">2 000</span>
                            <span class="text-lg font-semibold text-gray-500">FCFA</span>
                        </div>
                        <div class="mt-1 text-sm text-gray-500">par an (~5.5 FCFA/jour)</div>
                        <div class="mt-8 space-y-3 text-left">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm text-gray-700">Clients & appareils illimités</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm text-gray-700">Dépôts & diagnostics</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm text-gray-700">Devis & facturation</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm text-gray-700">Photos & QR code de suivi</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm text-gray-700">Statistiques & rapports</span>
                            </div>
                        </div>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="mt-8 block w-full py-3.5 px-6 text-center text-base font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-lg shadow-primary-600/25 transition-all">
                                Commencer maintenant
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- SÉCURITÉ / CONFIANCE --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section class="bg-gray-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div class="grid md:grid-cols-3 gap-8 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center">
                        <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Données sécurisées</h3>
                    <p class="mt-2 text-sm text-gray-600">Vos données sont hébergées de manière sécurisée et chiffrées.</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Preuve documentaire</h3>
                    <p class="mt-2 text-sm text-gray-600">Chaque étape est horodatée et conservée comme preuve.</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center">
                        <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Historique complet</h3>
                    <p class="mt-2 text-sm text-gray-600">Retrouvez n'importe quel dépôt en quelques secondes.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- FAQ --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section id="faq" class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="max-w-2xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">Questions fréquentes</h2>
                <p class="mt-4 text-lg text-gray-600">Tout ce que vous devez savoir.</p>
            </div>
            <div class="mt-14 max-w-3xl mx-auto space-y-4" x-data="{ openFaq: null }">
                <div class="rounded-xl border border-gray-100 overflow-hidden">
                    <button @click="openFaq = openFaq === 1 ? null : 1" class="w-full flex items-center justify-between px-6 py-5 text-left hover:bg-gray-50 transition-colors">
                        <span class="font-semibold text-gray-900">Comment fonctionne l'abonnement TechDepot ?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 ml-4 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 1" x-cloak x-collapse style="display:none">
                        <div class="px-6 pb-5 text-sm text-gray-600 leading-relaxed">TechDepot Pro est un abonnement annuel à <strong>2 000 FCFA</strong> qui vous donne accès à toutes les fonctionnalités : gestion de clients, appareils, dépôts, diagnostics, devis, réparations, facturation et statistiques.</div>
                    </div>
                </div>
                <div class="rounded-xl border border-gray-100 overflow-hidden">
                    <button @click="openFaq = openFaq === 2 ? null : 2" class="w-full flex items-center justify-between px-6 py-5 text-left hover:bg-gray-50 transition-colors">
                        <span class="font-semibold text-gray-900">Combien coûte l'abonnement ?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 ml-4 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 2" x-cloak x-collapse style="display:none">
                        <div class="px-6 pb-5 text-sm text-gray-600 leading-relaxed"><strong>2 000 FCFA/an</strong>, soit environ 5.5 FCFA par jour. Paiement via FedaPay (Mobile Money, carte bancaire). Aucun frais caché.</div>
                    </div>
                </div>
                <div class="rounded-xl border border-gray-100 overflow-hidden">
                    <button @click="openFaq = openFaq === 3 ? null : 3" class="w-full flex items-center justify-between px-6 py-5 text-left hover:bg-gray-50 transition-colors">
                        <span class="font-semibold text-gray-900">Que se passe-t-il si mon abonnement expire ?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 ml-4 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 3" x-cloak x-collapse style="display:none">
                        <div class="px-6 pb-5 text-sm text-gray-600 leading-relaxed">Vos données sont conservées. Votre accès est limité jusqu'au renouvellement. L'administrateur n'est pas concerné par cette restriction.</div>
                    </div>
                </div>
                <div class="rounded-xl border border-gray-100 overflow-hidden">
                    <button @click="openFaq = openFaq === 4 ? null : 4" class="w-full flex items-center justify-between px-6 py-5 text-left hover:bg-gray-50 transition-colors">
                        <span class="font-semibold text-gray-900">Comment puis-je payer ?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 ml-4 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 4" x-cloak x-collapse style="display:none">
                        <div class="px-6 pb-5 text-sm text-gray-600 leading-relaxed">Paiement via <strong>FedaPay</strong> : rendez-vous dans Abonnement > S'abonner. Mobile Money ou carte bancaire acceptées.</div>
                    </div>
                </div>
                <div class="rounded-xl border border-gray-100 overflow-hidden">
                    <button @click="openFaq = openFaq === 5 ? null : 5" class="w-full flex items-center justify-between px-6 py-5 text-left hover:bg-gray-50 transition-colors">
                        <span class="font-semibold text-gray-900">Puis-je suivre l'avancement d'une réparation ?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 ml-4 transition-transform" :class="openFaq === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 5" x-cloak x-collapse style="display:none">
                        <div class="px-6 pb-5 text-sm text-gray-600 leading-relaxed">Oui ! Avec le numéro de dépôt ou le QR code, le client peut suivre l'état en temps réel via la page de suivi publique.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- CTA FINAL --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <section class="bg-gradient-to-r from-primary-600 to-primary-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white">Prêt à mieux gérer votre atelier ?</h2>
            <p class="mt-4 text-primary-100 text-lg max-w-2xl mx-auto">Rejoignez les ateliers qui documentent chaque réparation avec précision. Commencez en quelques minutes.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold text-primary-700 bg-white hover:bg-gray-50 rounded-xl shadow-lg transition-all">
                        Créer mon compte gratuitement
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- FOOTER --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <footer class="bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    </span>
                    <span class="text-base font-bold text-white tracking-tight">TechDepot</span>
                </div>
                <nav class="flex items-center gap-6">
                    <a href="#fonctionnalites" class="text-sm text-slate-400 hover:text-white transition-colors">Fonctionnalités</a>
                    <a href="#tarifs" class="text-sm text-slate-400 hover:text-white transition-colors">Tarifs</a>
                    <a href="#faq" class="text-sm text-slate-400 hover:text-white transition-colors">FAQ</a>
                </nav>
                <div class="text-sm text-slate-500">&copy; {{ date('Y') }} TechDepot. Tous droits réservés.</div>
            </div>
        </div>
    </footer>

</body>
</html>
