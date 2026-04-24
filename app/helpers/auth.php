<?php
session_start();

// Accès utilisateur
function requireUser()
{
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}

// Accès administrateur
function requireAdmin()
{
    if (
        !isset($_SESSION['user']) ||
        $_SESSION['user']['role'] !== 'admin'
    ) {
        header("Location: login.php");
        exit;
    }
}