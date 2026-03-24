    <nav id="nav-principale" class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top" aria-label="Navigation principale">
      <div class="container">
        <a class="navbar-brand nav-marque" href="index.php">EasyFood Reservation</a>
        <!-- <span class="badge bg-warning text-dark ms-2">Administrateur</span>  -->

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav-contenu"
                aria-controls="nav-contenu" aria-expanded="false" aria-label="Basculer la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div id="nav-contenu" class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a href="index.php" class="nav-link"><i class="bi bi-house-door"></i> Accueil</a>
            </li>
            <li class="nav-item">
              <a href="view-user.php" class="nav-link"><i class="bi bi-person"></i> Espace Client</a>
            </li>
            <li class="nav-item">
              <a href="view-admin.php" class="nav-link"><i class="bi bi-person"></i> Admin</a>
            </li>
          </ul>
        </div>

        <!-- Menu mobile -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>

            <div class="offcanvas-body">
                <ul class="navbar-nav">
                    <li>index.phpAccueil</a></li>
                    <li>view-user.phpRéserver</a></li>
                    <li>menu.phpMenu</a></li>
                    <li>contact.phpContact</a></li>
                </ul>
            </div>
        </div>
      </div>
    </nav>