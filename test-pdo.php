<?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;port=3307;dbname=easyfood;charset=utf8mb4",
        "easyfood_user",
        "easyfood123",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    echo "✅ CONNEXION MYSQL OK (localhost:3307)";

} catch (PDOException $e) {
    echo "❌ ERREUR : " . $e->getMessage();
}
