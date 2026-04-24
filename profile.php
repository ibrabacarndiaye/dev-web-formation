
<?php
session_start();

// Si aucun utilisateur connecté → redirection
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>