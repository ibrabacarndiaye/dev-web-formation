<!DOCTYPE html>
<html lang="fr">
<head>
    <title>EasyFood Reservation - Administration</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>
</head>
<body>

<?php 
// NAVBAR
include __DIR__ . '/partials/_navbar.php';

// Contrôleur réservation
require_once __DIR__ . '/app/controllers/ReservationController.php';

// Message principal
$msg = null;
$msgType = 'info';

/* ============================================================
   GESTION DES RÉSERVATIONS (inchangé)
============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $result = ReservationController::handleCreate();
    if (($result['ok'] ?? false) === true) {
        $id = (int)$result['data']['id'];
        $msg = "Réservation #{$id} créée avec succès.";
        $msgType = 'success';
    } else {
        $msg = "Impossible de créer la réservation.";
        if (!empty($result['errors'])) {
            $msg .= ' ' . implode(' ', array_map('strval', $result['errors']));
        }
        $msgType = 'danger';
    }
}

// Changer statut / supprimer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id']) && $_POST['action'] !== 'create') {

    $id = (int)$_POST['id'];
    $action = $_POST['action'];

    if ($action === 'status' && isset($_POST['value'])) {
        $newStatus = $_POST['value'];
        $updated = ReservationController::updateStatus($id, $newStatus);
        if ($updated) { 
            $msg = "Statut de la réservation #{$id} mis à jour."; 
            $msgType = 'success'; 
        } else {
            $msg = "Impossible de mettre à jour la réservation #{$id}.";
            $msgType = 'danger';
        }
    }

    if ($action === 'delete') {
        $deleted = ReservationController::delete($id);
        if ($deleted) { 
            $msg = "Réservation #{$id} supprimée."; 
            $msgType = 'success'; 
        } else {
            $msg = "Impossible de supprimer la réservation #{$id}.";
            $msgType = 'danger';
        }
    }
}

// Filtrage
$status = $_GET['status'] ?? 'all';
if (!in_array($status, ['all','pending','confirmed','cancelled'], true)) $status = 'all';

$q = trim($_GET['q'] ?? '');

$list = ReservationController::list($status);

if ($q !== '') {
    $needle = mb_strtolower($q);
    $list = array_values(array_filter($list, function($r) use ($needle) {
        $blob = mb_strtolower(($r['name'] ?? '').' '.($r['contact'] ?? '').' '.($r['date'] ?? '').' '.($r['time'] ?? '').' '.($r['notes'] ?? ''));
        return strpos($blob, $needle) !== false;
    }));
}

$all = ReservationController::list('all');

$counts = [
    'total'     => count($all),
    'pending'   => count(array_filter($all, fn($r)=>($r['status']??'pending')==='pending')),
    'confirmed' => count(array_filter($all, fn($r)=>($r['status']??'pending')==='confirmed')),
    'cancelled' => count(array_filter($all, fn($r)=>($r['status']??'pending')==='cancelled')),
];

// Helpers
function fr_status_label($status) {
    return $status==='confirmed'?'Confirmée':($status==='cancelled'?'Annulée':'En attente');
}
function badge_class($status) {
    return $status==='confirmed'?'statut-confirmee':($status==='cancelled'?'statut-annulee':'statut-attente');
}
function puce_class($status) {
    return $status==='confirmed'?'puce-success':($status==='cancelled'?'puce-danger':'puce-warning');
}


/* ============================================================
   GESTION DU MENU — AJOUT AVEC UPLOAD D’IMAGE
============================================================ */
require_once __DIR__ . "/lib/menu-store.php";

$menuFormReceived = false;
$menuSaved = false;
$menuErrors = [];
$menuFormData = [];

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["scope"] ?? "") === "menu_create") {

    $menuFormReceived = true;

    // Champs reçus
    $name        = trim($_POST["name"]        ?? "");
    $category    = trim($_POST["category"]    ?? "");
    $price       = trim($_POST["price"]       ?? "");
    $description = trim($_POST["description"] ?? "");
    $active      = isset($_POST["active"]);

    // Validation
    if ($name === "")       $menuErrors["name"] = "Le nom est obligatoire.";
    if ($category === "")   $menuErrors["category"] = "La catégorie est obligatoire.";

    $priceCheck = str_replace(",", ".", $price);
    if ($price === "" || !is_numeric($priceCheck)) {
        $menuErrors["price"] = "Prix invalide.";
    }

    // UPLOAD IMAGE
    $imagePath = "";
    if (!empty($_FILES['imageFile']['name'])) {
        
        $targetDir = __DIR__ . "/assets/img/menu/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES["imageFile"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["imageFile"]["tmp_name"], $targetFile)) {
            $imagePath = "assets/img/menu/" . $fileName;
        } else {
            $menuErrors["image"] = "Erreur lors de l'upload.";
        }
    }

    // Sauver si pas d’erreur
    if (empty($menuErrors)) {

        $items = menu_load();

        $items[] = [
            "id"          => menu_next_id($items),
            "name"        => $name,
            "category"    => $category,
            "price"       => (float)$priceCheck,
            "image"       => $imagePath,  // chemin uploadé
            "description" => $description,
            "active"      => $active,
            "created_at"  => date("c"),
            "updated_at"  => date("c")
        ];

        if (menu_save($items)) {
            $menuSaved = true;
            $menuFormData = [];
        }
    }

    // Pour réafficher en cas d’erreur
    $menuFormData = compact("name","category","price","description","active");
}


/* ============================================================
   GESTION DU MENU — EDIT / DELETE / TOGGLE
============================================================ */

$menuItems = menu_load();

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["scope"] ?? "") === "menu_action") {

    $action = $_POST["action"] ?? "";
    $id     = (int)($_POST["id"] ?? 0);

    // DELETE
    if ($action === "delete") {
        $menuItems = array_values(array_filter($menuItems, fn($p)=>$p["id"]!==$id));
        menu_save($menuItems);
        $menuMessage = "Plat supprimé.";
    }

    // TOGGLE
    if ($action === "toggle") {
        foreach ($menuItems as &$item) {
            if ($item["id"] === $id) {
                $item["active"] = !$item["active"];
                $item["updated_at"] = date("c");
            }
        }
        menu_save($menuItems);
        $menuMessage = "Statut modifié.";
    }

    // UPDATE
    if ($action === "update") {

        $name        = trim($_POST["name"] ?? "");
        $category    = trim($_POST["category"] ?? "");
        $price       = trim($_POST["price"] ?? "");
        $image       = trim($_POST["image"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $active      = isset($_POST["active"]);

        foreach ($menuItems as &$item) {
            if ($item["id"] === $id) {
                $item["name"]        = $name;
                $item["category"]    = $category;
                $item["price"]       = (float)$price;
                $item["image"]       = $image;
                $item["description"] = $description;
                $item["active"]      = $active;
                $item["updated_at"]  = date("c");
            }
        }

        menu_save($menuItems);
        $menuMessage = "Plat modifié ✔️";
    }
}

?>

<!-- ============================================================
     HTML ADMIN + TABLE + FORMULAIRE
============================================================ -->

<header id="entete-admin" class="bg-light py-3 border-bottom">
    <div class="container d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0">Gestion des réservations & du menu</h1>
    </div>
</header>

<main class="container my-4">

    <?php if ($msg): ?>
    <div class="alert alert-<?= $msgType ?>"><?= $msg ?></div>
    <?php endif; ?>

    <?php if (!empty($menuSaved)): ?>
        <div class="alert alert-success">Plat enregistré avec succès ✔️</div>
    <?php endif; ?>

    <?php if (!empty($menuErrors)): ?>
        <div class="alert alert-danger">Erreur dans le formulaire :</div>
        <pre><?php print_r($menuErrors); ?></pre>
    <?php endif; ?>

    <!-- TON TABLEAU DE RÉSERVATIONS (inchangé) -->
    <!-- ... PAS TOUCHÉ ... -->

    <!-- =====================================================
         AJOUT D’UN PLAT (NOUVELLE VERSION AVEC UPLOAD)
    ===================================================== -->

    <section id="section-menu" class="mt-5">
        <h2 class="h4 mb-3"><i class="bi bi-plus-circle"></i> Ajouter un plat</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="post" action="" enctype="multipart/form-data">
                    <input type="hidden" name="scope" value="menu_create">

                    <div class="mb-3">
                        <label class="form-label">Nom du plat</label>
                        <input type="text" name="name" 
                               class="form-control"
                               value="<?= $menuFormData['name'] ?? '' ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catégorie</label>
                        <input type="text" name="category"
                               class="form-control"
                               value="<?= $menuFormData['category'] ?? '' ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prix</label>
                        <input type="text" name="price"
                               class="form-control"
                               value="<?= $menuFormData['price'] ?? '' ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image (Upload)</label>
                        <input type="file" name="imageFile" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                                  class="form-control"><?= $menuFormData['description'] ?? '' ?></textarea>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="active" class="form-check-input"
                               <?= !empty($menuFormData['active']) ? 'checked' : '' ?>>
                        <label class="form-check-label">Afficher sur le site</label>
                    </div>

                    <button class="btn btn-primary">
                        <i class="bi bi-save"></i> Ajouter
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- =====================================================
         AFFICHAGE DES PLATS
    ===================================================== -->

    <section class="mt-5">
        <h2 class="h4 mb-3"><i class="bi bi-card-list"></i> Plats enregistrés</h2>

        <?php if (empty($menuItems)): ?>
            <p class="text-muted">Aucun plat enregistré.</p>
        <?php else: ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Image</th>
                        <th>Actif</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($menuItems as $item): ?>
                <tr>
                    <td><?= $item['id'] ?></td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= htmlspecialchars($item['category']) ?></td>
                    <td><?= number_format($item['price'],2,',',' ') ?> $</td>
                    <td>
                        <?php if (!empty($item['image'])): ?>
                            <img src="<?= htmlspecialchars($item['image']) ?>"
                                style="width:60px; height:40px; object-fit:cover;">
                        <?php endif; ?>
                    </td>
                    <td><?= $item['active'] ? '✔️' : '❌' ?></td>

                    <td class="text-end">

                        <!-- Toggle -->
                        <form method="post" class="d-inline">
                            <input type="hidden" name="scope" value="menu_action">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <button class="btn btn-warning btn-sm"><i class="bi bi-eye-slash"></i></button>
                        </form>

                        <!-- Delete -->
                        <form method="post" class="d-inline"
                              onsubmit="return confirm('Supprimer ce plat ?')">
                            <input type="hidden" name="scope" value="menu_action">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>

                        <!-- Edit -->
                        <button class="btn btn-info btn-sm"
                                data-bs-toggle="collapse"
                                data-bs-target="#edit-<?= $item['id'] ?>">
                            <i class="bi bi-pencil"></i>
                        </button>

                    </td>
                </tr>

                <!-- FORMULAIRE EDIT -->
                <tr class="collapse" id="edit-<?= $item['id'] ?>">
                    <td colspan="7">
                        <form method="post" class="p-3 bg-light border rounded">
                            <input type="hidden" name="scope" value="menu_action">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label>Nom</label>
                                    <input type="text" class="form-control"
                                           name="name"
                                           value="<?= htmlspecialchars($item['name']) ?>" required>
                                </div>

                                <div class="col-md-4">
                                    <label>Catégorie</label>
                                    <input type="text" class="form-control"
                                           name="category"
                                           value="<?= htmlspecialchars($item['category']) ?>" required>
                                </div>

                                <div class="col-md-4">
                                    <label>Prix</label>
                                    <input type="text" class="form-control"
                                           name="price"
                                           value="<?= htmlspecialchars($item['price']) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label>Image (URL)</label>
                                    <input type="text" class="form-control"
                                           name="image"
                                           value="<?= htmlspecialchars($item['image'] ?? '') ?>">
                                </div>

                                <div class="col-md-2 d-flex align-items-center">
                                    <input type="checkbox" name="active"
                                           <?= $item['active'] ? 'checked' : '' ?>>
                                    <label class="ms-2">Actif</label>
                                </div>

                                <div class="col-12">
                                    <label>Description</label>
                                    <textarea class="form-control" rows="3"
                                              name="description"><?= htmlspecialchars($item['description'] ?? '') ?></textarea>
                                </div>

                                <div class="col-12 text-end">
                                    <button class="btn btn-success">
                                        <i class="bi bi-save"></i> Enregistrer
                                    </button>
                                </div>
                            </div>

                        </form>
                    </td>
                </tr>

                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php endif; ?>

    </section>

</main>

<?php include __DIR__ . '/partials/_libjs.php'; ?>
<?php include __DIR__ . '/partials/_footer.php'; ?>

</body>
</html>