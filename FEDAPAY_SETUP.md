# Guide de configuration FedaPay pour TechDepot

## Prerequis

- Un compte FedaPay (https://fedapay.com)
- Cle API publique et secrete
- URL publiquement accessible pour les webhooks

## Installation

```bash
composer require fedapay/fedapay-php
```

## Configuration .env

Ajoutez les variables suivantes a votre fichier `.env` :

```env
FEDAPAY_PUBLIC_KEY=YOUR_PUBLIC_KEY
FEDAPAY_SECRET_KEY=YOUR_SECRET_KEY
FEDAPAY_ENVIRONMENT=sandbox
```

Remplacez `YOUR_PUBLIC_KEY` et `YOUR_SECRET_KEY` par vos cles FedaPay.

## Configuration Sandbox

En mode sandbox, utilisez les credentials de test fournis par FedaPay depuis votre dashboard.

## Test de connexion

Executez cette commande pour verifier la configuration :

```bash
php artisan tinker
```

```php
use FedaPay\FedaPay;
FedaPay::setApiKey(config('fedapay.secret_key'));
FedaPay::setEnvironment(config('fedapay.environment'));
```

## Passer en production

1. Remplacez les cles sandbox par les cles production depuis votre dashboard FedaPay
2. Changez `FEDAPAY_ENVIRONMENT=production`

## Configuration des webhooks

URL du webhook : `https://your-domain.com/webhook/fedapay`

Configurez cette URL dans le tableau de bord FedaPay sous **Settings > Webhooks**.

Evenements a configurer :
- `transaction.successful`
- `transaction.failed`
- `transaction.expired`
