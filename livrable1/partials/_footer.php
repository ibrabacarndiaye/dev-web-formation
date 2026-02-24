<?php
/* =========================================================
   FOOTER GLOBAL — EasyFood Reservation
   Fichier : _footer.php
   Rôle   : pied de page commun à toutes les pages
   ========================================================= */
?>
<footer class="bg-dark text-light pt-4 mt-5">
  <div class="container">

    <!-- Ligne principale -->
    <div class="row g-4">

      <!-- Colonne 1 : Marque / description -->
      <div class="col-12 col-md-6 col-lg-4">
        <h5 class="mb-2">🍽️ EasyFood Reservation</h5>
        <p class="text-white-50 mb-3">
          Réservez votre table et gagnez du temps avec la précommande.
          Service rapide, fluide et fiable.
        </p>

        <!-- Réseaux (exemple) -->
        <div class="d-flex gap-3">
          <a class="text-white-50" href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a class="text-white-50" href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a class="text-white-50" href="#" aria-label="X / Twitter"><i class="bi bi-twitter-x"></i></a>
        </div>
      </div>

      <!-- Colonne 2 : Liens utiles -->
      <div class="col-6 col-md-3 col-lg-2">
        <h6 class="text-uppercase text-white-50 fw-bold">Liens</h6>
        <ul class="list-unstyled mb-0">
          <li><a class="text-white-50 text-decoration-none" href="index.php">Accueil</a></li>
          <li><a class="text-white-50 text-decoration-none" href="view-user.php">Espace Client</a></li>
          <li><a class="text-white-50 text-decoration-none" href="view-admin.php">Administration</a></li>
        </ul>
      </div>

      <!-- Colonne 3 : Contact -->
      <div class="col-6 col-md-3 col-lg-3">
        <h6 class="text-uppercase text-white-50 fw-bold">Contact</h6>
        <ul class="list-unstyled mb-0 text-white-50">
          <li><i class="bi bi-envelope"></i> support@easyfood.local</li>
          <li><i class="bi bi-telephone"></i> +1 (514) 000-0000</li>
          <li><i class="bi bi-geo-alt"></i> Québec, QC</li>
        </ul>
      </div>

      <!-- Colonne 4 : Info légale / newsletter (option) -->
      <div class="col-12 col-lg-3">
        <h6 class="text-uppercase text-white-50 fw-bold">Restez informé</h6>
        <form class="d-flex gap-2" action="#" method="post" novalidate>
          <input type="email" class="form-control form-control-sm" placeholder="Votre e‑mail" aria-label="Votre e‑mail">
          <button class="btn btn-sm btn-outline-light" type="submit">OK</button>
        </form>
      </div>
    </div>

    <!-- Ligne de séparation -->
    <hr class="border-secondary my-4">

    <!-- Bas de footer -->
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between pb-3">
      <small class="text-white-50">© <?php echo date('Y'); ?> EasyFood Reservation. Tous droits réservés.</small>

      <!-- Liens légaux -->
      <ul class="list-inline mb-0">
        <li class="list-inline-item"><a class="text-white-50 text-decoration-none" href="#">Confidentialité</a></li>
        <li class="list-inline-item"><a class="text-white-50 text-decoration-none" href="#">Conditions</a></li>
        <li class="list-inline-item"><a class="text-white-50 text-decoration-none" href="#">Cookies</a></li>
      </ul>
    </div>
  </div>
</footer>