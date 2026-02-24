<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EasyFood Reservation - Espace Client</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    :root{
      --primary:#e63946;
      --dark:#111827;
    }
    /* Navbar */
    .nav-marque{ font-weight:700; letter-spacing:.2px; }

    /* Bandeau */
    .bandeau-client{
      background:#0b132b;
      color:#fff;
      padding:2.25rem 0;
      background-image: url('https://images.unsplash.com/photo-1559339352-11d035aa65de?q=80&w=1600&auto=format&fit=crop');
      background-size: cover;
      background-position: center;
      position: relative;
    }
    .bandeau-client::before{ content:""; position:absolute; inset:0; background:rgba(0,0,0,.5); }
    .bandeau-client .conteneur{ position:relative; z-index:1; }
    .badge-doux{ background:rgba(230,57,70,.08); color:#e63946; border:1px solid rgba(230,57,70,.25); }

    /* Sections formulaire */
    .section-formulaire{
      background:#fff;
      border:1px solid #eee;
      border-radius:.75rem;
      padding:1.25rem;
    }

    /* Cartes menu */
    .grille-menu img{ height:180px; object-fit:cover; }
    .carte-menu{ transition: transform .2s ease, box-shadow .2s ease; }
    .carte-menu:hover{ transform: translateY(-4px); box-shadow:0 1rem 1.5rem rgba(0,0,0,.08); }

    /* Accessibilité focus */
    a,button,input,select,textarea{ outline-color: var(--primary); }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav id="nav-principale" class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top" aria-label="Navigation principale">
    <div class="container">
      <a class="navbar-brand nav-marque" href="index.html">EasyFood Reservation</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav-contenu"
              aria-controls="nav-contenu" aria-expanded="false" aria-label="Basculer la navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div id="nav-contenu" class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a href="index.html" class="nav-link"><i class="bi bi-house-door"></i> Accueil</a>
          </li>
          <li class="nav-item">
            <a href="view-admin.html" class="nav-link"><i class="bi bi-speedometer2"></i> Administration</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO MINIMAL -->
  <header id="entete-client" class="bandeau-client">
    <div class="container conteneur">
      <span class="badge badge-doux rounded-pill mb-2">
        <i class="bi bi-clock-history"></i> Réservation en moins d’une minute
      </span>
      <h1 class="h3 mb-1">Espace Client</h1>
      <p class="mb-0 text-white-50">Réservez votre table et/ou passez une précommande.</p>
    </div>
  </header>

  <!-- FORMULAIRE UTILISATEUR + PRÉCOMMANDE -->
  <main id="zone-formulaires" class="container my-4">
    <div class="row g-4">

      <!-- Formulaire de réservation -->
      <div class="col-12 col-lg-6">
        <section class="section-formulaire">
          <h2 class="h4 mb-3"><i class="bi bi-calendar-check"></i> Réserver une table</h2>

          <!-- Formulaire principal (validation Bootstrap native) -->
          <form id="form-reservation" class="needs-validation" novalidate>
            <!-- Nom complet -->
            <div class="mb-3">
              <label for="champ-nom-complet" class="form-label">Nom complet</label>
              <input type="text" id="champ-nom-complet" class="form-control" placeholder="Votre nom et prénom" required />
              <div class="invalid-feedback">Veuillez entrer votre nom complet.</div>
            </div>

            <!-- Contact -->
            <div class="mb-3">
              <label for="champ-contact" class="form-label">Contact (Email ou Téléphone)</label>
              <input type="text" id="champ-contact" class="form-control" placeholder="ex: nom@email.com ou 514-000-1234" required />
              <div class="form-text">Utilisé uniquement pour confirmer votre réservation.</div>
              <div class="invalid-feedback">Veuillez fournir un email ou un téléphone valide.</div>
            </div>

            <!-- Date & Heure -->
            <div class="row g-3">
              <div class="col-12 col-md-6">
                <label for="champ-date" class="form-label">Date</label>
                <input type="date" id="champ-date" class="form-control" required />
                <div class="invalid-feedback">Veuillez choisir une date.</div>
              </div>
              <div class="col-12 col-md-6">
                <label for="champ-heure" class="form-label">Heure</label>
                <input type="time" id="champ-heure" class="form-control" required />
                <div class="invalid-feedback">Veuillez choisir une heure.</div>
              </div>
            </div>

            <!-- Nombre de personnes -->
            <div class="mt-3">
              <label for="champ-personnes" class="form-label">Nombre de personnes</label>
              <select id="champ-personnes" class="form-select" required>
                <option value="" selected disabled>Choisir…</option>
                <option value="1">1 personne</option>
                <option value="2">2 personnes</option>
                <option value="3">3 personnes</option>
                <option value="4">4 personnes</option>
                <option value="5">5 personnes</option>
                <option value="6">6 personnes</option>
                <option value="7">7 personnes</option>
                <option value="8">8 personnes</option>
                <option value="9+">9 personnes ou +</option>
              </select>
              <div class="invalid-feedback">Veuillez indiquer le nombre de personnes.</div>
            </div>

            <!-- Notes -->
            <div class="mt-3">
              <label for="champ-notes" class="form-label">Notes (allergies, préférences…)</label>
              <textarea id="champ-notes" class="form-control" rows="2" placeholder="Sans arachides, table près de la fenêtre, etc."></textarea>
            </div>

            <!-- Soumission (fenêtre récaputilatif) -->
            <div class="d-grid mt-4">
              <button id="btn-voir-recapitulatif" type="submit" class="btn btn-primary">
                <i class="bi bi-eye"></i> Voir le récapitulatif
              </button>
            </div>
          </form>
        </section>
      </div>

      <!-- PRÉCOMMANDE -->
      <div class="col-12 col-lg-6">
        <section id="bloc-precommande" class="section-formulaire">
          <h2 class="h4 mb-3"><i class="bi bi-bag-check"></i> Précommander (optionnel)</h2>
          <p class="text-muted mb-2">Ajoutez un plat pour gagner du temps à l’arrivée.</p>

          <form id="form-precommande" class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-12 col-md-7">
                <label for="select-plat" class="form-label">Plat</label>
                <select id="select-plat" class="form-select" required>
                  <option value="" selected disabled>Choisir un plat…</option>
                  <option value="Burger Gourmet">Burger Gourmet</option>
                  <option value="Salade César">Salade César</option>
                  <option value="Tacos Spicy">Tacos Spicy</option>
                  <option value="Pizza 4 Fromages">Pizza 4 Fromages</option>
                </select>
                <div class="invalid-feedback">Veuillez choisir un plat.</div>
              </div>
              <div class="col-6 col-md-3">
                <label for="input-quantite" class="form-label">Qté</label>
                <input type="number" id="input-quantite" class="form-control" value="1" min="1" required />
                <div class="invalid-feedback">Quantité invalide.</div>
              </div>
              <div class="col-6 col-md-2 d-grid">
                <label class="form-label d-none d-md-block">&nbsp;</label>
                <button id="btn-ajouter-precommande" class="btn btn-outline-primary" type="submit">
                  <i class="bi bi-plus-lg"></i> Ajouter
                </button>
              </div>
            </div>
          </form>

          <!-- Liste des items précommandés -->
          <ul id="liste-precommande" class="list-group mt-3" aria-live="polite" aria-relevant="additions removals">
            <!-- Items ajoutés dynamiquement -->
          </ul>
        </section>
      </div>
    </div>
  </main>

  <!-- MENU (cartes visuelles) -->
  <section id="section-menu" class="container my-5">
    <div class="d-flex align-items-end justify-content-between mb-3">
      <div>
        <h2 class="h4 mb-1">Menu du jour</h2>
        <p class="text-muted mb-0">Quelques suggestions populaires.</p>
      </div>
      <a href="#form-reservation" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-down-circle"></i> Réserver maintenant
      </a>
    </div>

    <div class="row g-4 grille-menu">
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm carte-menu">
          <img src="assets/img/burger2.jpg"
               class="card-img-top" alt="Burger Gourmet" loading="lazy">
          <div class="card-body">
            <h5 class="card-title">Burger Gourmet</h5>
            <p class="card-text text-muted">Pain brioché, steak juteux, cheddar affiné, sauce maison.</p>
            <button class="btn btn-sm btn-outline-primary btn-ajouter-plat" data-plat="Burger Gourmet">
              <i class="bi bi-bag-plus"></i> Ajouter à la précommande
            </button>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm carte-menu">
          <img src="assets/img/salade.jpg"
               class="card-img-top" alt="Salade César" loading="lazy">
          <div class="card-body">
            <h5 class="card-title">Salade César</h5>
            <p class="card-text text-muted">Romaine croquante, parmesan, croûtons, poulet grillé.</p>
            <button class="btn btn-sm btn-outline-primary btn-ajouter-plat" data-plat="Salade César">
              <i class="bi bi-bag-plus"></i> Ajouter à la précommande
            </button>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm carte-menu">
          <img src="assets/img/tacos.jpg"
               class="card-img-top" alt="Tacos Spicy" loading="lazy">
          <div class="card-body">
            <h5 class="card-title">Tacos Spicy</h5>
            <p class="card-text text-muted">Épices relevées, garnitures fraîches, salsa maison.</p>
            <button class="btn btn-sm btn-outline-primary btn-ajouter-plat" data-plat="Tacos Spicy">
              <i class="bi bi-bag-plus"></i> Ajouter à la précommande
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--RÉCAPITULATIF AVANT ENVOI -->
  <div class="modal fade" id="modal-recapitulatif" tabindex="-1" aria-labelledby="label-modal-recapitulatif" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="label-modal-recapitulatif" class="modal-title"><i class="bi bi-receipt"></i> Récapitulatif de votre demande</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <!-- Résumé réservation -->
          <h6 class="text-uppercase text-muted">Réservation</h6>
          <ul class="list-group mb-3">
            <li class="list-group-item d-flex justify-content-between"><span>Nom</span><strong id="recap-nom">—</strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>Contact</span><strong id="recap-contact">—</strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>Date</span><strong id="recap-date">—</strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>Heure</span><strong id="recap-heure">—</strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>Personnes</span><strong id="recap-personnes">—</strong></li>
            <li class="list-group-item"><span class="d-block mb-1">Notes</span><div id="recap-notes" class="text-muted">—</div></li>
          </ul>

          <!-- Résumé précommande -->
          <h6 class="text-uppercase text-muted">Précommande</h6>
          <ul id="recap-precommande" class="list-group">
            <!-- Items de précommande injectés dynamiquement -->
          </ul>
          <div id="recap-precommande-vide" class="text-muted small mt-2">Aucun plat ajouté.</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            <i class="bi bi-pencil"></i> Modifier
          </button>
          <button type="button" class="btn btn-primary" id="btn-confirmer-envoi">
            <span class="libelle-bouton"><i class="bi bi-send"></i> Confirmer l’envoi</span>
            <span class="spinner-bouton d-none">
              <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Envoi…
            </span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- TOASTS -->
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
    <div id="toast-confirmation" class="toast align-items-center text-bg-success border-0" role="status" aria-live="polite" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body"><i class="bi bi-check2-circle"></i> Réservation envoyée. Un courriel/SMS de confirmation suivra.</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
      </div>
    </div>
    <div id="toast-precommande-ajoutee" class="toast align-items-center text-bg-primary border-0 mt-2" role="status" aria-live="polite" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body"><i class="bi bi-bag-check"></i> Plat ajouté à votre précommande.</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>