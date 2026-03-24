<?php
// Charge la logique des réservations
require_once __DIR__ . '/app/controllers/ReservationController.php';

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // On tente d'enregistrer la réservation
    $result = ReservationController::handleCreate();

    // Si OK → on renvoie vers la page avec un message de succès
    if ($result['ok']) {
        header("Location: view-user.php?success=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Réservation - EasyFood</title>

    <!-- CSS, Bootstrap… -->
    <?php include __DIR__ . '/partials/_head.php'; ?>
</head>

<body>

<!-- Navigation principale -->
<?php include __DIR__ . '/partials/_navbar.php'; ?>




<section class="container py-4">
    <h1 class="h3 mb-4">Réservation</h1>

    <!-- Message succès après enregistrement -->
    <?php if (!empty($_GET['success'])): ?>
        <div class="alert alert-success">✅ Réservation envoyée !</div>
    <?php endif; ?>

    <!-- Formulaire qui envoie les données à ce même fichier -->
    <form method="post" action="">
        <input type="hidden" name="action" value="create"> <!-- Indique l'action -->

        <div class="mb-3">
            <label>Nom complet</label>
            <input type="text" name="name" class="form-control" required> <!-- Nom -->
        </div>

        <div class="mb-3">
            <label>Contact</label>
            <input type="text" name="contact" class="form-control" required> <!-- Email ou téléphone -->
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <label>Personnes</label>
                <input type="number" name="guests" min="1" class="form-control" required> <!-- Nb personnes -->
            </div>

            <div class="col-md-4">
                <label>Date</label>
                <input type="date" name="date" class="form-control" required> <!-- Date -->
            </div>

            <div class="col-md-4">
                <label>Heure</label>
                <input type="time" name="time" class="form-control" required> <!-- Heure -->
            </div>
        </div>

        <div class="mb-3 mt-3">
            <label>Notes</label>
            <textarea name="notes" class="form-control"></textarea> <!-- Commentaire -->
        </div>

        <button class="btn btn-primary">
            <i class="bi bi-calendar-check"></i> Réserver
        </button>
    </form>
</section>

<?php include __DIR__ . '/partials/_footer.php'; ?>
<?php include __DIR__ . '/partials/_libjs.php'; ?>

</body>
</html>