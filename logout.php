<?php
require_once __DIR__ . '/lib/session.php';
start_secure_session();

// Supprime toutes les données de session
$_SESSION = [];

// Détruit la session
session_destroy();

// Redirige vers l'accueil
header("Location: index.php");
exit;