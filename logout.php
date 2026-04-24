<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Supprime toutes les données de session
$_SESSION = [];

// Détruit la session
session_destroy();

// Redirige vers l'accueil
header("Location: index.php");
exit;