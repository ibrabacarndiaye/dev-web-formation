<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 3600,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Supprime toutes les données de session
$_SESSION = [];

// Détruit la session
session_destroy();

// Redirige vers l'accueil
header("Location: index.php");
exit;