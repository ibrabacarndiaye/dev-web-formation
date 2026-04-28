<?php
require_once __DIR__ . '/app/config/database.php';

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

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: view-admin.php");
    } else {
        header("Location: view-user.php");
    }
    exit;
}

$msg = '';
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $emailValue = $email;

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $emailValue = $email;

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
                url('https://images.unsplash.com/photo-1517248135467-4c7dcad38c25?q=80&w=1920');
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

        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .input-group-text {
            background: #f8f9fa;
            border-right: 0;
        }

        .input-group .form-control {
            border-left: 0;
        }

        .input-group .form-control:focus {
            border-color: #dee2e6;
            box-shadow: none;
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 0.25rem rgba(230, 57, 70, 0.25);
            border-radius: 0.375rem;
        }

        .toggle-password {
            cursor: pointer;
        }
    </style>
</head>

<body class="bg-auth text-white">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <div class="card shadow-lg border-0 auth-card">

                    <!-- Titre -->
                    <div class="text-center pt-4 px-4">
                        <span class="bg-danger bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <i class="bi bi-person-circle text-danger fs-2"></i>
                        </span>
                        <h3 class="fw-bold text-dark mb-1">Bon retour !</h3>
                        <p class="text-muted mb-0">
                            Connectez-vous à votre espace EasyFood
                        </p>
                    </div>

                    <!-- Message erreur -->
                    <?php if ($msg): ?>
                        <div class="mx-4 mt-3 alert alert-danger text-center">
                            <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($msg) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire -->
                    <form method="post" class="p-4">

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Email</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope text-muted"></i>
                                </span>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       placeholder="votre@email.com"
                                       value="<?= htmlspecialchars($emailValue) ?>"
                                       required>
                            </div>
                        </div>

                        <!-- Mot de passe -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label class="form-label fw-semibold text-dark">Mot de passe</label>
                                <a href="#" class="small text-danger text-decoration-none">Mot de passe oublié ?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input type="password"
                                       name="password"
                                       id="inputPassword"
                                       class="form-control"
                                       placeholder="••••••••"
                                       required>
                                <span class="input-group-text toggle-password" onclick="togglePassword()">
                                    <i class="bi bi-eye text-muted" id="toggleIcon"></i>
                                </span>
                            </div>
                        </div>

                        <!-- Se souvenir -->
                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input" id="rememberMe">
                            <label class="form-check-label text-muted small" for="rememberMe">
                                Se souvenir de moi
                            </label>
                        </div>

                        <button class="btn btn-danger btn-lg w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter
                        </button>
                    </form>

                    <!-- Lien inscription -->
                    <div class="text-center pb-4">
                        <small class="text-muted">
                            Pas encore de compte ?
                            <a href="register.php" class="text-danger fw-semibold">Créer un compte</a>
                        </small>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('inputPassword');
    const icon = document.getElementById('toggleIcon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash text-muted';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye text-muted';
    }
}
</script>

<?php include __DIR__ . '/partials/_libjs.php'; ?>
</body>
</html>