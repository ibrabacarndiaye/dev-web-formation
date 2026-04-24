<?php
require_once __DIR__ . '/app/config/database.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $msg = "Tous les champs sont obligatoires";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password)
                VALUES (:name, :email, :password)";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name'     => $name,
                ':email'    => $email,
                ':password' => $hash
            ]);
            $msg = "✅ Inscription réussie. Vous pouvez maintenant vous connecter.";
        } catch (PDOException $e) {
            $msg = "❌ Email déjà utilisé";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Inscription - EasyFood</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>

    <style>
        .bg-auth {
            min-height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
                url('assets/img/hero-auth.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
        }

        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
        }
    </style>
</head>

<body class="bg-auth text-white">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">

                <div class="card shadow-lg border-0 p-4 text-dark">

                    <!-- Titre -->
                    <div class="text-center mb-4">
                        <i class="bi bi-person-plus fs-1 text-primary"></i>
                        <h3 class="mt-2 fw-bold">Créer un compte</h3>
                        <p class="text-muted mb-0">
                            Rejoignez EasyFood en quelques secondes
                        </p>
                    </div>

                    <!-- Message -->
                    <?php if ($msg): ?>
                        <div class="alert alert-info text-center">
                            <?= htmlspecialchars($msg) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire -->
                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   placeholder="Votre nom"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="ex: user@email.com"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Mot de passe</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="••••••••"
                                   required>
                        </div>

                        <button class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-check-circle"></i>
                            S’inscrire
                        </button>
                    </form>

                    <!-- Lien login -->
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            Déjà un compte ?
                            <a href="login.php">Se connecter</a>
                        </small>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/_libjs.php'; ?>
</body>
</html>