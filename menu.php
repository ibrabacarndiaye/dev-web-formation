<?php 
require_once __DIR__ . '/lib/menu-store.php';

$menuItems = menu_load();

// Regrouper les plats actifs par catégorie
$categories = [];
foreach ($menuItems as $item) {
    if (!($item['active'] ?? false)) continue;

    $cat = $item['category'] ?? 'Autres';
    if (!isset($categories[$cat])) {
        $categories[$cat] = [];
    }
    $categories[$cat][] = $item;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Notre Menu - EasyFood</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>
</head>
<body class="bg-light">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<!-- Hero simple -->
<section class="py-5 bg-dark text-white text-center">
    <div class="container">
        <h1 class="fw-bold mb-2">Notre Menu</h1>
        <p class="mb-0 text-muted">Découvrez nos spécialités</p>
    </div>
</section>

<div class="container py-5">

    <?php if (empty($categories)): ?>
        <div class="text-center py-5">
            <i class="bi bi-egg-fried display-1 text-muted"></i>
            <p class="mt-3 text-muted">Le menu n'est pas encore disponible...</p>
        </div>
    <?php else: ?>

        <?php foreach ($categories as $category => $items): ?>
            
            <h3 class="fw-bold mt-5 mb-4 text-capitalize border-bottom pb-2">
                <?= htmlspecialchars($category) ?>
            </h3>

            <div class="row g-4">
                <?php foreach ($items as $it): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card shadow-sm h-100">
                            <?php if (!empty($it['image'])): ?>
                                <img src="<?= htmlspecialchars($it['image']) ?>"
                                     alt="<?= htmlspecialchars($it['name']) ?>"
                                     class="card-img-top"
                                     style="height: 180px; object-fit: cover;">
                            <?php endif; ?>
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-semibold">
                                    <?= htmlspecialchars($it['name']) ?>
                                </h5>
                                
                                <?php if (!empty($it['description'])): ?>
                                    <p class="card-text text-muted small">
                                        <?= htmlspecialchars($it['description']) ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="mt-auto">
                                    <span class="fw-bold text-danger fs-5">
                                        <?= number_format($it['price'], 2, ',', ' ') ?> $
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <!-- CTA -->
    <div class="text-center mt-5 pt-4">
        <h4 class="mb-3">Vous avez trouvé votre bonheur ?</h4>
        <a href="register.php" class="btn btn-danger btn-lg">
            <i class="bi bi-calendar-plus"></i> Réserver une table
        </a>
    </div>

</div>

<?php include __DIR__ . '/partials/_footer.php'; ?>

</body>
</html>