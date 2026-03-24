<?php
require_once __DIR__ . '/app/controllers/ReservationController.php';
require_once __DIR__ . "/lib/menu-store.php";

$msg = null;
$msgType = 'info';

/* ============================================================
   RESERVATIONS — CREATE
============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $result = ReservationController::handleCreate();

    if (($result['ok'] ?? false) === true) {
        $id = (int)$result['data']['id'];
        $msg = "Réservation #{$id} créée avec succès.";
        $msgType = 'success';
    } else {
        $msg = "Impossible de créer la réservation.";
        $msgType = 'danger';
    }
}

/* ============================================================
   RESERVATIONS — UPDATE STATUS / DELETE
============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' 
    && isset($_POST['action'], $_POST['id']) 
    && $_POST['action'] !== 'create') {

    $id = (int)$_POST['id'];
    $action = $_POST['action'];

    if ($action === 'status' && isset($_POST['value'])) {
        $ok = ReservationController::updateStatus($id, $_POST['value']);
        $msg = $ok ? "Statut mis à jour." : "Erreur mise à jour.";
        $msgType = $ok ? "success" : "danger";
    }

    if ($action === 'delete') {
        $ok = ReservationController::delete($id);
        $msg = $ok ? "Réservation supprimée." : "Erreur suppression.";
        $msgType = $ok ? "success" : "danger";
    }
}

/* ============================================================
   RESERVATIONS — LIST + SEARCH
============================================================ */

$status = $_GET['status'] ?? 'all';
$q      = trim($_GET['q'] ?? '');

$list = ReservationController::list($status);

if ($q !== '') {
    $needle = mb_strtolower($q);

    $list = array_values(array_filter($list, function($r) use ($needle) {
        $blob = mb_strtolower(
            ($r['name'] ?? '') . ' ' .
            ($r['contact'] ?? '') . ' ' .
            ($r['date'] ?? '') . ' ' .
            ($r['time'] ?? '') . ' ' .
            ($r['notes'] ?? '')
        );
        return strpos($blob, $needle) !== false;
    }));
}

function fr_status_label($s) {
    return $s==='confirmed'?'Confirmée':($s==='cancelled'?'Annulée':'En attente');
}
function badge_class($s) {
    return $s==='confirmed'?'statut-confirmee':($s==='cancelled'?'statut-annulee':'statut-attente');
}

/* ============================================================
   MENU — AJOUT
============================================================ */

$menuErrors = [];
$menuSaved = false;
$menuFormData = [];

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["scope"] ?? "") === "menu_create") {

    $name        = trim($_POST["name"] ?? "");
    $category    = trim($_POST["category"] ?? "");
    $price       = trim($_POST["price"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $active      = isset($_POST["active"]);

    if ($name === "")       $menuErrors["name"] = "Le nom est obligatoire.";
    if ($category === "")   $menuErrors["category"] = "La catégorie est obligatoire.";

    $priceCheck = str_replace(",", ".", $price);

    if ($price === "" || !is_numeric($priceCheck)) {
        $menuErrors["price"] = "Prix invalide.";
    }

    $imagePath = "";
    if (!empty($_FILES['imageFile']['name'])) {

        $targetDir = __DIR__ . "/assets/img/menu/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName   = time() . "_" . basename($_FILES["imageFile"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["imageFile"]["tmp_name"], $targetFile)) {
            $imagePath = "assets/img/menu/" . $fileName;
        } else {
            $menuErrors["image"] = "Erreur lors de l'upload.";
        }
    }

    if (empty($menuErrors)) {

        $items = menu_load();

        $items[] = [
            "id"          => menu_next_id($items),
            "name"        => $name,
            "category"    => $category,
            "price"       => (float)$priceCheck,
            "image"       => $imagePath,
            "description" => $description,
            "active"      => $active,
            "created_at"  => date("c"),
            "updated_at"  => date("c")
        ];

        menu_save($items);
        $menuSaved = true;
        $menuFormData = [];

    } else {
        $menuFormData = compact("name","category","price","description","active");
    }
}

/* ============================================================
   MENU — ACTIONS
============================================================ */

$menuItems = menu_load();

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["scope"] ?? "") === "menu_action") {

    $id     = (int)($_POST["id"] ?? 0);
    $action = $_POST["action"] ?? "";

    if ($action === "delete") {
        $menuItems = array_values(array_filter($menuItems, fn($p)=>$p["id"]!==$id));
        menu_save($menuItems);
    }

    if ($action === "toggle") {
        foreach ($menuItems as &$item) {
            if ($item["id"] === $id) {
                $item["active"] = !$item["active"];
                $item["updated_at"] = date("c");
            }
        }
        menu_save($menuItems);
    }

    if ($action === "update") {

        $name        = trim($_POST["name"]);
        $category    = trim($_POST["category"]);
        $price       = trim($_POST["price"]);
        $image       = trim($_POST["image"]);
        $description = trim($_POST["description"]);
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
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>EasyFood Reservation - Administration</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>
</head>
<body>

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<header class="bg-light py-3 border-bottom">
    <div class="container">
        <h1 class="h3 mb-0">Gestion des réservations & du menu</h1>
    </div>
</header>

<main class="container my-4">

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?>"><?= $msg ?></div>
<?php endif; ?>

<?php if ($menuSaved): ?>
<div class="alert alert-success">✅ Plat enregistré avec succès</div>
<?php endif; ?>

<?php if (!empty($menuErrors)): ?>
<div class="alert alert-danger">❌ Erreurs dans le formulaire</div>
<pre><?php print_r($menuErrors); ?></pre>
<?php endif; ?>


<!-- ============================================================
     TABLEAU RÉSERVATIONS
============================================================ -->
<section class="mb-5">
    <h2 class="h4 mb-3">📅 Réservations</h2>

    <div class="table-responsive">
        <table class="table table-hover">

            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Contact</th>
                    <th>Personnes</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!$list): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        <i class="bi bi-inbox"></i> Aucune réservation.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($list as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['name']) ?></td>
                    <td><?= htmlspecialchars($r['contact']) ?></td>
                    <td><?= $r['guests'] ?></td>
                    <td><?= htmlspecialchars($r['date']) ?></td>
                    <td><?= htmlspecialchars($r['time']) ?></td>

                    <td>
                        <span class="badge <?= badge_class($r['status']) ?>">
                            <?= fr_status_label($r['status']) ?>
                        </span>
                    </td>

                    <td class="text-end">

                        <!-- UPDATE STATUT -->
                        <form method="post" class="d-inline">
                            <input type="hidden" name="action" value="status">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <select name="value"
                                    class="form-select form-select-sm d-inline-block w-auto"
                                    onchange="this.form.submit()">
                                <option value="pending"   <?= $r["status"]=="pending"?"selected":"" ?>>En attente</option>
                                <option value="confirmed" <?= $r["status"]=="confirmed"?"selected":"" ?>>Confirmée</option>
                                <option value="cancelled" <?= $r["status"]=="cancelled"?"selected":"" ?>>Annulée</option>
                            </select>
                        </form>

                        <!-- DELETE -->
                        <form method="post" class="d-inline"
                              onsubmit="return confirm('Supprimer ?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>

                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>

            </tbody>

        </table>
    </div>
</section>


<!-- ============================================================
     AJOUT D’UN PLAT
============================================================ -->
<section class="mb-5">

    <h2 class="h4 mb-3"><i class="bi bi-plus-circle"></i> Ajouter un plat</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="scope" value="menu_create">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nom du plat</label>
                        <input type="text" name="name" class="form-control"
                               value="<?= $menuFormData['name'] ?? '' ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Catégorie</label>
                        <input type="text" name="category" class="form-control"
                               value="<?= $menuFormData['category'] ?? '' ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Prix</label>
                        <input type="text" name="price" class="form-control"
                               value="<?= $menuFormData['price'] ?? '' ?>" required>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Image (Upload)</label>
                        <input type="file" name="imageFile"
                               class="form-control" accept="image/*" id="add-img">

                        <img id="preview-add"
                            style="display:none;width:130px;height:90px;
                                   object-fit:cover;margin-top:10px;border-radius:6px;">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"
                                  rows="2"><?= $menuFormData['description'] ?? '' ?></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-check">
                            <input type="checkbox" name="active" class="form-check-input"
                                   <?= !empty($menuFormData['active'])?'checked':'' ?>>
                            <span>Afficher sur le site</span>
                        </label>
                    </div>

                    <div class="col-12 text-end">
                        <button class="btn btn-primary">
                            <i class="bi bi-save"></i> Ajouter
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>
</section>
<!-- ============================================================
     LISTE DES PLATS
============================================================ -->
<section class="mb-5">

<h2 class="h4 mb-3"><i class="bi bi-card-list"></i> Plats enregistrés</h2>

<?php if (!$menuItems): ?>
<p class="text-muted">Aucun plat enregistré.</p>
<?php else: ?>

<!-- TABLEAU VERSION DESKTOP -->
<div class="table-responsive d-none d-md-block" id="tableau-plats">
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
                 alt=""
                 style="width:60px; height:40px; object-fit:cover; border-radius:.35rem;">
        <?php endif; ?>
    </td>
    <td>
        <?= $item['active']
            ? '<i class="bi bi-eye text-success fs-5"></i>'
            : '<i class="bi bi-eye-slash text-muted fs-5"></i>' ?>
    </td>

    <td class="text-end">

        <!-- TOGGLE -->
        <form method="post" class="d-inline">
            <input type="hidden" name="scope" value="menu_action">
            <input type="hidden" name="action" value="toggle">
            <input type="hidden" name="id" value="<?= $item['id'] ?>">
            <button class="btn btn-sm <?= $item['active']?'btn-warning':'btn-secondary' ?>">
                <i class="bi <?= $item['active']?'bi-eye':'bi-eye-slash' ?>"></i>
            </button>
        </form>

        <!-- DELETE -->
        <form method="post" class="d-inline"
              onsubmit="return confirm('Supprimer ce plat ?')">
            <input type="hidden" name="scope" value="menu_action">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $item['id'] ?>">
            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
        </form>

        <!-- EDIT -->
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

<form method="post" class="p-3 bg-light border rounded" enctype="multipart/form-data">

    <input type="hidden" name="scope" value="menu_action">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= $item['id'] ?>">

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Nom du plat</label>
            <input type="text" name="name" class="form-control"
                   value="<?= htmlspecialchars($item['name']) ?>" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Catégorie</label>
            <input type="text" name="category" class="form-control"
                   value="<?= htmlspecialchars($item['category']) ?>" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Prix</label>
            <input type="text" name="price" class="form-control"
                   value="<?= htmlspecialchars($item['price']) ?>" required>
        </div>

        <div class="col-md-8">
            <label class="form-label">Image (URL)</label>
            <input type="text" name="image" class="form-control"
                   value="<?= htmlspecialchars($item['image']) ?>">
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"
                      rows="2"><?= htmlspecialchars($item['description']) ?></textarea>
        </div>

        <div class="col-12">
            <label class="form-check">
                <input type="checkbox" name="active" class="form-check-input"
                       <?= $item['active']?'checked':'' ?>>
                <span>Afficher sur le site</span>
            </label>
        </div>

        <div class="col-12 text-end">
            <button class="btn btn-success"><i class="bi bi-save"></i> Enregistrer</button>
        </div>

    </div>
</form>

</td>
</tr>

<?php endforeach; ?>
</tbody>
</table>
</div>


<!-- ==========================
    MOBILE → CARTES
========================== -->
<div class="d-md-none" id="cards-plats">

<?php foreach ($menuItems as $item): ?>
<div class="plat-card shadow-sm p-3 mb-3 rounded bg-white">

    <div class="d-flex">

        <?php if (!empty($item['image'])): ?>
        <img src="<?= htmlspecialchars($item['image']) ?>"
             alt=""
             style="width:90px;height:70px;object-fit:cover;border-radius:.5rem;">
        <?php endif; ?>

        <div class="ms-3 flex-grow-1">
            <div class="fw-bold"><?= htmlspecialchars($item['name']) ?></div>
            <div class="text-muted small"><?= htmlspecialchars($item['category']) ?></div>
            <div class="fw-semibold text-danger mt-1">
                <?= number_format($item['price'],2,',',' ') ?> $
            </div>

            <div class="mt-2">
                <?= $item['active']
                    ? '<i class="bi bi-eye text-success fs-5"></i>'
                    : '<i class="bi bi-eye-slash text-muted fs-5"></i>' ?>
            </div>

            <div class="mt-3 d-flex gap-2">

                <!-- TOGGLE -->
                <form method="post">
                    <input type="hidden" name="scope" value="menu_action">
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <button class="btn btn-warning btn-sm">
                        <i class="bi <?= $item['active']?'bi-eye':'bi-eye-slash' ?>"></i>
                    </button>
                </form>

                <!-- DELETE -->
                <form method="post" onsubmit="return confirm('Supprimer ce plat ?')">
                    <input type="hidden" name="scope" value="menu_action">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <button class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>

                <!-- EDIT -->
                <button class="btn btn-info btn-sm"
                        data-bs-toggle="collapse"
                        data-bs-target="#edit-<?= $item['id'] ?>">
                    <i class="bi bi-pencil"></i>
                </button>

            </div>

        </div>
    </div>
</div>
<?php endforeach; ?>

</div>

<?php endif; ?>
</section>

</main>

<?php include __DIR__ . '/partials/_libjs.php'; ?>
<?php include __DIR__ . '/partials/_footer.php'; ?>

<!-- ============================================================
     SCRIPT PREVIEW IMAGE
============================================================ -->
<script>
document.getElementById("add-img").addEventListener("change", function(e){
    const file = e.target.files[0];
    if (!file) return;
    const prev = document.getElementById("preview-add");
    prev.src = URL.createObjectURL(file);
    prev.style.display = "block";
});
</script>

</body>
</html>