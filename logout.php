<?php
session_start();

// Supprime toutes les données de session
$_SESSION = [];

// Détruit la session
session_destroy();

// Redirige vers la page de connexion
header("Location: login.php");
exit;