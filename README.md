# TechDepot — Plateforme de Gestion d'Atelier de Réparation

> SaaS de gestion d'ateliers de réparation IT/GSM avec abonnement, interface adaptative et génération de documents.

---

## 📋 Table des matières

- [Fonctionnement général](#fonctionnement-général)
- [Rôles & permissions](#rôles--permissions)
- [Fonctionnalités](#fonctionnalités)
- [Système d'abonnement](#système-dabonnement)
- [Technologies](#technologies)
- [Installation](#installation)
- [Structure du projet](#structure-du-projet)
- [Base de données](#base-de-données)

---

## Fonctionnement général

TechDepot est une plateforme **multi-tenant** où chaque compte technicien possède son propre atelier isolé. Les données d'un atelier ne sont jamais mélangées à celles d'un autre.

**Flux utilisateur :**

```
Inscription → Connexion → Abonnement (2 000 FCFA/an) → Tableau de bord → Gestion de l'atelier
```

1. **Inscription** — Le technicien crée son compte atelier (nom, email, mot de passe)
2. **Connexion** — Accès à son espace personnel
3. **Abonnement** — Paiement obligatoire via FedaPay (sandbox) pour débloquer les fonctionnalités
4. **Tableau de bord** — Vue d'ensemble avec statistiques et graphiques
5. **Gestion** — Dépôts, réparations, clients, factures, etc.

---

## Rôles & permissions

| Rôle | Description | Accès |
|------|-------------|-------|
| `admin` | Super Admin — propriétaire de la plateforme | Tous les ateliers, paramètres globaux, notifications |
| `technicien` | Gestionnaire d'atelier | Son propre atelier uniquement |

- **Super Admin** : pas besoin d'abonnement, accès complet au `/admin/`
- **Technicien** : doit avoir un abonnement actif pour accéder aux fonctionnalités métier

---

## Fonctionnalités

### 🔧 Gestion des dépôts
- Enregistrement des appareils déposés par les clients
- Numérotation automatique (`DEP-2026-00001`)
- Photos de l'appareil (réception et restitution)
- Suivi des statuts : déposé → à diagnostiquer → diagnostic → en réparation → prêt à récupérer → restitué
- Historique complet des changements de statut

### 👥 Gestion des clients
- Fiche client (nom, téléphone, email, adresse)
- Historique des dépôts par client
- Recherche par nom, téléphone ou email

### 📱 Gestion des appareils
- Enregistrement des appareils (marque, modèle, type, IMEI, numéro de série)
- Liés aux clients
- Historique des réparations par appareil

### 🔩 Réparations
- Création de réparations liées aux dépôts
- Suivi des statuts : en cours → diagnostic → attente pièce → contrôle qualité → terminé
- Notes techniques par technicien
- Pièces utilisées

### 📄 Documents & signatures
- Génération de PDF (bons de dépôt, bons de sortie, factures)
- Signature électronique pour les restitutions
- QR code de suivi sur chaque document

### 💰 Finances
- **Factures** : liées aux dépôts, montant, méthode de paiement
- **Paiements** : enregistrement des paiements clients
- **Chiffre d'affaires** : calcul automatique

### 📊 Statistiques & rapports
- Graphiques interactifs (Chart.js) : dépôts par statut, revenus mensuels, types d'appareils
- Rapports par période (date de début / fin)
- Taux de complétion des réparations

### 🔔 Notifications
- Le Super Admin peut envoyer des notifications à tous les utilisateurs ou à un utilisateur spécifique
- 4 types : information, avertissement, succès, urgent
- Dropdown de notifications en temps réel (Alpine.js)
- Badge avec compteur de non-lues

### ⚙️ Paramètres
- Personnalisation de l'atelier
- Gestion du profil

---

## Système d'abonnement

| Élément | Valeur |
|---------|--------|
| Plan | TechDepot Pro |
| Prix | 2 000 FCFA (XOF) |
| Durée | 365 jours |
| Paiement | FedaPay (sandbox) |

**Mécanisme :**
1. Le technicien s'inscrit → redirigé vers `/abonnement`
2. Il clique "Payer" → transaction FedaPay créée (API REST)
3. Redirection vers la page de paiement FedaPay
4. Callback FedaPay → activation de l'abonnement
5. Accès débloqué au tableau de bord et aux fonctionnalités

**Middleware `subscription`** : bloque l'accès aux routes métier si pas d'abonnement actif. Le Super Admin bypass cette vérification.

---

## Technologies

| Composant | Technologie |
|-----------|-------------|
| Backend | Laravel 12 (PHP 8.2) |
| Frontend | Blade + Tailwind CSS + Alpine.js |
| Charts | Chart.js 4 |
| Base de données | MySQL 8 |
| PDF | DomPDF |
| QR Code | chillerlan/php-qrcode v6 |
| Paiement | FedaPay SDK (sandbox) |
| Build | Vite 5 |
| Serveur local | XAMPP (Apache + MySQL) |

---

## Installation

### Prérequis
- PHP 8.2+
- MySQL 8+
- Node.js 18+
- Composer

### Étapes

```bash
# 1. Cloner le projet
git clone <url-du-depot>
cd techdepot

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JS
npm install

# 4. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 5. Configurer la base de données dans .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=techdepot
DB_USERNAME=root
DB_PASSWORD=

# 6. Configurer FedaPay dans .env
FEDAPAY_PUBLIC_KEY=pk_sandbox_...
FEDAPAY_SECRET_KEY=sk_sandbox_...
FEDAPAY_ENVIRONMENT=sandbox

# 7. Lancer les migrations
php artisan migrate

# 8. Créer les tables manquantes (si migration timeout)
# Utiliser MySQL directement avec le fichier de migration

# 9. Build du frontend
npm run build

# 10. Lancer le serveur
php artisan serve
```

### Comptes de test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Super Admin | admin@techdepot.com | password |
| Technicien | jean@techdepot.com | password |

---

## Structure du projet

```
techdepot/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/              # Controllers Super Admin
│   │   │   │   ├── NotificationController.php
│   │   │   │   └── ...
│   │   │   ├── Auth/               # Authentification
│   │   │   ├── DashboardController.php
│   │   │   ├── DepositController.php
│   │   │   ├── ClientController.php
│   │   │   ├── DeviceController.php
│   │   │   ├── RepairController.php
│   │   │   ├── ExitSlipController.php
│   │   │   ├── InvoiceController.php
│   │   │   ├── PaymentController.php
│   │   │   ├── StatsController.php
│   │   │   ├── ReportController.php
│   │   │   ├── SubscriptionController.php
│   │   │   ├── NotificationController.php
│   │   │   └── ...
│   │   └── Middleware/
│   │       ├── EnsureActiveSubscription.php
│   │       └── RoleMiddleware.php
│   ├── Models/                     # 19+ modèles
│   └── Services/
│       ├── FedaPayService.php
│       └── SubscriptionService.php
├── database/
│   └── migrations/                 # 21+ migrations
├── resources/
│   ├── css/app.css                 # Thème admin dark + composants MD3
│   ├── js/app.js
│   └── views/
│       ├── layouts/
│       │   ├── admin.blade.php     # Layout Super Admin (dark)
│       │   └── app.blade.php       # Layout Technicien (light)
│       ├── auth/                   # Login & Register
│       ├── admin/                  # Vues Super Admin
│       ├── dashboard.blade.php
│       ├── deposits/
│       ├── clients/
│       ├── devices/
│       ├── repairs/
│       ├── exit-slips/
│       ├── invoices/
│       ├── payments/
│       ├── stats/
│       ├── reports/
│       ├── subscription/
│       ├── notifications/
│       └── ...
├── routes/
│   └── web.php                     # 33+ routes
├── tailwind.config.js              # Palette gold, ombres admin
└── vite.config.js
```

---

## Base de données

Tables principales :

| Table | Description |
|-------|-------------|
| `users` | Utilisateurs (admin / technicien) |
| `deposits` | Dépôts d'appareils (liés à user_id) |
| `clients` | Clients |
| `devices` | Appareils (liés aux clients) |
| `repairs` | Réparations (liées aux dépôts) |
| `restitutions` | Bons de sortie |
| `payments` | Paiements clients |
| `invoices` | Factures |
| `signatures` | Signatures électroniques |
| `device_photos` | Photos des appareils |
| `status_history` | Historique des changements de statut |
| `subscriptions` | Abonnements (FedaPay) |
| `subscription_payments` | Paiements d'abonnement |
| `platform_notifications` | Notifications admin → utilisateurs |

---

## Notes techniques

### Isolation des données
Toutes les requêtes côté technicien sont filtrées par `user_id` via le middleware `EnsureActiveSubscription` et dans chaque controller. Un nouveau technicien voit toujours des données à zéro.

### FedaPay
Le SDK FedaPay utilise CURL interne. Sur Windows/XAMPP, le bundle CA est pointé vers `C:/xampp/apache/bin/curl-ca-bundle.crt` dans `FedaPayService`.

### Thème admin
Le layout admin utilise un thème sombre (indigo-950) avec accents dorés. Les composants CSS auto-dark sont définis dans `resources/css/app.css` sous `.admin-layout`.

---

*TechDepot — © {{ date('Y') }}*
