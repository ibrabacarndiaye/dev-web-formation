# EasyFood - Projet de Reservation Restaurant

Projet fil rouge développé en PHP/MySQL avec gestion des rôles et espace d'administration.

---

## 🏗️ Architecture du Projet

```
dev-web-formation/
├── app/
│   ├── config/database.php      # Connexion PDO MySQL
│   ├── controllers/
│   │   └── ReservationController.php
│   └── src/
│       ├── JsonRepository.php      # Gestion JSON
│       └── ReservationRepository.php
├── data/menu.json           # Carte du restaurant
├── storage/reservations.json # Réservations (JSON)
├── partials/               # Composants réutilisables
│   ├── _head.php
│   ├── _navbar.php
│   ├── _footer.php
│   └── _libjs.php
├── index.php               # Accueil public + connexion
├── register.php          # Inscription
├── login.php             # Page de connexion
├── logout.php            # Déconnexion
├── profile.php          # Profil utilisateur
├── view-user.php        # Réservation (espace client)
└── view-admin.php      # Administration
```

---

## ⚙️ Configuration

**Base de données** (`app/config/database.php`) :
- Host : `localhost`
- Port : `3307`
- DB : `easyfood`
- User : `easyfood_user`
- Pass : `easyfood123`

---

## 👥 Comptes disponibles (base de données)

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | `admin@easyfood.com` | `Admin123!` |
| User | `user1@gmail.com` | `user123` |
| User | `user2@gmail.com` | `user123` |
| User | `jean@test.com` | `Test1234` |

> Pour restaurer la base : importer `database.sql` dans phpMyAdmin (port 3307)

---

## ✅ Fonctionnalités implémentées

### 1. Authentification
- Inscription avec validation (nom, email, mot de passe)
- Connexion sécurisée avec sessions PHP
- Mots de passe hashés avec `password_hash()`
- Déconnexion

### 2. Gestion des rôles
- **Visiteur** : accès public uniquement
- **User** : réservation + profil
- **Admin** : gestion complète (réservations + menu)

### 3. Espace utilisateur
- Formulaire de réservation
- Validation des dates (pas de date passée)
- Historique personnel dans le profil

### 4. Espace administrateur
- Tableau de bord (statistiques)
- Recherche et filtres
- CRUD réservations (statut, suppression)
- CRUD menu (ajout, modification, activation)

### 5. Sécurité
- Pages protégées (session + rôle)
-Requêtes préparées PDO
- Protection XSS (`htmlspecialchars`)
- Message d'accès refusé

### 6. Interface
- Bootstrap 5 responsive
- Validation JavaScript temps réel
- Feedback visuel (erreurs/succès)

---

## 🚀 Lancer le projet

1.Démarrer XAMPP (Apache + MySQL)
2. Ouvrir : `http://localhost/dev-web-formation/`

---

## 📋 Déroulement démo recommandé

1. **Accueil** (visiteur) → header limité
2. **Inscription** nouveau compte
3. **Connexion** → header user (sans admin)
4. **Réservation** → créer une réservation
5. **Profil** → voir historique
6. **Test sécurité** → aller sur `/admin` → message erreur
7. **Déconnexion**
8. **Connexion admin** → header avec lien Admin
9. **Admin** → voir + valider la réservation
10. **Test final** → se déconnecter → accès refusé

---

## 🎯 Points d'évaluation

| Critère | Status |
|--------|--------|
| PHP objet (MVC) | ✅ Controllers, Repositories |
| MySQL + PDO | ✅ Requêtes préparées |
| Gestion rôles | ✅ user / admin |
| Sécurité | ✅ Sessions, hash, XSS |
| CRUD | ✅ Réservations + Menu |
| Interface | ✅ Bootstrap, responsive |
| JavaScript | ✅ Validation temps réel |

---

## 📦 Fichiers demandés pour la remise

- `database.sql` - Export complet de la base (structure + données)
- `data/menu.json` - Carte du restaurant (15 plats)
- `storage/reservations.json` - Réservations existantes (10 entrées)
- Images dans `assets/img/` et `assets/img/menu/`

---

## 📝 Notes pour le projet

- Les réservations sont stockées dans `storage/reservations.json`
- Le menu est dans `data/menu.json`
- Les images peuvent être uploadées (dossier à créer)