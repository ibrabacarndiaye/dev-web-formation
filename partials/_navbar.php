<?php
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
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
            🍽️ EasyFood
        </a>

        <!-- Bouton mobile -->
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar">
            <i class="bi bi-three-dots-vertical fs-3"></i>
        </button>

        <!-- Menu desktop -->
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a href="index.php" class="nav-link">Accueil</a>
                </li>

                <li class="nav-item">
                    <a href="index.php" class="nav-link">Menu</a>
                </li>

                <?php if (!isset($_SESSION['user'])): ?>

                    <!-- 🔓 Non connecté -->
                    <li class="nav-item">
                        <a href="login.php" class="nav-link">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="nav-link">Inscription</a>
                    </li>

                <?php else: ?>

                    <!-- ✅ Connecté -->
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a href="view-admin.php" class="nav-link">Admin</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="view-user.php" class="nav-link">Réserver</a>
                        </li>
                        <li class="nav-item">
                            <a href="profile.php" class="nav-link">Profil</a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <span class="nav-link text-warning">
                            <?= htmlspecialchars($_SESSION['user']['name']) ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a href="logout.php" class="nav-link text-danger">
                            Déconnexion
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>
