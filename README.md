Contexte du projet
Je travaille sur un projet web appelé EasyFood, développé dans le cadre d’un projet scolaire (fil rouge).
L’objectif du site est de proposer une plateforme de réservation de restaurant avec un système d’authentification, un espace utilisateur et un espace administrateur sécurisé.

But du site
Le site EasyFood permet :

aux visiteurs de créer un compte et se connecter,
aux utilisateurs connectés de réserver une table dans un restaurant,
aux administrateurs de gérer les réservations et le menu du restaurant.

Le projet simule un cas réel de gestion de réservations, avec séparation des rôles (utilisateur / administrateur) et gestion sécurisée des données.

Fonctionnalités déjà mises en place
✅ Authentification complète

Inscription (register)
Connexion (login)
Déconnexion (logout)
Mots de passe hashés avec password_hash
Gestion des sessions PHP

✅ Gestion des rôles

Rôle user par défaut à l’inscription
Rôle admin attribué manuellement ou par un administrateur
Redirection automatique selon le rôle après connexion

✅ Espace utilisateur

Page protégée accessible uniquement si connecté
Message de bienvenue personnalisé
Formulaire de réservation (nom, contact, date, heure, nombre de personnes, notes)
Interface responsive et moderne avec image “hero” et overlay

✅ Espace administrateur

Accès strictement réservé aux administrateurs
Consultation de toutes les réservations
Modification du statut des réservations (en attente, confirmée, annulée)
Suppression de réservations
Gestion du menu (ajout, modification, activation/désactivation, suppression)
Upload d’images pour les plats
Interface adaptée desktop et mobile

✅ Sécurité

Pages protégées côté serveur
Vérification des rôles
Requêtes préparées avec PDO
Affichage sécurisé avec htmlspecialchars

✅ Interface et UX

Design responsive avec Bootstrap
Pages login et register avec image de fond (hero) et overlay sombre
Carte centrale pour les formulaires
Hiérarchie visuelle claire


Technologies et outils utilisés

PHP (logique back-end)
MySQL pour la base de données
PDO pour l’accès sécurisé aux données
phpMyAdmin pour la gestion de la base de données
XAMPP comme environnement de développement local
HTML / CSS / Bootstrap pour l’interface
JavaScript léger (preview image, interactions simples)


Architecture du projet

Séparation des responsabilités (helpers, controllers, vues)
Helpers pour l’authentification (requireUser, requireAdmin)
Controllers pour la logique métier (réservations)
Code nettoyé pour éviter les doublons et améliorer la maintenabilité


Ce qu’il reste éventuellement à faire / améliorer

Vérifications finales et tests complets
Harmonisation visuelle finale sur toutes les pages
Ajout d’un petit bonus JavaScript (filtre ou recherche en admin)
Préparation de l’explication orale du projet


Objectif final
Livrer un projet :

fonctionnel,
sécurisé,
clair à maintenir,
cohérent visuellement,
et conforme aux exigences pédagogiques du projet fil rouge.