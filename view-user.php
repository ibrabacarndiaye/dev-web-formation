<!DOCTYPE html>
<html lang="fr">
  <head>
    <title>EasyFood Reservation - Espace Client</title>

    <?php include __DIR__ . '/partials/_head.php'; ?>
  </head>

  <body>

    <?php  
      // NAVBAR
      include __DIR__ . '/partials/_navbar.php';

      // Controller pour gérer l'enregistrement JSON
      require_once __DIR__ . '/app/controllers/ReservationController.php';

      // Si formulaire envoyé (POST)
      $result = null;
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          $result = ReservationController::handleCreate();
      }
    ?>

    <!-- HERO -->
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
        <!-- FORMULAIRE DE RÉSERVATION -->
        <div class="col-12 col-lg-12">
          <section class="section-formulaire">

            <h2 class="h4 mb-3">
              <i class="bi bi-calendar-check"></i> Réserver une table
            </h2>

            <!-- AFFICHAGE DES MESSAGES -->
            <?php if ($result && !$result['ok']): ?>
              <div class="alert alert-danger">
                <strong>Des erreurs ont été détectées :</strong>
                <ul class="mb-0">
                  <?php foreach ($result['errors'] as $msg): ?>
                    <li><?= htmlspecialchars($msg) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <?php if ($result && $result['ok']): ?>
              <div class="alert alert-success">
                <i class="bi bi-check-circle"></i>
                Réservation enregistrée (ID #<?= (int)$result['data']['id'] ?>)
              </div>
            <?php endif; ?>

            <!-- FORMULAIRE (VERSION POST VERS LE BACKEND JSON) -->
            <form id="form-reservation" method="POST" class="needs-validation" novalidate>

              <!-- Nom complet -->
              <div class="mb-3">
                <label for="champ-nom-complet" class="form-label">Nom complet</label>
                <input type="text" id="champ-nom-complet" name="full_name" 
                       class="form-control" required>
                <div class="invalid-feedback">Veuillez entrer votre nom complet.</div>
              </div>

              <!-- Contact -->
              <div class="mb-3">
                <label for="champ-contact" class="form-label">Contact (Email ou Téléphone)</label>
                <input type="text" id="champ-contact" name="contact"
                       class="form-control" required>
                <div class="form-text">Utilisé uniquement pour confirmer votre réservation.</div>
                <div class="invalid-feedback">Veuillez fournir un email ou un téléphone valide.</div>
              </div>

              <!-- Date & Heure -->
              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <label for="champ-date" class="form-label">Date</label>
                  <input type="date" id="champ-date" name="date"
                         class="form-control" required>
                  <div class="invalid-feedback">Veuillez choisir une date.</div>
                </div>

                <div class="col-12 col-md-6">
                  <label for="champ-heure" class="form-label">Heure</label>
                  <input type="time" id="champ-heure" name="time"
                         class="form-control" required>
                  <div class="invalid-feedback">Veuillez choisir une heure.</div>
                </div>
              </div>

              <!-- Nombre de personnes -->
              <div class="mt-3">
                <label for="champ-personnes" class="form-label">Nombre de personnes</label>
                <select id="champ-personnes" name="guests" class="form-select" required>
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
                <textarea id="champ-notes" name="notes" class="form-control"
                          rows="2"></textarea>
              </div>

              <!-- Bouton -->
              <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-send"></i> Confirmer la réservation
                </button>
              </div>

            </form>
          </section>
        </div>
        <!-- PRÉCOMMANDE (inchangé) -->
        <!-- <div class="col-12 col-lg-6">
          <section id="bloc-precommande" class="section-formulaire">
            <h2 class="h4 mb-3"><i class="bi bi-bag-check"></i> Précommander (optionnel)</h2>

            <form id="form-precommande" class="needs-validation" novalidate>
              <div class="row g-3">

                <div class="col-12 col-md-7">
                  <label class="form-label">Plat</label>
                  <select id="select-plat" class="form-select" required>
                    <option value="" selected disabled>Choisir un plat…</option>
                    <option value="Burger Gourmet">Burger Gourmet</option>
                    <option value="Salade César">Salade César</option>
                    <option value="Tacos Spicy">Tacos Spicy</option>
                    <option value="Pizza 4 Fromages">Pizza 4 Fromages</option>
                  </select>
                </div>

                <div class="col-6 col-md-3">
                  <label class="form-label">Qté</label>
                  <input type="number" id="input-quantite" class="form-control" value="1" min="1" required>
                </div>

                <div class="col-6 col-md-2 d-grid">
                  <label class="form-label d-none d-md-block">&nbsp;</label>
                  <button class="btn btn-outline-primary" id="btn-ajouter-precommande">
                    <i class="bi bi-plus-lg"></i> Ajouter
                  </button>
                </div>

              </div>
            </form>

            <ul id="liste-precommande" class="list-group mt-3"></ul>

          </section>
        </div> -->
      </div>
    </main>

    <!-- MENU & RÉCAPITULATIF (inchangés) -->
    <?php /* Tes sections menu, modals, toasts etc. restent identiques */ ?>

    <?php include __DIR__ . '/partials/_footer.php'; ?>

  </body>
</html>