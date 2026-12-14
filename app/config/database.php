<?php

/**
 * Connexion PDO unique pour toute l'application.
 *
 * Les identifiants peuvent être surchargés par des variables
 * d'environnement (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS).
 * Les valeurs par défaut correspondent à l'environnement de démonstration.
 */
function db(bool $reset = false): PDO
{
    static $pdo = null;

    if ($reset) {
        $pdo = null;
    }

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $env = static function (string $name, string $default): string {
        $value = getenv($name);
        return $value === false ? $default : $value;
    };

    $host   = $env('DB_HOST', '127.0.0.1');
    $port   = $env('DB_PORT', '3307');
    $dbname = $env('DB_NAME', 'easyfood');
    $user   = $env('DB_USER', 'easyfood_user');
    $pass   = $env('DB_PASS', 'easyfood123');

    try {
        $pdo = new PDO(
            "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    } catch (PDOException $e) {
        error_log('Erreur de connexion MySQL : ' . $e->getMessage());
        http_response_code(500);
        exit('Une erreur est survenue lors de la connexion à la base de données.');
    }

    return $pdo;
}

$pdo = db();
