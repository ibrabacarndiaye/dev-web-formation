# Déroulement de la démo EasyFood

## 🎬 Étape 1 : Accueil – Visiteur non connecté
- **Ouvrir** : `http://localhost/dev-web-formation/`
- **Montrer** :
  - Header avec liens "Accueil", "Menu", "Connexion", "Inscription"
  - **AUCUN** accès au profil ou à l'admin
  - Formulaire de connexion visible

---

## 🎬 Étape 2 : Inscription utilisateur (ou utiliser compte existant)
- **Option A** : Créer un nouveau compte via "Inscription"
- **Option B** : Utiliser un compte existant :
  - Email : `user1@gmail.com` / Mot de passe : `user123`
  - Email : `user2@gmail.com` / Mot de passe : `user123`
- **Validation** : les indicateurs de force du mot de passe s'affichent en temps réel (lors de l'inscription)
- **Se connecter** avec le compte choisi

---

## 🎬 Étape 3 : Utilisateur connecté
- **Vérifier** le header :
  - Nom "Jean Dupont" affiché
  - Liens "Réserver" et "Profil" **visibles**
  - **AUCUN** lien "Admin" (sécurité des rôles)
  - Bouton "Déconnexion" présent

---

## 🎬 Étape 4 : Profil utilisateur
- **Cliquer** sur "Profil" (`profile.php`)
- **Montrer** :
  - Informations du compte (nom, email)
  - Boutons pour modifier le profil et le mot de passe

---

## 🎬 Étape 5 : Réservation
- **Retourner** à la page d'accueil ou cliquer "Réserver"
- **Créer une réservation** :
  - Nom : pré-rempli
  - Contact : `jean@test.com`
  - Personnes : `4`
  - Date : demain ou après-demain
  - Heure : `19:00`
  - Notes : "Anniversaire"
- **Soumettre**

---

## 🎬 Étape 6 : Validation côté utilisateur
- **Retourner** dans le profil
- **Montrer** le lien entre action et données (la réservation apparaître dans l'historique si affiché)

---

## 🎬 Étape 7 : Test de sécurité (utilisateur normal)
- Tenter d'accéder directement à `view-admin.php` ou `/admin`
- **Montrer** : accès refusé → redirection vers l'accueil

---

## 🎬 Étape 8 : Déconnexion
- **Cliquer** sur "Déconnexion"
- **Vérifier** : retour au header visiteur

---

## 🎬 Étape 9 : Connexion administrateur
- **Se connecter** avec un compte admin :
  - Email : `admin@easyfood.com`
  - Mot de passe : `Admin123!`
- **Montrer** le header admin :
  - Lien "Admin" **visible**

---

## 🎬 Étape 10 : Profil administrateur
- **Cliquer** sur "Profil"
- **Vérifier** : le badge "Administrateur" affiché

---

## 🎬 Étape 11 : Interface d'administration
- **Entrer** dans la page Admin (`view-admin.php`)
- **Montrer** :
  - Réservations avec statuts (pending/confirmed/cancelled)
  - La réservation créée par Jean apparaît
  - Cohérence avec les données utilisateur

---

## 🎬 Étape 12 : Gestion admin (CRUD)
- **Effectuer** une action non destructive :
  1. **Valider** la réservation de Jean → passer en "Confirmed"
  2. OU **éditer** un plat du menu
  3. OU **consulter** les détails
- **⚠️ NE PAS supprimer** de données

---

## 🎬 Étape 13 : Composant JavaScript (bonus)
- **Montrer** une seule功能nalité JS :
  - **Recherche** dans les réservations admin
  - **Filtrer** par statut
  - **Tri** par date
- Expliquer la valeur ajoutée **sans entrer dans le code**

---

## 🎬 Étape 14 : Test de sécurité final
- **Se déconnecter**
- Tenter d'accéder à :
  - `profile.php`
  - `view-admin.php`
- **Montrer** : accès refusé → redirection vers l'accueil

---

## ✅ Checklist finale
- [x] Parcours fluide et logique
- [x] Gestion des rôles claire
- [x] Sécurité des accès démontrée
- [x] Cohérence des données vérifiée
- [x] Démo courte et orientée utilisateur