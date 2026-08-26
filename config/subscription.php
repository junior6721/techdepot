<?php

return [

    /*
    |--------------------------------------------------------------------------
    | TechDepot Subscription Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration de l'abonnement TechDepot Pro. Toutes les valeurs peuvent
    | être personnalisées via le fichier .env.
    |
    */

    'plan_name' => env('TECHDEPOT_PLAN_NAME', 'TechDepot Pro'),
    'price' => env('TECHDEPOT_PLAN_PRICE', 2000), // en FCFA
    'currency' => env('TECHDEPOT_PLAN_CURRENCY', 'XOF'),
    'duration_days' => env('TECHDEPOT_PLAN_DURATION_DAYS', 365),
    'trial_days' => env('TECHDEPOT_PLAN_TRIAL_DAYS', 0),
    'grace_period_days' => env('TECHDEPOT_PLAN_GRACE_PERIOD_DAYS', 7),

    // Statut par défaut pour les nouveaux abonnements
    'default_status' => 'pending',

    // Jours avant expiration où on avertit l'utilisateur
    'expiring_soon_days' => env('SUBSCRIPTION_EXPIRING_SOON_DAYS', 30),

    // Statuts possibles
    'statuses' => [
        'pending' => 'En attente',
        'active' => 'Actif',
        'expiring' => 'Expire bientôt',
        'expired' => 'Expiré',
        'cancelled' => 'Annulé',
        'failed' => 'Échoué',
    ],

];