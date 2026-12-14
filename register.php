<?php
require_once __DIR__ . '/app/config/database.php';

require_once __DIR__ . '/lib/csrf.php';
start_secure_session();

$msg = "";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation côté serveur
    if ($name === '') $errors['name'] = "Le nom est requis";
    if ($email === '') $errors['email'] = "L'email est requis";
    if ($password === '') $errors['password'] = "Le mot de passe est requis";
    elseif (strlen($password) < 6) $errors['password'] = "Minimum 6 caractères";

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password, role) 
                VALUES (:name, :email, :password, 'user')";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name'     => $name,
                ':email'    => $email,
                ':password' => $hash
            ]);
            $msg = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
            $success = true;
        } catch (PDOException $e) {
            $errors['email'] = "Cet email est déjà utilisé";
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
                url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=1920');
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

        .password-requirements {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .password-requirements li {
            margin-bottom: 0.25rem;
        }

        .password-requirements li.valid {
            color: #198754;
        }

        .password-requirements li.valid::before {
            content: "✓ ";
        }

        .password-requirements li:not(.valid)::before {
            content: "• ";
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
                            <i class="bi bi-person-plus-fill text-danger fs-2"></i>
                        </span>
                        <h3 class="fw-bold text-dark mb-1">Créer un compte</h3>
                        <p class="text-muted mb-0">
                            Rejoignez EasyFood en quelques secondes
                        </p>
                    </div>

                    <!-- Message succès -->
                    <?php if (!empty($msg) && !empty($success)): ?>
                        <div class="mx-4 mt-3 alert alert-success text-center">
                            <i class="bi bi-check-circle"></i> <?= htmlspecialchars($msg) ?>
                            <br><br>
                            <a href="login.php" class="btn btn-success btn-sm">
                                Se connecter
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Message erreur général -->
                    <?php if (!empty($msg) && empty($success)): ?>
                        <div class="alert alert-danger mx-4 mt-3 text-center">
                            <?= htmlspecialchars($msg) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire -->
                    <form method="post" class="p-4" id="registerForm" novalidate>
                        <?= csrf_field() ?>

                        <!-- Nom -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Nom complet</label>
                            <input type="text"
                                   name="name"
                                   id="inputName"
                                   class="form-control <?= !empty($errors['name']) ? 'is-invalid' : '' ?>"
                                   placeholder="Votre nom"
                                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                            <?php if (!empty($errors['name'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Email</label>
                            <input type="email"
                                   name="email"
                                   id="inputEmail"
                                   class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                                   placeholder="votre@email.com"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            <?php if (!empty($errors['email'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Mot de passe -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Mot de passe</label>
                            <input type="password"
                                   name="password"
                                   id="inputPassword"
                                   class="form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
                                   placeholder="••••••••"
                                   minlength="6">
                            <?php if (!empty($errors['password'])): ?>
                                <div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div>
                            <?php endif; ?>

                            <!-- Indicateurs -->
                            <ul class="password-requirements mt-2 mb-0" id="passwordReq">
                                <li id="reqLength">Au moins 6 caractères</li>
                                <li id="reqUpper">Une lettre majuscule</li>
                                <li id="reqLower">Une lettre minuscule</li>
                                <li id="reqNumber">Un chiffre</li>
                            </ul>
                        </div>

                        <!-- Confirmation mot de passe -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark">Confirmer le mot de passe</label>
                            <input type="password"
                                   id="inputPasswordConfirm"
                                   class="form-control"
                                   placeholder="••••••••">
                            <div class="invalid-feedback" id="confirmError"></div>
                        </div>

                        <!-- CGU -->
                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input" id="acceptTerms" required>
                            <label class="form-check-label text-muted small" for="acceptTerms">
                                J'accepte les <a href="#">conditions d'utilisation</a>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100" id="submitBtn">
                            <i class="bi bi-check-circle"></i> S'inscrire
                        </button>
                    </form>

                    <!-- Lien login -->
                    <div class="text-center pb-4">
                        <small class="text-muted">
                            Déjà un compte ?
                            <a href="login.php" class="text-danger fw-semibold">Se connecter</a>
                        </small>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
// Validation en temps réel
const password = document.getElementById('inputPassword');
const passwordConfirm = document.getElementById('inputPasswordConfirm');
const form = document.getElementById('registerForm');

function updateRequirement(id, isValid) {
    const el = document.getElementById(id);
    el.classList.toggle('valid', isValid);
}

function checkPassword() {
    const val = password.value;
    updateRequirement('reqLength', val.length >= 6);
    updateRequirement('reqUpper', /[A-Z]/.test(val));
    updateRequirement('reqLower', /[a-z]/.test(val));
    updateRequirement('reqNumber', /[0-9]/.test(val));
}

function checkConfirm() {
    if (passwordConfirm.value && passwordConfirm.value !== password.value) {
        passwordConfirm.classList.add('is-invalid');
        document.getElementById('confirmError').textContent = 'Les mots de passe ne correspondent pas';
    } else {
        passwordConfirm.classList.remove('is-invalid');
    }
}

password.addEventListener('input', checkPassword);
passwordConfirm.addEventListener('input', checkConfirm);

form.addEventListener('submit', function(e) {
    if (password.value !== passwordConfirm.value) {
        e.preventDefault();
        passwordConfirm.classList.add('is-invalid');
        document.getElementById('confirmError').textContent = 'Les mots de passe ne correspondent pas';
    }
});
</script>

<?php include __DIR__ . '/partials/_libjs.php'; ?>
</body>
</html>