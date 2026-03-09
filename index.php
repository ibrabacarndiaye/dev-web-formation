<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EasyFood Reservation - Accueil</title>

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
    crossorigin="anonymous"
  />

  <!-- Bootstrap Icons (pour les pictos) -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
  />

  <link rel="stylesheet" href="assets/css/style.css">
  <!-- <style>
    /* --------- Variables de thème --------- */
    :root {
      --primary: #e63946;  /* Rouge */
      --secondary: #1d3557;/* Bleu */
      --light: #f8f9fa;
      --dark: #0b132b;
    }

    /* Pour le focus */
    a, button {
      outline-color: var(--primary);
    }

    /* --------- Navbar --------- */
    .navbar-brand {
      font-weight: 700;
      letter-spacing: 0.3px;
    }

    /* --------- Hero (Image accueil) --------- */
    .hero {
      position: relative;
      min-height: 70vh;
      display: grid;
      place-items: center;
      text-align: center;
      color: #fff;
      background-image: url('https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=1920&auto=format&fit=crop');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }
    /* Overlay sombre pour lisibilité du texte */
    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
    }
    .hero .content {
      position: relative;
      z-index: 1;
      padding: 1rem;
      max-width: 900px;
    }
    .hero h1 {
      font-weight: 800;
      line-height: 1.1;
    }
    .hero .lead {
      font-size: 1.15rem;
      opacity: 0.95;
    }

    /* --------- Badges/labels --------- */
    .badge-soft {
      background: rgba(255,255,255,0.15);
      border: 1px solid rgba(255,255,255,0.3);
      color: #fff;
      backdrop-filter: blur(4px);
    }

    /* --------- Cards avec images --------- */
    .category-card img {
      height: 180px;
      object-fit: cover;
      border-top-left-radius: .5rem;
      border-top-right-radius: .5rem;
    }
    .category-card .card {
      transition: transform .25s ease, box-shadow .25s ease;
    }
    .category-card .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 1.25rem 1.75rem rgba(0,0,0,.08);
    }

    /* --------- Étapes --------- */
    .step {
      background: #fff;
      border-radius: .75rem;
      padding: 1.25rem;
      height: 100%;
      border: 1px solid #eee;
    }
    .step .icon {
      width: 52px; height: 52px;
      display: grid; place-items: center;
      border-radius: 50%;
      background: #ffe9ec;
      color: var(--primary);
      font-size: 1.25rem;
    }

    /* --------- Reviews --------- */
    .testimonial {
      background: #fff;
      border: 1px solid #eee;
      border-radius: .75rem;
      padding: 1.25rem;
      height: 100%;
    }

    /* --------- Footer --------- */
    footer a {
      color: #adb5bd;
      text-decoration: none;
    }
    footer a:hover { color: #fff; }
  </style> -->
</head>

<body>

  <?php include __DIR__ . '/partials/_navbar.php'; ?>

  <!-- HERO / SECTION PRINCIPALE -->
  <header class="hero">
    <div class="content container">
      <!-- Petit badge de confiance -->
      <span class="badge badge-soft rounded-pill mb-3">
        <i class="bi bi-star-fill text-warning"></i>
        Plébiscité par des milliers de gourmands
      </span>

      <h1 class="display-5 mb-3">Réservez votre table & Précommandez <br class="d-none d-md-block" /> en quelques clics</h1>
      <p class="lead mb-4">
        Gagnez du temps, évitez l’attente et profitez d’une expérience fluide.
        Avec EasyFood Reservation, la gourmandise commence avant d’arriver.
      </p>

      <!-- Appels à l’action principaux -->
      <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
        <a href="view-user.php" class="btn btn-danger btn-lg">
          <i class="bi bi-calendar-check"></i> Réserver une table
        </a>
        <a href="view-user.php#precommande" class="btn btn-outline-light btn-lg">
          <i class="bi bi-bag-check"></i> Passer une précommande
        </a>
      </div>

      <!-- Liens secondaires -->
      <div class="mt-3">
        <a href="#categories" class="link-light text-decoration-underline">Découvrir nos spécialités</a>
      </div>
    </div>
  </header>

  <!-- AVANTAGES / VALEUR AJOUTÉE -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="row g-4 text-center">
        <div class="col-12">
          <h2 class="fw-bold mb-1">Pourquoi choisir EasyFood&nbsp;?</h2>
          <p class="text-muted">Un service pensé pour vous faire gagner du temps… et vous ouvrir l’appétit.</p>
        </div>

        <div class="col-12 col-md-4">
          <div class="p-4 bg-white rounded-3 h-100 border">
            <div class="mb-2 text-danger fs-2"><i class="bi bi-lightning-charge-fill"></i></div>
            <h5 class="fw-semibold">Ultra rapide</h5>
            <p class="mb-0 text-muted">Réservation confirmée en moins d’une minute. Zéro appel, zéro stress.</p>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="p-4 bg-white rounded-3 h-100 border">
            <div class="mb-2 text-danger fs-2"><i class="bi bi-shield-check"></i></div>
            <h5 class="fw-semibold">Fiable & sécurisé</h5>
            <p class="mb-0 text-muted">Données protégées et notifications en temps réel de vos réservations.</p>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="p-4 bg-white rounded-3 h-100 border">
            <div class="mb-2 text-danger fs-2"><i class="bi bi-emoji-smile"></i></div>
            <h5 class="fw-semibold">Pensé pour vous</h5>
            <p class="mb-0 text-muted">Interface claire, commandes fluides, et support dès que vous en avez besoin.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CATÉGORIES POPULAIRES AVEC IMAGES QUI “FRAPPENT” -->
  <section id="categories" class="py-5">
    <div class="container">
      <div class="d-flex align-items-end justify-content-between mb-4">
        <div>
          <h2 class="fw-bold mb-1">Nos incontournables</h2>
          <p class="text-muted mb-0">Des visuels qui ouvrent l’appétit — à découvrir et à commander.</p>
        </div>
        <a href="view-user.html#menu" class="btn btn-outline-secondary d-none d-md-inline-flex">
          Voir tout le menu <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>

      <div class="row g-4 category-card">
        <!-- Carte 1 -->
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card h-100 shadow-sm">
            <img              
              src="assets/img/pizza.jpg"
              class="w-100"
              alt="Pizza napolitaine avec basilic et mozzarella"
              loading="lazy"
            />
            <div class="card-body">
              <h5 class="card-title mb-1">Pizzas artisanales</h5>
              <p class="card-text text-muted">Pâte levée lente, produits frais, cuisson au feu de bois.</p>
              <a href="view-user.html#pizzas" class="btn btn-sm btn-danger">
                Commander
              </a>
            </div>
          </div>
        </div>

        <!-- Carte 2 -->
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card h-100 shadow-sm">
            <img
              src="assets/img/burger2.jpg"
              class="w-100"
              alt="Burger gourmet et frites croustillantes"
              loading="lazy"
            />
            <div class="card-body">
              <h5 class="card-title mb-1">Burgers gourmets</h5>
              <p class="card-text text-muted">Pain brioché, steak juteux, sauces maison, frites dorées.</p>
              <a href="view-user.html#burgers" class="btn btn-sm btn-danger">
                Commander
              </a>
            </div>
          </div>
        </div>

        <!-- Carte 3 -->
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card h-100 shadow-sm">
            <img
              src="assets/img/sushi.jpg"
              class="w-100"
              alt="Assortiment de sushis et sashimis frais"
              loading="lazy"
            />
            <div class="card-body">
              <h5 class="card-title mb-1">Sushis frais</h5>
              <p class="card-text text-muted">Poissons du jour, riz vinaigré & savoir-faire précis.</p>
              <a href="view-user.html#sushis" class="btn btn-sm btn-danger">
                Commander
              </a>
            </div>
          </div>
        </div>

        <!-- Carte 4 -->
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card h-100 shadow-sm">
            <img
              src="assets/img/dessert.jpg"
              class="w-100"
              alt="Desserts variés: cheesecake, tarte, brownie"
              loading="lazy"
            />
            <div class="card-body">
              <h5 class="card-title mb-1">Desserts maison</h5>
              <p class="card-text text-muted">Cheesecake fondant, tarte de saison, brownie intense.</p>
              <a href="view-user.html#desserts" class="btn btn-sm btn-danger">
                Commander
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-4 text-center d-md-none">
        <a href="view-user.html#menu" class="btn btn-outline-secondary">
          Voir tout le menu
        </a>
      </div>
    </div>
  </section>

  <!-- COMMENT ÇA MARCHE -->
  <section class="py-5 bg-light">    
    <div class="container">
      <div class="row g-4">
        <div class="col-12">
          <h2 class="fw-bold mb-1 text-center">Comment ça marche&nbsp;?</h2>
          <p class="text-muted text-center mb-4">3 étapes simples pour une expérience parfaite.</p>
        </div>

        <div class="col-12 col-md-4">
          <div class="step">
            <div class="icon mb-3"><i class="bi bi-search"></i></div>
            <h5 class="fw-semibold">1. Choisissez</h5>
            <p class="mb-0 text-muted">Parcourez le menu et sélectionnez vos plats préférés ou votre horaire.</p>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="step">
            <div class="icon mb-3"><i class="bi bi-check2-circle"></i></div>
            <h5 class="fw-semibold">2. Réservez/Précommandez</h5>
            <p class="mb-0 text-muted">Confirmez en ligne, recevez un récapitulatif instantané par e‑mail.</p>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="step">
            <div class="icon mb-3"><i class="bi bi-geo-alt"></i></div>
            <h5 class="fw-semibold">3. Profitez</h5>
            <p class="mb-0 text-muted">Arrivez à l’heure : votre table et/ou vos plats vous attendent.</p>
          <div>
        <div>
  </section>
  <?php include __DIR__ . '/partials/_footer.php'; ?>
</body>
