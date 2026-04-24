<?php
/* ==========================================
   FOOTER  — EasyFood Reservation
   ========================================== */
?>
<footer class="bg-dark text-light pt-4 mt-5">
  <div class="container">
    <div class="row text-center text-md-start g-3">

      <div class="col-12 col-md-4">
        <h6 class="mb-2">🍽️ EasyFood</h6>
        <p class="text-white-50 small mb-0">
          Réservation et précommande simplifiée.
        </p>
      </div>

      <div class="col-6 col-md-4">
        <h6 class="text-white-50 text-uppercase small">Liens</h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="index.php" class="text-white-50 text-decoration-none">Accueil</a></li>
          <li><a href="menu.php" class="text-white-50 text-decoration-none">Menu</a></li>
          <?php if (isset($_SESSION['user'])): ?>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
              <li><a href="view-admin.php" class="text-white-50 text-decoration-none">Administration</a></li>
            <?php else: ?>
              <li><a href="view-user.php" class="text-white-50 text-decoration-none">Mes réservations</a></li>
              <li><a href="profile.php" class="text-white-50 text-decoration-none">Mon profil</a></li>
            <?php endif; ?>
          <?php else: ?>
            <li><a href="login.php" class="text-white-50 text-decoration-none">Connexion</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="col-6 col-md-4">
        <h6 class="text-white-50 text-uppercase small">Contact</h6>
        <ul class="list-unstyled small text-white-50 mb-0">
          <li>Email : support@easyfood.local</li>
          <li>Tél : +1 (514) 000-0000</li>
        </ul>
      </div>

    </div>

    <hr class="border-secondary my-3">

    <div class="text-center small text-white-50 pb-2">
      © <?= date('Y'); ?> EasyFood
    </div>
  </div>
</footer>