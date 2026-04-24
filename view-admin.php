<?php
// ============================================================
// PROTECTION : admin obligatoire
// ============================================================
require_once __DIR__ . '/app/helpers/auth.php';
requireAdmin();

require_once __DIR__ . '/app/controllers/ReservationController.php';
require_once __DIR__ . '/lib/menu-store.php';

// ============================================================
// ACTIONS
// ============================================================
$message = '';

// Mettre à jour statut
if (isset($_POST['update_status'])) {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($id > 0 && in_array($status, ['pending', 'confirmed', 'cancelled'])) {
        ReservationController::updateStatus($id, $status);
        $message = '<div class="alert alert-success">Statut mis à jour !</div>';
    }
}

// Supprimer réservation
if (isset($_POST['delete_reservation'])) {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        ReservationController::delete($id);
        $message = '<div class="alert alert-success">Réservation supprimée !</div>';
    }
}

// Ajouter plat au menu
if (isset($_POST['add_dish'])) {
    list($ok, $errors, $clean) = menu_validate($_POST);
    if ($ok) {
        $menu = menu_load();
        $clean['id'] = menu_next_id($menu);
        $menu[] = $clean;
        menu_save($menu);
        $message = '<div class="alert alert-success">Plat ajouté !</div>';
    }
}

// Supprimer plat
if (isset($_POST['delete_dish'])) {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $menu = menu_load();
        $menu = array_values(array_filter($menu, fn($m) => ($m['id'] ?? 0) !== $id));
        menu_save($menu);
        $message = '<div class="alert alert-success">Plat supprimé !</div>';
    }
}

// Basculer actif/inactif
if (isset($_POST['toggle_dish'])) {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $menu = menu_load();
        foreach ($menu as &$m) {
            if (($m['id'] ?? 0) === $id) {
                $m['active'] = !($m['active'] ?? false);
                break;
            }
        }
        unset($m);
        menu_save($menu);
    }
}

// ============================================================
// FILTRES & RECHERCHE
// ============================================================
$search = trim($_GET['search'] ?? '');
$filterStatus = $_GET['status'] ?? '';
$filterDate = trim($_GET['date'] ?? '');

$allReservations = ReservationController::list();

$filtered = array_filter($allReservations, function($r) use ($search, $filterStatus, $filterDate) {
    if ($filterStatus && ($r['status'] ?? '') !== $filterStatus) return false;
    if ($filterDate && ($r['date'] ?? '') !== $filterDate) return false;
    if ($search) {
        $s = strtolower($search);
        $nameMatch = stripos($r['name'] ?? '', $search) !== false;
        $contactMatch = stripos($r['contact'] ?? '', $search) !== false;
        if (!$nameMatch && !$contactMatch) return false;
    }
    return true;
});

$reservations = array_values($filtered);

// Stats
$totalResa = count($allReservations);
$confirmedCount = count(array_filter($allReservations, fn($r) => ($r['status'] ?? '') === 'confirmed'));
$pendingCount = count(array_filter($allReservations, fn($r) => ($r['status'] ?? '') === 'pending'));

$menuItems = menu_load();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Administration - EasyFood</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>
    <style>
        .stat-card {
            border-radius: .75rem;
            padding: 1.5rem;
        }
        .badge-status {
            font-size: .75rem;
            padding: .35em .65em;
        }
        .table-actions form {
            display: inline;
        }
    </style>
</head>
<body class="bg-light">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<!-- ============================================================
     HERO
============================================================ -->
<section class="text-white py-4 mb-4" style="background: linear-gradient(135deg, #e63946, #1d3557);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="fw-bold mb-1">🛠 Tableau de bord</h1>
                <p class="mb-0 opacity-75">Gérez vos réservations et votre menu</p>
            </div>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-house"></i> Accueil
                </a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container pb-5">

    <?= $message ?>

    <!-- ============================================================
         STATS
    ============================================================ -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card bg-white border-0 shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-calendar-check text-danger fs-4"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold"><?= $totalResa ?></h3>
                        <small class="text-muted">Réservations</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-white border-0 shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-check-circle text-success fs-4"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold"><?= $confirmedCount ?></h3>
                        <small class="text-muted">Confirmées</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-white border-0 shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="bi bi-hourglass-split text-warning fs-4"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold"><?= $pendingCount ?></h3>
                        <small class="text-muted">En attente</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================
         FILTRE RÉSERVATIONS
    ============================================================ -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-search me-2"></i>Rechercher
            </h5>
        </div>
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Nom ou contact..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="pending" <?= $filterStatus === 'pending' ? 'selected' : '' ?>>En attente</option>
                        <option value="confirmed" <?= $filterStatus === 'confirmed' ? 'selected' : '' ?>>Confirmée</option>
                        <option value="cancelled" <?= $filterStatus === 'cancelled' ? 'selected' : '' ?>>Annulée</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($filterDate) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-filter"></i> Filtrer
                    </button>
                </div>
            </form>
            <?php if ($search || $filterStatus || $filterDate): ?>
                <div class="mt-2">
                    <a href="view-admin.php" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x-circle"></i> Effacer les filtres
                    </a>
                    <span class="text-muted ms-2"><?= count($reservations) ?> résultat(s)</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ============================================================
         TABLEAU RÉSERVATIONS
    ============================================================ -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-list-ul me-2"></i>Réservations (<?= count($reservations) ?>)
            </h5>
        </div>
        <div class="card-body p-0">
            <?php if (empty($reservations)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Aucune réservation trouvée
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Nom</th>
                                <th>Contact</th>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Personnes</th>
                                <th>Statut</th>
                                <th class="pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $r): ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?= $r['id'] ?? '-' ?></td>
                                    <td><?= htmlspecialchars($r['name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['contact'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['date'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['time'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['guests'] ?? '') ?></td>
                                    <td>
                                        <?php
                                        $status = $r['status'] ?? 'pending';
                                        $badgeClass = match($status) {
                                            'confirmed' => 'bg-success',
                                            'cancelled' => 'bg-danger',
                                            default => 'bg-warning text-dark'
                                        };
                                        $statusLabel = match($status) {
                                            'confirmed' => 'Confirmée',
                                            'cancelled' => 'Annulée',
                                            default => 'En attente'
                                        };
                                        ?>
                                        <form method="post" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $r['id'] ?? 0 ?>">
                                            <select name="status" class="form-select form-select-sm" 
                                                    onchange="this.form.submit()" style="width: auto;">
                                                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>En attente</option>
                                                <option value="confirmed" <?= $status === 'confirmed' ? 'selected' : '' ?>>Confirmée</option>
                                                <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Annulée</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </td>
                                    <td class="pe-4">
                                        <?php if (!empty($r['notes'])): ?>
                                            <span class="text-muted small" title="<?= htmlspecialchars($r['notes']) ?>">
                                                <i class="bi bi-chat-left-text"></i>
                                            </span>
                                        <?php endif; ?>
                                        <form method="post" class="d-inline ms-2" 
                                              onsubmit="return confirm('Supprimer cette réservation ?')">
                                            <input type="hidden" name="id" value="<?= $r['id'] ?? 0 ?>">
                                            <button type="submit" name="delete_reservation" 
                                                    class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ============================================================
         GESTION DU MENU
    ============================================================ -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-plus-circle me-2"></i>Ajouter un plat
            </h5>
        </div>
        <div class="card-body">
            <form method="post" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nom du plat *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Catégorie *</label>
                    <select name="category" class="form-select" required>
                        <option value="Entrées">Entrées</option>
                        <option value="Plats">Plats</option>
                        <option value="Desserts">Desserts</option>
                        <option value="Boissons">Boissons</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Prix ($) *</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Image (URL)</label>
                    <input type="url" name="image" class="form-control" placeholder="https://...">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="active" id="active" class="form-check-input" checked>
                        <label for="active" class="form-check-label">Actif (visible sur le site)</label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" name="add_dish" class="btn btn-danger">
                        <i class="bi bi-plus-lg"></i> Ajouter le plat
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================
         LISTE DES PLATS
    ============================================================ -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-utensils me-2"></i>Menu (<?= count($menuItems) ?>)
            </h5>
        </div>
        <div class="card-body p-0">
            <?php if (empty($menuItems)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-egg-fried fs-1 d-block mb-2"></i>
                    Aucun plat dans le menu
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Image</th>
                                <th>Nom</th>
                                <th>Catégorie</th>
                                <th>Prix</th>
                                <th>Statut</th>
                                <th class="pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menuItems as $m): ?>
                                <tr class="<?= empty($m['active']) ? 'table-secondary opacity-50' : '' ?>">
                                    <td class="ps-4">
                                        <?php if (!empty($m['image'])): ?>
                                            <img src="<?= htmlspecialchars($m['image']) ?>" 
                                                 alt="" width="50" height="50" 
                                                 style="object-fit: cover; border-radius: .375rem;">
                                        <?php else: ?>
                                            <div class="bg-secondary rounded" style="width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                                                <i class="bi bi-image text-white"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($m['name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($m['category'] ?? '') ?></td>
                                    <td><?= number_format($m['price'] ?? 0, 2, ',', ' ') ?> $</td>
                                    <td>
                                        <form method="post" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $m['id'] ?? 0 ?>">
                                            <button type="submit" name="toggle_dish" class="btn btn-sm <?= !empty($m['active']) ? 'btn-success' : 'btn-secondary' ?>">
                                                <?= !empty($m['active']) ? '<i class="bi bi-check-lg"></i> Actif' : '<i class="bi bi-slash-lg"></i> Inactif' ?>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="pe-4">
                                        <form method="post" 
                                              onsubmit="return confirm('Supprimer ce plat ?')">
                                            <input type="hidden" name="id" value="<?= $m['id'] ?? 0 ?>">
                                            <button type="submit" name="delete_dish" 
                                                    class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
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

<?php include __DIR__ . '/partials/_footer.php'; ?>
</body>
</html>