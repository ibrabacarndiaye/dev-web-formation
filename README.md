# EasyFood Reservation

Plateforme de réservation de restaurant développée dans le cadre d'un projet scolaire (fil rouge).

## Fonctionnalités

### ✅ Authentification
- Inscription / Connexion / Déconnexion
- Mots de passe hashés avec `password_hash`
- Gestion des sessions PHP
- Validation côté serveur et client

### ✅ Gestion des rôles
- Rôle `user` par défaut à l'inscription
- Rôle `admin` pour la gestion
- Redirection automatique selon le rôle

### ✅ Espace utilisateur
- Page protégée
- Formulaire de réservation (nom, contact, date, heure, personnes, notes)
- Validation des dates (empêche les dates passées)
- Email de confirmation automatique

### ✅ Espace administrateur
- Tableau de bord avec statistiques
- Recherche et filtres (par nom, date, statut)
- Gestion des réservations (voir, modifier statut, supprimer)
- Gestion du menu (ajouter, activer/désactiver, supprimer plats)

### ✅ Sécurité
- Pages protégées côté serveur
- Vérification des rôles
- Requêtes préparées PDO
- Affichage sécurisé `htmlspecialchars`

### ✅ Interface
- Design responsive Bootstrap
- Validation JavaScript en temps réel
- Feedback visuel (erreurs, succès)

## Technologies

- **PHP** (back-end)
- **MySQL** / **PDO** (base de données)
- **HTML / CSS / Bootstrap 5**
- **JavaScript** (validation, interactivité)
- **XAMPP** (environnement local)

## Architecture

```
dev-web-formation/
├── app/
│   ├── config/
│   │   └── database.php
│   ├── controllers/
│   │   └── ReservationController.php
│   ├── helpers/
│   │   └── auth.php
│   └── src/
│       ├── JsonRepository.php
│       └── ReservationRepository.php
├── assets/
│   └── img/
├── data/
│   └── menu.json
├── lib/
│   └── menu-store.php
├── partials/
│   ├── _footer.php
│   ├── _head.php
│   ├── _libjs.php
│   └── _navbar.php
├── storage/
│   └── reservations.json
├── index.php
├── login.php
├── register.php
├── logout.php
├── profile.php
├── view-admin.php
└── view-user.php
```

## Installation

1. Clonez le projet
2. Importez la base de données MySQL (voir `app/config/database.php`)
3. Configurez la connexion dans `app/config/database.php`
4. Lancez XAMPP et ouvrez `http://localhost/dev-web-formation`

## Configuration base de données

Éditez `app/config/database.php` :

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'easyfood');
define('DB_USER', 'root');
define('DB_PASS', '');
```

## Pour la soutenance

Le projet est :
- ✅ Fonctionnel
- ✅ Sécurisé
- ✅ Clair et maintenable
- ✅ Cohérent visuellement
- ✅ Conforme aux exigences pédagogiques