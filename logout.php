<?php
// Supprime toutes les données de session
$_SESSION = [];

// Détruit la session
session_destroy();

// Redirige vers l'accueil
header("Location: index.php");
exit;