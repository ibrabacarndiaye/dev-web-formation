# EasyFood — Réservation de restaurant

Application web de réservation de restaurant développée en **PHP / MySQL**, avec gestion des rôles (visiteur, utilisateur, administrateur), espace client et tableau de bord d'administration.

---

## ✨ Fonctionnalités

- **Authentification** : inscription, connexion, déconnexion, mots de passe hachés (`password_hash` / `password_verify`).
- **Gestion des rôles** : visiteur (accès public), utilisateur (réservations + profil), administrateur (gestion complète).
- **Espace client** : création de réservation, validation des dates, historique dans le profil.
- **Espace admin** : tableau de bord, recherche et filtres, CRUD réservations (statut, suppression), CRUD menu (ajout, modification, activation, image).
- **Interface** : Bootstrap 5 responsive, validation JavaScript en temps réel, retours visuels.

---

## 🧱 Stack technique

- PHP 8 (procédural + POO, pseudo-MVC)
- MySQL 8 / MariaDB via **PDO** (requêtes préparées, `ATTR_EMULATE_PREPARES = false`)
- Bootstrap 5, Bootstrap Icons, JavaScript natif
- Stockage : MySQL (`database.sql` pour la structure et les données de démo)

---

## 🏗️ Architecture

```
├── app/
│   ├── config/database.php          # Connexion PDO unique (fonction db())
│   ├── controllers/
│   │   └── ReservationController.php
│   └── src/
│       ├── DbConnection.php         # Façade vers db()
│       ├── JsonRepository.php       # Ancien stockage JSON (héritage)
│       ├── ReservationRepository.php
│       ├── MySqlMenuRepository.php
│       └── MySqlReservationRepository.php
├── lib/
│   ├── csrf.php                     # Jetons CSRF
│   ├── menu-upload.php              # Upload d'images sécurisé
│   └── session.php                  # Sessions et cookies sûrs
├── partials/                        # Composants réutilisables (_head, _navbar, _footer)
├── assets/img/                      # Images et uploads du menu
├── data/menu.json                   # Carte de démonstration (héritage JSON)
├── storage/reservations.json        # Réservations de démonstration (héritage JSON)
├── database.sql                     # Structure + données MySQL
├── index.php                        # Accueil public + connexion
├── register.php / login.php / logout.php
├── profile.php                      # Profil et historique
├── view-user.php                    # Espace client (réservation)
└── view-admin.php                   # Administration
```

---

## ⚙️ Installation

1. Démarrer **Apache + MySQL** (XAMPP/WAMP/MAMP).
2. Créer la base et importer les données :
   ```sql
   CREATE DATABASE easyfood CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   puis importer `database.sql` dans phpMyAdmin.
3. Créer un utilisateur MySQL (ou adapter la configuration) :
   ```sql
   CREATE USER 'easyfood_user'@'127.0.0.1' IDENTIFIED BY 'easyfood123';
   GRANT ALL PRIVILEGES ON easyfood.* TO 'easyfood_user'@'127.0.0.1';
   FLUSH PRIVILEGES;
   ```
4. Ouvrir `http://localhost/dev-web-formation/`.

### Configuration

La connexion est centralisée dans `app/config/database.php` (fonction `db()`). Les paramètres peuvent être surchargés par des variables d'environnement :

| Variable  | Valeur par défaut   |
|-----------|---------------------|
| `DB_HOST` | `127.0.0.1`         |
| `DB_PORT` | `3307`              |
| `DB_NAME` | `easyfood`          |
| `DB_USER` | `easyfood_user`     |
| `DB_PASS` | `easyfood123` (démo) |

> Ces identifiants correspondent à l'environnement de démonstration locale. Utilisez des variables d'environnement et des secrets dédiés en production.

---

## 👥 Comptes de démonstration

| Rôle  | Email               | Mot de passe |
|-------|---------------------|--------------|
| Admin | `admin@easyfood.com`| `Admin123!`  |
| User  | `user1@gmail.com`   | `user123`    |
| User  | `user2@gmail.com`   | `user123`    |
| User  | `jean@test.com`     | `Test1234`   |

> Comptes fournis à titre de démonstration locale uniquement.

---

## 🔒 Sécurité

- Requêtes préparées PDO partout, émulation désactivée.
- Mots de passe hachés avec `password_hash()` et vérifiés avec `password_verify()`.
- Contrôle d'accès par session et par rôle sur les pages protégées.
- Échappement des sorties HTML (`htmlspecialchars`) contre le XSS.
- Mises à jour SQL limitées à une **liste blanche de colonnes** (pas de concaténation de clés arbitraires).
- Upload d'images : vérification du type réel (`getimagesize`), taille maximale (2 Mo), nom aléatoire, restriction d'exécution via `.htaccess`.
- Erreurs de base de données journalisées côté serveur, message générique côté utilisateur.
- Jetons **CSRF** sur tous les formulaires POST (`lib/csrf.php`).
- Sessions centralisées et cookies sûrs (`HttpOnly`, `SameSite=Lax`, `Secure` en HTTPS), régénération de l'identifiant à la connexion.

### Pistes d'amélioration

- Ajouter une limitation des tentatives de connexion (anti-bruteforce).
- Ajouter des tests automatisés (unitaires et parcours HTTP).

---

## 📋 Scénario de démonstration

1. **Accueil** (visiteur) → navigation limitée.
2. **Inscription** d'un nouveau compte.
3. **Connexion** → espace utilisateur.
4. **Réservation** → création d'une réservation.
5. **Profil** → historique des réservations.
6. **Accès admin refusé** pour un utilisateur standard.
7. **Connexion admin** → tableau de bord, validation d'une réservation, gestion du menu.
8. **Déconnexion**.

---

## 📄 Licence

MIT — voir [LICENSE](LICENSE).
