<?php
/* ==========================================
   FOOTER SIMPLE — EasyFood Reservation
   ========================================== */
?>
<footer class="bg-dark text-light pt-4 mt-5">
  <div class="container">
    <div class="row text-center text-md-start g-3">

      <!-- Colonne 1 : Nom + description -->
      <div class="col-12 col-md-4">
        <h6 class="mb-2">🍽️ EasyFood Reservation</h6>
        <p class="text-white-50 small mb-0">
          Réservation rapide et précommande simplifiée.
        </p>
      </div>

      <!-- Colonne 2 : Liens -->
      <div class="col-6 col-md-4">
        <h6 class="text-white-50 text-uppercase small">Liens</h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="index.php" class="text-white-50 text-decoration-none">Accueil</a></li>
          <li><a href="view-user.php" class="text-white-50 text-decoration-none">Espace Client</a></li>
          <li><a href="view-admin.php" class="text-white-50 text-decoration-none">Admin</a></li>
        </ul>
      </div>

      <!-- Colonne 3 : Contact -->
      <div class="col-6 col-md-4">
        <h6 class="text-white-50 text-uppercase small">Contact</h6>
        <ul class="list-unstyled small text-white-50 mb-0">
          <li>
            Email :
            <a href="mailto:support@easyfood.local" class="text-white-50 text-decoration-none">
              support@easyfood.local
            </a>
          </li>
          <li>
            Téléphone :
            <a href="tel:+15140000000" class="text-white-50 text-decoration-none">
              +1 (514) 000‑0000
            </a>
          </li>
          <li>
            Adresse :
            <a href="https://maps.google.com/?q=Québec+QC" target="_blank" rel="noopener" class="text-white-50 text-decoration-none">
              Québec, QC
            </a>
          </li>
        </ul>
      </div>

    </div>

    <hr class="border-secondary my-3">

    <!-- Bas du footer -->
    <div class="text-center small text-white-50 pb-2">
      © <?php echo date('Y'); ?> EasyFood Reservation
    </div>
  </div>
</footer>