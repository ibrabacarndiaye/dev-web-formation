<?php
// ============================================================
// PROTECTION : utilisateur connecté obligatoire
// ============================================================
require_once __DIR__ . '/app/helpers/auth.php';
requireUser();

// Données utilisateur
$user = $_SESSION['user'];

// ============================================================
// LOGIQUE RÉSERVATION
// ============================================================
require_once __DIR__ . '/app/controllers/ReservationController.php';

$errorMsg = '';
$fieldErrors = [];

if (isset($_POST['create_reservation'])) {

    $result = ReservationController::handleCreate();

    if ($result['ok']) {
        header("Location: view-user.php?reservation=success");
        exit;
    } else {
        $errorMsg = "Veuillez corriger les erreurs.";
        $fieldErrors = $result['errors'] ?? [];
    }
}

// Définir date minimum (aujourd'hui)
$minDate = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Mon espace - EasyFood</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>
</head>

<body class="bg-light">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<!-- ============================================================
     OFFCANVAS MOBILE
============================================================ -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="navbar-nav">
            <li>
                <a href="index.php" class="nav-link">Accueil</a>
            </li>
            <li>
                <a href="view-user.php" class="nav-link">Mon espace</a>
            </li>
            <li class="mt-2 text-secondary small">
                Connecté : <?= htmlspecialchars($user['name']) ?>
            </li>
            <li>
                <a href="logout.php" class="nav-link text-danger">Déconnexion</a>
            </li>
        </ul>
    </div>
</div>

<!-- ============================================================
     HERO IMAGE (OPTION 3 : OVERLAY SOMBRE)
============================================================ -->
<section class="text-white d-flex align-items-center mb-5"
    style="
        background:
        linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)),
        url('assets/img/hero-reservation.jpg');
        background-size: cover;
        background-position: center;
        min-height: 300px;
    ">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">
            Bienvenue <?= htmlspecialchars($user['name']) ?> 👋
        </h1>
        <p class="lead mb-0">
            Réservez votre table en toute simplicité chez <strong>EasyFood</strong>
        </p>
    </div>
</section>

<div class="container py-4">

    <!-- ============================================================
         MESSAGES
    ============================================================ -->
    <?php if (!empty($_GET['reservation'])): ?>
        <div class="alert alert-success text-center mb-4">
            ✅ Réservation envoyée avec succès !
        </div>
    <?php endif; ?>

    <?php if ($errorMsg): ?>
        <div class="alert alert-danger text-center mb-4">
            <?= htmlspecialchars($errorMsg) ?>
        </div>
    <?php endif; ?>

    <!-- ============================================================
         CARTE INTRODUCTION
    ============================================================ -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-4">
                    <i class="bi bi-calendar-heart fs-1 text-primary"></i>
                    <h5 class="mt-3">Prêt à réserver ?</h5>
                    <p class="text-muted mb-0">
                        Choisissez votre date, votre heure et le nombre de personnes.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================
         FORMULAIRE DE RÉSERVATION
    ============================================================ -->
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">

            <form method="post" class="card shadow-sm p-4 border-0">

                <h4 class="mb-4 text-center">
                    📅 Nouvelle réservation
                </h4>

                <!-- Nom -->
                <div class="mb-3">
                    <label class="form-label">Nom complet</label>
                    <input type="text" name="name" class="form-control <?= !empty($fieldErrors['name']) ? 'is-invalid' : '' ?>" 
                           value="<?= htmlspecialchars($_POST['name'] ?? $user['name'] ?? '') ?>" required>
                    <?php if (!empty($fieldErrors['name'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($fieldErrors['name']) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Contact -->
                <div class="mb-4">
                    <label class="form-label">Contact (email ou téléphone)</label>
                    <input type="text" name="contact" class="form-control <?= !empty($fieldErrors['contact']) ? 'is-invalid' : '' ?>" 
                           value="<?= htmlspecialchars($_POST['contact'] ?? '') ?>" required
                           placeholder="votre@email.com ou 06 XX XX XX XX">
                    <?php if (!empty($fieldErrors['contact'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($fieldErrors['contact']) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Détails -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">👥 Personnes</label>
                        <input type="number" name="guests" min="1" class="form-control <?= !empty($fieldErrors['guests']) ? 'is-invalid' : '' ?>" 
                               value="<?= htmlspecialchars($_POST['guests'] ?? '1') ?>" required>
                        <?php if (!empty($fieldErrors['guests'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($fieldErrors['guests']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">📆 Date</label>
                        <input type="date" name="date" class="form-control <?= !empty($fieldErrors['date']) ? 'is-invalid' : '' ?>" 
                               value="<?= htmlspecialchars($_POST['date'] ?? '') ?>" min="<?= $minDate ?>" required>
                        <?php if (!empty($fieldErrors['date'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($fieldErrors['date']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">⏰ Heure</label>
                        <input type="time" name="time" class="form-control <?= !empty($fieldErrors['time']) ? 'is-invalid' : '' ?>" 
                               value="<?= htmlspecialchars($_POST['time'] ?? '') ?>" required>
                        <?php if (!empty($fieldErrors['time'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($fieldErrors['time']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Notes -->
                <div class="mb-4">
                    <label class="form-label">📝 Notes (optionnel)</label>
                    <textarea name="notes"
                              class="form-control"
                              rows="3"
                              placeholder="Allergies, demande spéciale, etc."></textarea>
                </div>

                <!-- Bouton -->
                <button type="submit"
                        name="create_reservation"
                        class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-check-circle"></i>
                    Confirmer la réservation
                </button>

            </form>

        </div>
    </div>

</div>

<?php include __DIR__ . '/partials/_libjs.php'; ?>
</body>
</html>