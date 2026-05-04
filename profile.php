<?php
require_once __DIR__ . '/app/config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$msg = '';
$msgSuccess = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = trim($_POST['name'] ?? '');

        if (strlen($name) < 2) {
            $msg = "Le nom doit contenir au moins 2 caractères.";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name = :name WHERE id = :id");
            $stmt->execute([':name' => $name, ':id' => $user['id']]);

            $_SESSION['user']['name'] = $name;
            $msgSuccess = "Profil mis à jour avec succès!";
        }
    }

    if (isset($_POST['update_password'])) {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $msg = "Tous les champs sont obligatoires.";
        } elseif (strlen($newPassword) < 6) {
            $msg = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
        } elseif ($newPassword !== $confirmPassword) {
            $msg = "Les mots de passe ne correspondent pas.";
        } else {
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = :id");
            $stmt->execute([':id' => $user['id']]);
            $dbUser = $stmt->fetch();

            if (!password_verify($currentPassword, $dbUser['password'])) {
                $msg = "Mot de passe actuel incorrect.";
            } else {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = :password WHERE id = :id");
                $stmt->execute([':password' => $hash, ':id' => $user['id']]);
                $msgSuccess = "Mot de passe modifié avec succès!";
            }
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $user['id']]);
$userData = $stmt->fetch();

$userEmail = $userData['email'] ?? '';

$reservations = json_decode(file_get_contents(__DIR__ . '/storage/reservations.json'), true);
$myReservations = array_filter($reservations, fn($r) => 
    stripos($r['contact'] ?? '', $userEmail) !== false
);

usort($myReservations, function($a, $b) {
    return strcmp($b['date'] . $b['time'], $a['date'] . $a['time']);
});
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Mon profil - EasyFood</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>
    <style>
        .profile-header {
            background: linear-gradient(135deg, #e63946, #1d3557);
        }
    </style>
</head>
<body class="bg-light">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<div class="profile-header text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-4 fw-bold">
                    <i class="bi bi-person-circle"></i> Mon profil
                </h1>
                <p class="lead mb-0">
                    Gérez vos informations personnelles
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <span class="badge bg-warning fs-6">
                    <?= htmlspecialchars($user['role'] === 'admin' ? 'Administrateur' : 'Client') ?>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">

    <?php if ($msg): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <?php if ($msgSuccess): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i> <?= htmlspecialchars($msgSuccess) ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-person-lines-fill"></i> Informations personnelles
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="update_profile" value="1">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nom complet</label>
                                <input type="text" name="name" class="form-control"
                                       value="<?= htmlspecialchars($userData['name']) ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" readonly
                                       value="<?= htmlspecialchars($userData['email']) ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-4">
                            <i class="bi bi-save"></i> Enregistrer
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-key-fill"></i> Changer le mot de passe
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="update_password" value="1">

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Mot de passe actuel</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nouveau mot de passe</label>
                                <input type="password" name="new_password" class="form-control" minlength="6" required>
                                <small class="text-muted">Minimum 6 caractères</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Confirmer le mot de passe</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning mt-4">
                            <i class="bi bi-lock"></i> Modifier le mot de passe
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle"></i> Mon compte
                    </h5>
                </div>
                <div class="card-body text-center">
                    <i class="bi bi-person-circle text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3"><?= htmlspecialchars($userData['name']) ?></h5>
                    <p class="text-muted"><?= htmlspecialchars($userData['email']) ?></p>
                    <a href="view-user.php" class="btn btn-outline-primary btn-sm w-100 mt-2">
                        Faire une réservation
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-check"></i> Mes réservations
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($myReservations)): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-calendar-x" style="font-size: 2rem;"></i>
                            <p class="mb-0 mt-2">Aucune réservation</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Heure</th>
                                        <th>Personnes</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($myReservations as $r): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($r['date']) ?></td>
                                            <td><?= htmlspecialchars($r['time']) ?></td>
                                            <td><?= (int)$r['guests'] ?></td>
                                            <td>
                                                <span class="badge bg-<?= 
                                                    ($r['status'] ?? 'pending') === 'confirmed' ? 'success' : 
                                                    (($r['status'] ?? 'pending') === 'cancelled' ? 'danger' : 'warning')
                                                ?>">
                                                    <?= htmlspecialchars($r['status'] ?? 'pending') ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/_footer.php'; ?>

<?php include __DIR__ . '/partials/_libjs.php'; ?>
</body>
</html>