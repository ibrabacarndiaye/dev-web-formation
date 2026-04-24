<!DOCTYPE html>
<?php 
require_once __DIR__ . '/lib/menu-store.php';

// Charger tous les plats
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
<html lang="fr">
<head>
    <title>EasyFood Reservation - Accueil</title>
    <?php include __DIR__ . '/partials/_head.php'; ?>

    <!-- STYLE GLOBAL -->
    <style>
        :root {
            --primary: #e63946;
            --secondary: #1d3557;
            --dark: #0b132b;
            --light: #f8f9fa;
        }

        /* HERO */
        .hero {
            min-height: 80vh;
            background: url('https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=1920&auto=format&fit=crop') center/cover no-repeat;
            position: relative;
            display: flex;
            align-items: center;
            color: white;
        }
        .hero::before {
            content:"";
            position:absolute;
            inset:0;
            background: rgba(0,0,0,0.45);
        }
        .hero .content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 750px;
            margin: auto;
        }

        /* CARTES */
        .card {
            border-radius: .75rem;
            overflow: hidden;
            transition: .25s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 1.25rem 1.75rem rgba(0,0,0,.1);
        }
        .card img {
            height: 180px;
            object-fit: cover;
        }

        /* ÉTAPES */
        .step {
            background: white;
            border-radius: .75rem;
            padding: 1.5rem;
            border: 1px solid #eee;
            text-align: center;
            height: 100%;
        }
        .step .icon {
            width: 58px;
            height: 58px;
            margin: auto;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #ffe9ec;
            color: var(--primary);
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }
    </style> 
</head>

<body>
    <!-- NAVBAR -->
    <?php include __DIR__ . '/partials/_navbar.php'; ?>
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

            <?php if (!isset($_SESSION['user'])): ?>

                <li>
                    <a href="login.php" class="nav-link">Connexion</a>
                </li>
                <li>
                    <a href="register.php" class="nav-link">Inscription</a>
                </li>

            <?php else: ?>

                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <li>
                        <a href="view-admin.php" class="nav-link">Admin</a>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="view-user.php" class="nav-link">Mon espace</a>
                    </li>
                <?php endif; ?>

                <li class="mt-2 text-secondary small">
                    Connecté : <?= htmlspecialchars($_SESSION['user']['name']) ?>
                </li>

                <li>
                    <a href="logout.php" class="nav-link text-danger">
                        Déconnexion
                    </a>
                </li>

            <?php endif; ?>

        </ul>
    </div>
</div>
    <!-- FIN NAVBAR -->

    <!-- SECTION HERO -->
    <header class="hero mb-5">
        <div class="content container">
            <span class="badge bg-danger-subtle text-light bg-opacity-50 rounded-pill px-3 py-2 mb-3">
                <i class="bi bi-star-fill text-warning"></i>
                Plébiscité par des milliers de gourmands
            </span>

            <h1 class="display-5 fw-bold mb-3">Réservez votre table en quelques clics</h1>
            <p class="lead mb-4">
                Gagnez du temps, évitez l’attente, et profitez d’une expérience fluide.
                Avec EasyFood Reservation, la gourmandise commence avant même d’arriver.
            </p>

            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="view-user.php" class="btn btn-danger btn-lg">
                    <i class="bi bi-calendar-check"></i> Réserver une table
                </a>

                <a href="#menu" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-search"></i> Découvrir nos spécialités
                </a>
            </div>
        </div>
    </header>

    <!-- SECTION AVANTAGES -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold mb-1">Pourquoi choisir EasyFood ?</h2>
            <p class="text-muted mb-5">Un service pensé pour vous faire gagner du temps… et vous ouvrir l'appétit.</p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-4 bg-white border rounded-3 h-100">
                        <div class="fs-1 text-danger"><i class="bi bi-lightning-charge-fill"></i></div>
                        <h5 class="fw-semibold mt-2">Ultra rapide</h5>
                        <p class="text-muted mb-0">Réservation confirmée en moins d’une minute. Zéro appel.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 bg-white border rounded-3 h-100">
                        <div class="fs-1 text-danger"><i class="bi bi-shield-check"></i></div>
                        <h5 class="fw-semibold mt-2">Fiable & sécurisé</h5>
                        <p class="text-muted mb-0">Données protégées + notifications en temps réel.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 bg-white border rounded-3 h-100">
                        <div class="fs-1 text-danger"><i class="bi bi-emoji-smile"></i></div>
                        <h5 class="fw-semibold mt-2">Pensé pour vous</h5>
                        <p class="text-muted mb-0">Interface claire, simple et agréable.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- SECTION MENU DYNAMIQUE -->
    <section id="menu" class="container my-5">
      <h2 class="fw-bold mb-4 text-center">Nos incontournables</h2>

      <?php if (empty($categories)): ?>
          <p class="text-muted text-center">Le menu n'est pas encore disponible…</p>

      <?php else: ?>

          <?php foreach ($categories as $category => $items): ?>

              <!-- TITRE DE LA CATÉGORIE -->
              <h3 class="fw-bold mt-5 mb-4 text-capitalize"><?= htmlspecialchars($category) ?></h3>

              <div class="row g-4">

                  <?php foreach ($items as $it): ?>
                      <div class="col-lg-3 col-md-4 col-sm-6">
                          <div class="card shadow-sm h-100">

                              <!-- IMAGE -->
                              <?php if (!empty($it['image'])): ?>
                                  <img src="<?= htmlspecialchars($it['image']) ?>"
                                      alt="<?= htmlspecialchars($it['name']) ?>"
                                      class="card-img-top"
                                      style="height: 180px; object-fit: cover;">
                              <?php endif; ?>

                              <!-- CONTENU -->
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
                                      <span class="fw-bold text-danger">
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
    </section>


    <!-- SECTION COMMENT ÇA MARCHE -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="fw-bold text-center mb-4">Comment ça marche ?</h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step">
                        <div class="icon"><i class="bi bi-search"></i></div>
                        <h5 class="fw-semibold">1. Choisissez</h5>
                        <p class="text-muted">Explorez notre menu et sélectionnez vos plats préférés.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="step">
                        <div class="icon"><i class="bi bi-check2-circle"></i></div>
                        <h5 class="fw-semibold">2. Réservez / Précommandez</h5>
                        <p class="text-muted">Recevez une confirmation instantanée par e‑mail.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="step">
                        <div class="icon"><i class="bi bi-geo-alt"></i></div>
                        <h5 class="fw-semibold">3. Profitez</h5>
                        <p class="text-muted">Arrivez : votre table et vos plats vous attendent.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/partials/_footer.php'; ?>

</body>
</html>