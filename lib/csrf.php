<?php

require_once __DIR__ . '/session.php';

/**
 * Retourne le jeton CSRF de la session, en le créant au besoin.
 */
function csrf_token(): string
{
    start_secure_session();

    if (empty($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

/**
 * Champ caché à insérer dans chaque formulaire POST.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8')
        . '">';
}

/**
 * Vérifie le jeton CSRF envoyé avec la requête.
 */
function csrf_verify(): bool
{
    start_secure_session();

    $sent   = $_POST['_csrf'] ?? '';
    $stored = $_SESSION['_csrf'] ?? '';

    return is_string($sent)
        && is_string($stored)
        && $stored !== ''
        && hash_equals($stored, $sent);
}

/**
 * Interrompt la requête si le jeton CSRF est absent ou invalide.
 */
function csrf_verify_or_die(): void
{
    if (csrf_verify()) {
        return;
    }

    http_response_code(403);
    exit('Requête refusée : jeton CSRF manquant ou invalide. Rechargez la page et réessayez.');
}
