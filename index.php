<?php 
require_once __DIR__ . '/app/src/MySqlMenuRepository.php';
require_once __DIR__ . '/app/config/database.php';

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

$isLoggedIn = isset($_SESSION['user']);
$msg = '';
$emailValue = '';

if (isset($_SESSION['error'])) {
    $msg = $_SESSION['error'];
    unset($_SESSION['error']);
}

if (!$isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_email'])) {
    $email = trim($_POST['login_email'] ?? '');
    $password = $_POST['login_password'] ?? '';
    $emailValue = $email;

    if ($email !== '' && $password !== '') {
        $sql = "SELECT id, name, email, password, role FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'role' => $user['role']
            ];
            if ($user['role'] === 'admin') {
                header("Location: view-admin.php");
            } else {
                header("Location: view-user.php");
            }
            exit;
        } else {
            $msg = "Email ou mot de passe incorrect";
        }
    } else {
        $msg = "Tous les champs sont obligatoires";
    }
}

$menuRepo = new MySqlMenuRepository();
$menuItems = $menuRepo->all();

$categories = [];
foreach ($menuItems as $item) {
    if (!($item['active'] ?? false)) continue;
    $cat = $item['category'] ?? 'Autres';
    $cat = ucfirst(trim($cat));
    if (!isset($categories[$cat])) {
        $categories[$cat] = [];
    }
    $categories[$cat][] = $item;
}

$categoryIcons = [
    'entree' => '🥗', 'entrée' => '🥗',
    'pizza' => '🍕', 'pizzas' => '🍕',
    'burger' => '🍔', 'burgers' => '🍔',
    'plat' => '🍽️', 'plats' => '🍽️',
    'dessert' => '🍰', 'desserts' => '🍰',
    'boisson' => '🥤', 'boissons' => '🥤'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>EasyFood - Restaurant</title>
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
            color: #1d3557;
            border-bottom: 3px solid #e63946;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
        
        .category-title .cat-icon {
            color: #e63946;
            margin-right: 10px;
        }
        
        .category-section {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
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
        
        .login-section {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 30px;
            backdrop-filter: blur(10px);
        }
        
        .toggle-password {
            cursor: pointer;
        }
    </style>
</head>
<body class="bg-light">

<?php include __DIR__ . '/partials/_navbar.php'; ?>

<?php if ($msg): ?>
<div class="container mt-3">
    <div class="alert alert-danger text-center"><?= htmlspecialchars($msg) ?></div>
</div>
<?php endif; ?>

<!-- Hero Section -->
<section class="menu-hero text-white py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-3">
                    <span class="gradient-text">EasyFood</span>
                </h1>
                <p class="lead mb-4 opacity-75">
                    Découvrez nos spécialités préparées avec des ingrédients frais et de qualité.
                    Une expérience gustative inoubliable vous attend.
                </p>
                <div class="d-flex gap-3">
                    <a href="#menu-section" class="btn btn-danger btn-lg">
                        <i class="bi bi-arrow-down"></i> Découvrir
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <?php if (!$isLoggedIn): ?>
                <div class="login-section text-start">
                    <h4 class="fw-bold text-dark mb-3">Connexion</h4>
                    <?php if ($msg): ?>
                        <div class="alert alert-danger py-2"><?= htmlspecialchars($msg) ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label text-dark">Email</label>
                            <input type="email" name="login_email" class="form-control" 
                                   value="<?= htmlspecialchars($emailValue) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">Mot de passe</label>
                            <div class="input-group">
                                <input type="password" name="login_password" id="loginPassword" 
                                       class="form-control" required>
                                <span class="input-group-text toggle-password" onclick="toggleLoginPassword()">
                                    <i class="bi bi-eye text-muted" id="loginToggleIcon"></i>
                                </span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter
                        </button>
                    </form>
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            Pas de compte ? <a href="register.php" class="text-danger">Créer un compte</a>
                        </small>
                    </div>
                </div>
                <?php else: ?>
                <div class="text-center">
                    <div class="display-1 opacity-25">🍽️</div>
                    <p class="mt-3 text-white">Bienvenue, <?= htmlspecialchars($_SESSION['user']['name']) ?> !</p>
                    <a href="<?= $_SESSION['user']['role'] === 'admin' ? 'view-admin.php' : 'view-user.php' ?>" 
                       class="btn btn-danger btn-lg">
                        <i class="bi bi-calendar-check"></i> Réserver une table
                    </a>
                </div>
                <?php endif; ?>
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
                
                <div class="category-section">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <h2 class="fw-bold category-title">
                                <span class="cat-icon"><?= $categoryIcons[strtolower($category)] ?? '🍴' ?></span>
                                <?= htmlspecialchars($category) ?>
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
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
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
                    <p class="text-muted mb-0">Produits locaux et de qualité</p>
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
                    <p class="text-muted mb-0">Révisée par nos chefs</p>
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
            Réservez votre table et venez déguster
        </p>
        <a href="<?= $isLoggedIn ? 'view-user.php' : 'register.php' ?>" class="btn btn-danger btn-lg px-5">
            <i class="bi bi-calendar-check"></i> Réserver une table
        </a>
    </div>
</section>

<?php include __DIR__ . '/partials/_footer.php'; ?>

<script>
function toggleLoginPassword() {
    const input = document.getElementById('loginPassword');
    const icon = document.getElementById('loginToggleIcon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash text-muted';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye text-muted';
    }
}
</script>

<?php include __DIR__ . '/partials/_libjs.php'; ?>
</body>
</html>