<?php

use Illuminate\Support\Facades\Route;

// ════════════════════════════════════════════
// ROUTES PUBLIQUES
// ════════════════════════════════════════════
Route::get('/', fn () => view('landing'))->name('landing');
Route::get('/suivi', fn () => view('suivi'))->name('suivi');

// ════════════════════════════════════════════
// AUTH
// ════════════════════════════════════════════
Route::get('login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

// ════════════════════════════════════════════
// ROUTES AUTH + SANS ABONNEMENT REQUIS
// (profil, abonnement, webhook)
// ════════════════════════════════════════════
Route::middleware(['auth'])->group(function () {

    // Profil
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/password', [\App\Http\Controllers\ProfileController::class, 'password'])->name('password.update');
    Route::delete('/profil', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    // Abonnement (accessible sans abonnement actif)
    Route::get('/abonnement', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('subscription.index');
    Route::get('/abonnement/activation-requise', [\App\Http\Controllers\SubscriptionController::class, 'required'])->name('subscription.required');
    Route::get('/abonnement/acheter', [\App\Http\Controllers\SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::post('/abonnement/payer', [\App\Http\Controllers\SubscriptionController::class, 'pay'])->name('subscription.pay');
    Route::get('/abonnement/rappel', [\App\Http\Controllers\SubscriptionController::class, 'callback'])->name('subscription.callback');
    Route::get('/abonnement/succes', [\App\Http\Controllers\SubscriptionController::class, 'success'])->name('subscription.success');
    Route::get('/abonnement/resultat', [\App\Http\Controllers\SubscriptionController::class, 'result'])->name('subscription.result');
    Route::get('/abonnement/historique', [\App\Http\Controllers\SubscriptionController::class, 'history'])->name('subscription.history');

    // Webhook FedaPay
    Route::post('/webhook/fedapay', [\App\Http\Controllers\FedaPayWebhookController::class, 'handleWebhook'])->name('fedapay.webhook');
});

// ════════════════════════════════════════════
// ROUTES MÉTIER (ABONNEMENT REQUIS)
// Auth + Subscription middleware
// Admin bypass via EnsureActiveSubscription (isAdmin() -> skip)
// ════════════════════════════════════════════
Route::middleware(['auth', 'subscription'])->group(function () {

    // Dashboard
    Route::get('/tableau-de-bord', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Dépôts
    Route::get('/depots', [\App\Http\Controllers\DepositController::class, 'index'])->name('deposits.index');
    Route::get('/depots/creer', [\App\Http\Controllers\DepositController::class, 'create'])->name('deposits.create');
    Route::post('/depots', [\App\Http\Controllers\DepositController::class, 'store'])->name('deposits.store');
    Route::get('/depots/{deposit}', [\App\Http\Controllers\DepositController::class, 'show'])->name('deposits.show');
    Route::get('/depots/{deposit}/modifier', [\App\Http\Controllers\DepositController::class, 'edit'])->name('deposits.edit');
    Route::put('/depots/{deposit}', [\App\Http\Controllers\DepositController::class, 'update'])->name('deposits.update');
    Route::delete('/depots/{deposit}', [\App\Http\Controllers\DepositController::class, 'destroy'])->name('deposits.destroy');
    Route::post('/depots/{deposit}/statut', [\App\Http\Controllers\DepositController::class, 'updateStatus'])->name('deposits.status');

    // Clients
    Route::get('/clients', [\App\Http\Controllers\ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/creer', [\App\Http\Controllers\ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [\App\Http\Controllers\ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}', [\App\Http\Controllers\ClientController::class, 'show'])->name('clients.show');
    Route::get('/clients/{client}/modifier', [\App\Http\Controllers\ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}', [\App\Http\Controllers\ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [\App\Http\Controllers\ClientController::class, 'destroy'])->name('clients.destroy');

    // Appareils
    Route::get('/appareils', [\App\Http\Controllers\DeviceController::class, 'index'])->name('devices.index');
    Route::post('/appareils', [\App\Http\Controllers\DeviceController::class, 'store'])->name('devices.store');
    Route::get('/appareils/{device}', [\App\Http\Controllers\DeviceController::class, 'show'])->name('devices.show');
    Route::put('/appareils/{device}', [\App\Http\Controllers\DeviceController::class, 'update'])->name('devices.update');
    Route::delete('/appareils/{device}', [\App\Http\Controllers\DeviceController::class, 'destroy'])->name('devices.destroy');

    // Réparations
    Route::get('/reparations', [\App\Http\Controllers\RepairController::class, 'index'])->name('repairs.index');
    Route::get('/reparations/creer', [\App\Http\Controllers\RepairController::class, 'create'])->name('repairs.create');
    Route::post('/reparations', [\App\Http\Controllers\RepairController::class, 'store'])->name('repairs.store');
    Route::get('/reparations/{repair}', [\App\Http\Controllers\RepairController::class, 'show'])->name('repairs.show');
    Route::get('/reparations/{repair}/modifier', [\App\Http\Controllers\RepairController::class, 'edit'])->name('repairs.edit');
    Route::put('/reparations/{repair}', [\App\Http\Controllers\RepairController::class, 'update'])->name('repairs.update');
    Route::delete('/reparations/{repair}', [\App\Http\Controllers\RepairController::class, 'destroy'])->name('repairs.destroy');
    Route::post('/reparations/{repair}/statut', [\App\Http\Controllers\RepairController::class, 'updateStatus'])->name('repairs.status');

    // Bons de sortie
    Route::get('/bons-de-sortie', [\App\Http\Controllers\ExitSlipController::class, 'index'])->name('exit-slips.index');
    Route::get('/bons-de-sortie/creer', [\App\Http\Controllers\ExitSlipController::class, 'create'])->name('exit-slips.create');
    Route::post('/bons-de-sortie', [\App\Http\Controllers\ExitSlipController::class, 'store'])->name('exit-slips.store');
    Route::get('/bons-de-sortie/{restitution}', [\App\Http\Controllers\ExitSlipController::class, 'show'])->name('exit-slips.show');
    Route::delete('/bons-de-sortie/{restitution}', [\App\Http\Controllers\ExitSlipController::class, 'destroy'])->name('exit-slips.destroy');

    // Factures
    Route::get('/factures', [\App\Http\Controllers\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/factures/creer', [\App\Http\Controllers\InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/factures', [\App\Http\Controllers\InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/factures/{invoice}', [\App\Http\Controllers\InvoiceController::class, 'show'])->name('invoices.show');
    Route::delete('/factures/{invoice}', [\App\Http\Controllers\InvoiceController::class, 'destroy'])->name('invoices.destroy');

    // Paiements
    Route::get('/paiements', [\App\Http\Controllers\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/paiements/creer', [\App\Http\Controllers\PaymentController::class, 'create'])->name('payments.create');
    Route::post('/paiements', [\App\Http\Controllers\PaymentController::class, 'store'])->name('payments.store');
    Route::get('/paiements/{payment}', [\App\Http\Controllers\PaymentController::class, 'show'])->name('payments.show');

    // Statistiques
    Route::get('/statistiques', [\App\Http\Controllers\StatsController::class, 'index'])->name('stats.index');

    // Rapports
    Route::get('/rapports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/rapports/generer', [\App\Http\Controllers\ReportController::class, 'generate'])->name('reports.generate');

    // Paramètres
    Route::get('/parametres', [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
    Route::patch('/parametres', [\App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');

    // Recherche
    Route::get('/recherche', [\App\Http\Controllers\SearchController::class, 'search'])->name('search');

    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/lu', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::patch('/notifications/tout-lu', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::get('/notifications/unread-count', function () {
        $count = \App\Models\PlatformNotification::forUser(auth()->id())->unread()->count();
        return response()->json(['count' => $count]);
    })->name('notifications.unread-count');
    Route::get('/notifications/recent', function () {
        $notifications = \App\Models\PlatformNotification::forUser(auth()->id())->latest()->take(10)->get();
        return response()->json($notifications);
    })->name('notifications.recent');

    // PDF
    Route::get('/pdf/depot/{deposit}', [\App\Http\Controllers\PdfController::class, 'depositReceipt'])->name('pdf.deposit-receipt');
    Route::get('/pdf/sortie/{restitution}', [\App\Http\Controllers\PdfController::class, 'restitutionReceipt'])->name('pdf.restitution-receipt');
    Route::get('/pdf/sortie/{restitution}/telecharger', [\App\Http\Controllers\PdfController::class, 'restitutionDownload'])->name('pdf.restitution.download');

    // Livraison & Signature
    Route::get('/livraison/{deposit}', [\App\Http\Controllers\TechnicianController::class, 'livraison'])->name('tech.livraison');
    Route::post('/livraison/{deposit}/signature', [\App\Http\Controllers\TechnicianController::class, 'saveSignature'])->name('tech.restitution.save');

    // Photos appareil
    Route::get('/appareils/{deposit}/photos', [\App\Http\Controllers\TechnicianController::class, 'photos'])->name('tech.photos');
    Route::post('/reparations/{repair}/photos/upload', [\App\Http\Controllers\TechnicianController::class, 'photosUpload'])->name('tech.photos.upload');
});

// ════════════════════════════════════════════
// SUPER ADMIN (PAS d'abonnement requis)
// ════════════════════════════════════════════
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/tableau-de-bord', [\App\Http\Controllers\AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/abonnements', [\App\Http\Controllers\AdminSubscriptionController::class, 'index'])->name('admin.subscriptions');
    Route::get('/abonnements/{subscription}', [\App\Http\Controllers\AdminSubscriptionController::class, 'show'])->name('admin.subscription.show');
    Route::get('/abonnements/{subscription}/paiements', [\App\Http\Controllers\AdminSubscriptionController::class, 'payments'])->name('admin.subscription.payments');
    Route::get('/ateliers', [\App\Http\Controllers\AdminWorkshopController::class, 'index'])->name('admin.workshops.index');
    Route::get('/ateliers/{workshop}', [\App\Http\Controllers\AdminWorkshopController::class, 'show'])->name('admin.workshops.show');
    Route::post('/ateliers/{workshop}/suspendre', [\App\Http\Controllers\AdminWorkshopController::class, 'suspend'])->name('admin.workshops.suspend');
    Route::post('/ateliers/{workshop}/reactiver', [\App\Http\Controllers\AdminWorkshopController::class, 'reactivate'])->name('admin.workshops.reactivate');
    Route::get('/ateliers/{workshop}/impersonate', [\App\Http\Controllers\AdminWorkshopController::class, 'impersonate'])->name('admin.workshops.impersonate');
    Route::get('/impersonate/exit', [\App\Http\Controllers\AdminWorkshopController::class, 'impersonateExit'])->name('admin.impersonate.exit');
    Route::get('/offres', [\App\Http\Controllers\AdminSubscriptionController::class, 'offers'])->name('admin.subscriptions.offers');
    Route::get('/offres/creer', [\App\Http\Controllers\AdminSubscriptionController::class, 'offerCreate'])->name('admin.subscriptions.offer.create');
    Route::post('/offres', [\App\Http\Controllers\AdminSubscriptionController::class, 'offerStore'])->name('admin.subscriptions.offer.store');
    Route::get('/offres/{planName}/modifier', [\App\Http\Controllers\AdminSubscriptionController::class, 'offerEdit'])->name('admin.subscriptions.offer.edit');
    Route::put('/offres/{planName}', [\App\Http\Controllers\AdminSubscriptionController::class, 'offerUpdate'])->name('admin.subscriptions.offer.update');
    Route::get('/paiements', [\App\Http\Controllers\AdminPaymentController::class, 'index'])->name('admin.payments.index');
    Route::get('/utilisateurs', [\App\Http\Controllers\AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/utilisateurs/{user}', [\App\Http\Controllers\AdminUserController::class, 'show'])->name('admin.users.show');
    Route::post('/utilisateurs/{user}/toggle-status', [\App\Http\Controllers\AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle-status');
    Route::post('/utilisateurs/{user}/role', [\App\Http\Controllers\AdminUserController::class, 'updateRole'])->name('admin.users.update-role');
    Route::get('/journal', [\App\Http\Controllers\AdminAuditController::class, 'index'])->name('admin.audit.index');
    Route::get('/parametres', [\App\Http\Controllers\AdminSettingsController::class, 'index'])->name('admin.settings.index');
    Route::patch('/parametres', [\App\Http\Controllers\AdminSettingsController::class, 'update'])->name('admin.settings.update');
    Route::get('/recherche', [\App\Http\Controllers\AdminSearchController::class, 'index'])->name('admin.search.index');
    Route::get('/statistiques', [\App\Http\Controllers\AdminStatsController::class, 'index'])->name('admin.stats.index');
    Route::get('/notifications-admin', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('admin.notifications.index');
    Route::get('/notifications/creer', [\App\Http\Controllers\Admin\NotificationController::class, 'create'])->name('admin.notifications.create');
    Route::post('/notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'store'])->name('admin.notifications.store');
    Route::patch('/notifications/{notification}/lu', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('admin.notifications.read');
    Route::delete('/notifications/{notification}', [\App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('admin.notifications.destroy');
    Route::get('/fedapay', [\App\Http\Controllers\AdminFedaPayController::class, 'index'])->name('admin.fedapay.index');
});
