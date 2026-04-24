<?php
require_once __DIR__ . '/app/config/database.php';
session_start();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $msg = "Tous les champs sont obligatoires";
    } else {

        $sql = "SELECT id, name, email, password, role 
                FROM users WHERE email = :email";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user'] = [
                'id'   => $user['id'],
                'name' => $user['name'],
                'role' => $user['role']
            ];

            // Redirection selon le rôle
            if ($user['role'] === 'admin') {
                header("Location: view-admin.php");
            } else {
                header("Location: view-user.php");
            }
            exit;
        } else {
            $msg = "Email ou mot de passe incorrect";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Connexion - EasyFood</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>

    <style>
        .bg-auth {
            min-height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
                url('assets/img/hero-reservation.jpg');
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
                        <i class="bi bi-person-circle fs-1 text-primary"></i>
                        <h3 class="mt-2 fw-bold">Connexion</h3>
                        <p class="text-muted mb-0">
                            Accédez à votre espace EasyFood
                        </p>
                    </div>

                    <!-- Message erreur -->
                    <?php if ($msg): ?>
                        <div class="alert alert-danger text-center">
                            <?= htmlspecialchars($msg) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire -->
                    <form method="post">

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
                            <i class="bi bi-box-arrow-in-right"></i>
                            Se connecter
                        </button>
                    </form>

                    <!-- Lien inscription -->
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            Pas encore de compte ?
                            <a href="register.php">Créer un compte</a>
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
