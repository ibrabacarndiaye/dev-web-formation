<?php 
require_once __DIR__ . '/lib/menu-store.php';

$menuItems = menu_load();

$categories = [];
foreach ($menuItems as $item) {
    if (!($item['active'] ?? false)) continue;

    $cat = $item['category'] ?? 'Autres';
    if (!isset($categories[$cat])) {
        $categories[$cat] = [];
    }
    $categories[$cat][] = $item;
}

$categoryIcons = [
    'entree' => '🥗',
    'plat' => '🍽️',
    'dessert' => '🍰',
    'boisson' => '🥤'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Notre Menu - EasyFood</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>
    
    <style>
        .menu-hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                url('https://images.unsplash.com/photo-1517248135467-4c7dcad38c25?q=80&w=1920');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        .menu-card {
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2) !important;
        }
        
        .menu-card .card-img-top {
            transition: transform 0.5s ease;
        }
        
        .menu-card:hover .card-img-top {
            transform: scale(1.1);
        }
        
        .price-tag {
            background: linear-gradient(135deg, #e63946, #1d3557);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }
        
        .category-title {
            position: relative;
            display: inline-block;
        }
        
        .category-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: #e63946;
            border-radius: 2px;
        }
        
        .menu-item-img {
            height: 200px;
            object-fit: cover;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #fff, #e63946);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-light">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<!-- Hero Section -->
<section class="menu-hero text-white py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-3">
                    <span class="gradient-text">Notre Menu</span>
                </h1>
                <p class="lead mb-4 opacity-75">
                    Découvrez nos spécialités préparées avec des ingrédients frais et de qualité.
                    Une expérience gustative inoubliable vous attend.
                </p>
                <div class="d-flex gap-3">
                    <a href="#menu-section" class="btn btn-danger btn-lg">
                        <i class="bi bi-arrow-down"></i> Découvrir
                    </a>
                    <a href="register.php" class="btn btn-outline-light btn-lg">
                        Réserver
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <div class="display-1 opacity-25">
                    🍽️
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu Section -->
<section id="menu-section" class="py-5">
    <div class="container">

        <?php if (empty($categories)): ?>
            <div class="text-center py-5">
                <i class="bi bi-egg-fried display-1 text-muted"></i>
                <p class="mt-3 text-muted">Le menu n'est pas encore disponible...</p>
            </div>
        <?php else: ?>

            <?php foreach ($categories as $category => $items): ?>
                
                <div class="row mb-5">
                    <div class="col-12 mb-4">
                        <h2 class="fw-bold category-title">
                            <span class="me-2"><?= $categoryIcons[$category] ?? '🍴' ?></span>
                            <?= htmlspecialchars(ucfirst($category)) ?>
                        </h2>
                    </div>
                </div>

                <div class="row g-4">
                    <?php foreach ($items as $it): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="card border-0 shadow-sm h-100 menu-card">
                                <?php if (!empty($it['image'])): ?>
                                    <img src="<?= htmlspecialchars($it['image']) ?>"
                                         alt="<?= htmlspecialchars($it['name']) ?>"
                                         class="card-img-top menu-item-img">
                                <?php else: ?>
                                    <div class="card-img-top menu-item-img d-flex align-items-center justify-content-center bg-light">
                                        <i class="bi bi-utensils text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card-body">
                                    <h5 class="card-title fw-bold mb-2">
                                        <?= htmlspecialchars($it['name']) ?>
                                    </h5>
                                    
                                    <?php if (!empty($it['description'])): ?>
                                        <p class="card-text text-muted small mb-3">
                                            <?= htmlspecialchars($it['description']) ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="price-tag fs-4">
                                            <?= number_format($it['price'], 2, ',', ' ') ?> $
                                        </span>
                                        <button class="btn btn-sm btn-outline-danger" onclick="addToCart(<?= $it['id'] ?>)">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</section>

<!-- Features -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4">
                    <div class="display-4 mb-3">🌿</div>
                    <h5>Ingrédients Frais</h5>
                    <p class="text-muted mb-0">Produits locaux et de qualit��</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div class="display-4 mb-3">👨‍🍳</div>
                    <h5>Chef Expérimenté</h5>
                    <p class="text-muted mb-0">Recettes traditionnelle</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div class="display-4 mb-3">⭐</div>
                    <h5>Qualité Garantie</h5>
                    <p class="text-muted mb-0">客户满意度最高</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Final -->
<section class="py-5 bg-dark text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Prêt à découvrir nos saveurs ?</h2>
        <p class="lead mb-4 opacity-75">
            Réservez votre table etvenez déguster
        </p>
        <a href="register.php" class="btn btn-danger btn-lg px-5">
            <i class="bi bi-calendar-check"></i> Réserver une table
        </a>
    </div>
</section>

<?php include __DIR__ . '/partials/_footer.php'; ?>

<script>
function addToCart(id) {
    // Fonction pour ajouter au panier (à implémenter)
    alert('Produit ajouté au panier!');
}
</script>

<?php include __DIR__ . '/partials/_libjs.php'; ?>
</body>
</html>