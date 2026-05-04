<?php
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/lib/menu-upload.php';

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

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    $_SESSION['error'] = "Accès réservé aux administrateurs.";
    header("Location: index.php");
    exit;
}

require_once __DIR__ . '/app/controllers/ReservationController.php';
require_once __DIR__ . '/lib/menu-store.php';

$message = '';

if (isset($_POST['update_status'])) {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($id > 0 && in_array($status, ['pending', 'confirmed', 'cancelled'])) {
        ReservationController::updateStatus($id, $status);
        $message = '<div class="alert alert-success">Statut mis à jour !</div>';
    }
}

if (isset($_POST['delete_reservation'])) {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        ReservationController::delete($id);
        $message = '<div class="alert alert-success">Réservation supprimée !</div>';
    }
}

if (isset($_POST['add_dish'])) {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = str_replace(',', '.', trim($_POST['price'] ?? ''));
    $description = trim($_POST['description'] ?? '');

    $imagePath = menu_upload_image('image');

    if ($name && $category && is_numeric($price)) {
        $menu = menu_load();
        $menu[] = [
            'id' => menu_next_id($menu),
            'name' => $name,
            'category' => $category,
            'price' => round((float)$price, 2),
            'description' => $description,
            'image' => $imagePath,
            'active' => 1
        ];
        menu_save($menu);
        $message = '<div class="alert alert-success">Plat ajouté !</div>';
    }
}

if (isset($_POST['update_dish'])) {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = str_replace(',', '.', trim($_POST['price'] ?? ''));
    $description = trim($_POST['description'] ?? '');

    $newImage = menu_upload_image('image');

    if ($id > 0 && $name && is_numeric($price)) {
        $menu = menu_load();
        foreach ($menu as &$dish) {
            if ($dish['id'] === $id) {
                $dish['name'] = $name;
                $dish['category'] = $category;
                $dish['price'] = round((float)$price, 2);
                $dish['description'] = $description;
                if ($newImage) {
                    if (!empty($dish['image'])) {
                        menu_delete_image($dish['image']);
                    }
                    $dish['image'] = $newImage;
                }
                break;
            }
        }
        menu_save($menu);
        $message = '<div class="alert alert-success">Plat mis à jour !</div>';
    }
}

if (isset($_POST['delete_dish'])) {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $menu = menu_load();
        $menu = array_filter($menu, fn($dish) => $dish['id'] !== $id);
        menu_save(array_values($menu));
        $message = '<div class="alert alert-success">Plat supprimé !</div>';
    }
}

if (isset($_POST['toggle_dish'])) {
    $id = (int)($_POST['id'] ?? 0);
    $active = (int)($_POST['active'] ?? 0);
    if ($id > 0) {
        $menu = menu_load();
        foreach ($menu as &$dish) {
            if ($dish['id'] === $id) {
                $dish['active'] = $active ? 0 : 1;
                break;
            }
        }
        menu_save($menu);
        $message = '<div class="alert alert-success">Statut modifié !</div>';
    }
}

$search = $_GET['search'] ?? '';
$filterStatus = $_GET['status'] ?? '';
$filterDate = $_GET['date'] ?? '';

$reservations = ReservationController::getAll();

if ($search) {
    $reservations = array_filter($reservations, fn($r) => 
        stripos($r['name'], $search) !== false || 
        stripos($r['contact'], $search) !== false
    );
}

if ($filterStatus && $filterStatus !== 'all') {
    $reservations = array_filter($reservations, fn($r) => 
        ($r['status'] ?? 'pending') === $filterStatus
    );
}

if ($filterDate) {
    $reservations = array_filter($reservations, fn($r) => 
        ($r['date'] ?? '') === $filterDate
    );
}

$reservations = array_reverse($reservations);

$menu = menu_load();
$menu = array_values($menu);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Administration - EasyFood</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>

    <style>
        .admin-header {
            background: linear-gradient(135deg, #e63946, #1d3557);
        }
        
        /* Stats Cards */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        /* Modern Table */
        .modern-table {
            border: none;
        }
        .modern-table thead th {
            background: #1d3557;
            color: #fff;
            border: none;
            padding: 1rem;
            font-weight: 500;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .modern-table thead th:first-child {
            border-radius: 8px 0 0 0;
        }
        .modern-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }
        .modern-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.15s;
        }
        .modern-table tbody tr:hover {
            background: linear-gradient(90deg, #f8f9fa 0%, #fff 100%);
        }
        .modern-table tbody td {
            padding: 0.875rem 1rem;
            vertical-align: middle;
        }
        
        /* Status Badges */
        .status-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }
        .badge-confirmed {
            background: #d4edda;
            color: #155724;
        }
        .badge-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        /* Action Buttons */
        .action-btn {
            padding: 0.5rem 0.8rem;
            font-size: 0.85rem;
            border-radius: 6px;
        }
        
        /* Status Select in table */
        .status-select {
            padding: 0.4rem;
            font-size: 0.8rem;
            min-width: 100px;
        }
        
        /* Form Controls */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.75rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #e63946;
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.1);
        }
        
        /* Add Dish Card */
        .add-dish-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px dashed #dee2e6;
            border-radius: 12px;
            transition: all 0.2s;
        }
        .add-dish-card:hover {
            border-color: #e63946;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe9ec 100%);
        }
        
        /* Dishes Cards */
        .dish-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.2s;
        }
        .dish-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .dish-card img {
            height: 140px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<div class="admin-header text-white py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-1">
                    <i class="bi bi-speedometer2 me-2"></i>Administration
                </h1>
                <p class="mb-0 opacity-75">Gérez les réservations et le menu</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="d-inline-flex gap-3">
                    <div class="stat-card d-flex align-items-center">
                        <div class="stat-icon bg-warning bg-opacity-25 text-warning me-3">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold"><?= count(array_filter($reservations, fn($r) => ($r['status'] ?? 'pending') === 'pending')) ?></div>
                            <div class="small text-muted">En attente</div>
                        </div>
                    </div>
                    <div class="stat-card d-flex align-items-center">
                        <div class="stat-icon bg-success bg-opacity-25 text-success me-3">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold"><?= count(array_filter($reservations, fn($r) => ($r['status'] ?? '') === 'confirmed')) ?></div>
                            <div class="small text-muted">Confirmées</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">

    <?= $message ?>

    <ul class="nav nav-pills nav-fill mb-4 gap-2" id="adminTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill px-4" id="reservations-tab" data-bs-toggle="tab" data-bs-target="#reservations" type="button">
                <i class="bi bi-calendar-check me-2"></i>Réservations
                <span class="badge bg-light text-dark ms-1"><?= count(array_filter($reservations, fn($r) => ($r['status'] ?? 'pending') === 'pending')) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4" id="menu-tab" data-bs-toggle="tab" data-bs-target="#menu" type="button">
                <i class="bi bi-utensils me-2"></i>Menu
            </button>
        </li>
    </ul>

    <div class="tab-content" id="adminTabsContent">

        <div class="tab-pane fade show active" id="reservations" role="tabpanel">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                                <input type="text" id="searchInput" class="form-control" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select id="statusFilter" class="form-select" onchange="applyFilter()">
                                <option value="all">Tous les statuts</option>
                                <option value="pending" <?= $filterStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="confirmed" <?= $filterStatus === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                <option value="cancelled" <?= $filterStatus === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="date" id="dateFilter" class="form-control" onchange="applyFilter()" value="<?= htmlspecialchars($filterDate) ?>">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-outline-primary w-100" onclick="applyFilter()">
                                <i class="bi bi-search"></i> Filtrer
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover modern-table" id="reservationsTable">
                            <thead class="small">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Contact</th>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Personnes</th>
                                    <th>Notes</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($reservations)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">
                                            Aucune réservation
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($reservations as $r): ?>
                                        <tr>
                                            <td><?= $r['id'] ?></td>
                                            <td><?= htmlspecialchars($r['name']) ?></td>
                                            <td><?= htmlspecialchars($r['contact']) ?></td>
                                            <td><?= htmlspecialchars($r['date']) ?></td>
                                            <td><?= htmlspecialchars($r['time']) ?></td>
                                            <td><?= $r['guests'] ?></td>
                                            <td>
                                                <?php if (!empty($r['notes'])): ?>
                                                    <button class="btn btn-sm btn-outline-info" onclick="viewNotes(<?= $r['id'] ?>, '<?= htmlspecialchars(addslashes($r['name'])) ?>', '<?= htmlspecialchars(addslashes($r['notes'])) ?>')">
                                                        <i class="bi bi-chat-left-text"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="status-badge badge-<?= $r['status'] ?>">
                                                    <?= htmlspecialchars($r['status']) ?>
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center gap-2">
                                                    <form method="post" class="d-inline">
                                                        <input type="hidden" name="update_status" value="1">
                                                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                                        <select name="status" class="form-select form-select-sm status-select" onchange="this.form.submit()">
                                                            <option value="pending" <?= ($r['status'] ?? 'pending') === 'pending' ? 'selected' : '' ?>>Pending</option>
                                                            <option value="confirmed" <?= ($r['status'] ?? '') === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                                            <option value="cancelled" <?= ($r['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                                        </select>
                                                    </form>

                                                    <form method="post" class="d-inline" onsubmit="return confirm('Supprimer cette réservation ?')">
                                                        <input type="hidden" name="delete_reservation" value="1">
                                                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <div class="tab-pane fade" id="menu" role="tabpanel">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Ajouter un plat</h5>
                </div>
                <div class="card-body">
                    <form method="post" class="row g-3" enctype="multipart/form-data">
                        <input type="hidden" name="add_dish" value="1">
                        <div class="col-md-3">
                            <label class="form-label">Nom du plat</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Catégorie</label>
                            <input type="text" name="category" class="form-control" list="categoryList" placeholder="Tapez ou sélectionnez..." required>
                            <datalist id="categoryList">
                                <option value="Entrées">
                                <option value="Pizzas">
                                <option value="Burgers">
                                <option value="Plats">
                                <option value="Desserts">
                                <option value="Boissons">
                            </datalist>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Prix ($)</label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-save"></i> Ajouter
                            </button>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Description du plat..."></textarea>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="bi bi-list"></i> Liste des plats</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover modern-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Catégorie</th>
                                    <th>Prix</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($menu as $dish): ?>
                                    <tr>
                                        <td><?= $dish['id'] ?></td>
                                        <td><?= htmlspecialchars($dish['name']) ?></td>
                                        <td><?= htmlspecialchars($dish['category']) ?></td>
                                        <td><?= number_format($dish['price'], 2) ?> $</td>
                                        <td>
                                            <span class="badge bg-<?= ($dish['active'] ?? 1) ? 'success' : 'secondary' ?>">
                                                <?= ($dish['active'] ?? 1) ? 'Actif' : 'Inactif' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editDish(<?= $dish['id'] ?>, '<?= htmlspecialchars(addslashes($dish['name'])) ?>', '<?= htmlspecialchars(addslashes($dish['category'])) ?>', <?= $dish['price'] ?>, '<?= htmlspecialchars(addslashes($dish['description'] ?? '')) ?>')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="toggle_dish" value="1">
                                                <input type="hidden" name="id" value="<?= $dish['id'] ?>">
                                                <input type="hidden" name="active" value="<?= $dish['active'] ?? 1 ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-<?= ($dish['active'] ?? 1) ? 'warning' : 'success' ?>">
                                                    <i class="bi bi-toggle-<?= ($dish['active'] ?? 1) ? 'on' : 'off' ?>"></i>
                                                </button>
                                            </form>
                                            <form method="post" class="d-inline" onsubmit="return confirm('Supprimer ce plat ?')">
                                                <input type="hidden" name="delete_dish" value="1">
                                                <input type="hidden" name="id" value="<?= $dish['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/_footer.php'; ?>

<!-- Modal View Notes -->
<div class="modal fade" id="viewNotesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Notes - <span id="notesReservationName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="notesContent" class="mb-0 text-muted"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Dish -->
<div class="modal fade" id="editDishModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="update_dish" value="1">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier le plat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nom du plat</label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catégorie</label>
                        <input type="text" name="category" id="editCategory" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prix ($)</label>
                        <input type="number" name="price" id="editPrice" class="form-control" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image (laisser vide pour garder actuelle)</label>
                        <input type="file" name="image" id="editImage" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="editDescription" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function applyFilter() {
    const params = new URLSearchParams();
    const search = document.getElementById('searchInput').value;
    const status = document.getElementById('statusFilter').value;
    const date = document.getElementById('dateFilter').value;

    if (search) params.set('search', search);
    if (status && status !== 'all') params.set('status', status);
    if (date) params.set('date', date);

    window.location.href = 'view-admin.php' + (params.toString() ? '?' + params.toString() : '');
}

document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') applyFilter();
});

function viewNotes(id, name, notes) {
    document.getElementById('notesReservationName').textContent = name;
    document.getElementById('notesContent').textContent = notes || 'Aucune note';
    new bootstrap.Modal(document.getElementById('viewNotesModal')).show();
}

function editDish(id, name, category, price, description) {
    document.getElementById('editId').value = id;
    document.getElementById('editName').value = name;
    document.getElementById('editCategory').value = category;
    document.getElementById('editPrice').value = price;
    document.getElementById('editDescription').value = description || '';
    document.getElementById('editImage').value = '';
    new bootstrap.Modal(document.getElementById('editDishModal')).show();
}
</script>

<?php include __DIR__ . '/partials/_libjs.php'; ?>
</body>
</html>