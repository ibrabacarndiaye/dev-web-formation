<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>EasyFood Reservation - Administration</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- <style>
      :root{
        --primary:#e63946;
        --dark:#111827;
      }

      /* Marque */
      .nav-marque{font-weight:700; letter-spacing:.2px;}

      /* Badges de statut */
      .badge-statut{font-weight:600;}
      .statut-confirmee{background:#d1e7dd;color:#0f5132;}
      .statut-attente{background:#fff3cd;color:#664d03;}
      .statut-annulee{background:#f8d7da;color:#842029;}

      /* Puces couleur devant le badge */
      .puce{width:8px;height:8px;display:inline-block;border-radius:50%;margin-right:.35rem;vertical-align:middle;}
      .puce-success{background:#198754;}
      .puce-warning{background:#ffc107;}
      .puce-danger{background:#dc3545;}

      /* Tableau */
      .table thead th{white-space:nowrap;}
      .table-hover tbody tr:hover{background:#f9fafb;}

      /* Cartes compteur (KPI) */
      .carte-kpi{border:1px solid #eee;border-radius:.75rem;}
      .kpi-icone{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:#f1f3f5;color:#495057;}

      /* Offcanvas filtre */
      .offcanvas-header{border-bottom:1px solid #eee;}
      .offcanvas-footer{border-top:1px solid #eee;}

      /* Accessibilité focus */
      a, button{outline-color:var(--primary);}
    </style> -->
  </head>
  <body>

    <!-- NAVBAR -->
     <?php include __DIR__ . '/partials/_navbar.php'; ?>

    <!-- EN-TÊTE & OUTILS -->
    <header id="entete-admin" class="bg-light py-3 border-bottom">
      <div class="container d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
        <div>
          <h1 class="h3 mb-1">Gestion des réservations</h1>
          <p class="text-muted mb-0">Visualisez, filtrez et gérez les réservations en temps réel.</p>
        </div>
        <div class="d-flex gap-2">
          <!-- Bouton filtre -->
          <button id="btn-ouvrir-filtres" class="btn btn-outline-secondary" data-bs-toggle="offcanvas" data-bs-target="#panneau-filtres" aria-controls="panneau-filtres">
            <i class="bi bi-funnel"></i> Filtres
          </button>
          <!-- Bouton ajouter -->
          <button id="btn-nouvelle-reservation" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nouvelle réservation
          </button>
        </div>
      </div>
    </header>

    <!-- KPIs -->
    <section id="section-kpi" class="container my-4">
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="p-3 carte-kpi d-flex align-items-center gap-3">
            <div class="kpi-icone"><i class="bi bi-list-check"></i></div>
            <div>
              <div class="text-muted small">Total</div>
              <div id="kpi-total" class="h5 mb-0">0</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="p-3 carte-kpi d-flex align-items-center gap-3">
            <div class="kpi-icone"><i class="bi bi-check2-circle text-success"></i></div>
            <div>
              <div class="text-muted small">Confirmées</div>
              <div id="kpi-confirmees" class="h5 mb-0">0</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="p-3 carte-kpi d-flex align-items-center gap-3">
            <div class="kpi-icone"><i class="bi bi-hourglass-split text-warning"></i></div>
            <div>
              <div class="text-muted small">En attente</div>
              <div id="kpi-en-attente" class="h5 mb-0">0</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="p-3 carte-kpi d-flex align-items-center gap-3">
            <div class="kpi-icone"><i class="bi bi-x-circle text-danger"></i></div>
            <div>
              <div class="text-muted small">Annulées</div>
              <div id="kpi-annulees" class="h5 mb-0">0</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- BARRE D'ACTIONS RAPIDES -->
    <section id="barre-actions" class="container mb-3">
      <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
        <!-- Recherche globale -->
        <div class="input-group" style="max-width:420px">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input id="recherche-tableau" type="search" class="form-control" placeholder="Rechercher (nom, contact, heure, statut)…" aria-label="Recherche dans le tableau">
        </div>

        <!-- Tri rapide -->
        <div class="d-flex gap-2">
          <button class="btn btn-outline-secondary btn-sm" data-sort="nom" aria-label="Trier par nom">
            <i class="bi bi-arrow-down-up"></i> Nom
          </button>
          <button class="btn btn-outline-secondary btn-sm" data-sort="heure" aria-label="Trier par heure">
            <i class="bi bi-clock"></i> Heure
          </button>
          <button class="btn btn-outline-secondary btn-sm" data-sort="statut" aria-label="Trier par statut">
            <i class="bi bi-ui-checks"></i> Statut
          </button>
        </div>
      </div>
    </section>

    <!-- TABLEAU ADMIN -->
    <main id="zone-tableau" class="container mb-5">
      <div class="table-responsive">
        <table id="tableau-reservations" class="table table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th scope="col">Nom</th>
              <th scope="col">Contact</th>
              <th scope="col">Personnes</th>
              <th scope="col">Heure</th>
              <th scope="col">Statut</th>
              <th scope="col" class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody id="tbody-reservations">
            <!-- Lignes injectées en JS -->
          </tbody>
        </table>
      </div>
    </main>

    <!-- OFFCANVAS FILTRES -->
    <div id="panneau-filtres" class="offcanvas offcanvas-end" tabindex="-1" aria-labelledby="libelle-panneau-filtres">
      <div class="offcanvas-header">
        <h5 id="libelle-panneau-filtres"><i class="bi bi-funnel"></i> Filtres</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
      </div>
      <div class="offcanvas-body">
        <div class="mb-3">
          <label for="filtre-statut" class="form-label">Statut</label>
          <select id="filtre-statut" class="form-select">
            <option value="">Tous</option>
            <option value="Confirmée">Confirmée</option>
            <option value="En attente">En attente</option>
            <option value="Annulée">Annulée</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="filtre-plage-horaire" class="form-label">Plage horaire</label>
          <select id="filtre-plage-horaire" class="form-select">
            <option value="">Toutes</option>
            <option value="early">Avant 19h</option>
            <option value="prime">19h00–20h00</option>
            <option value="late">Après 20h</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="filtre-date" class="form-label">Date du jour</label>
          <input id="filtre-date" type="date" class="form-control" />
          <div class="form-text">Par défaut, non filtré (données statiques d’exemple).</div>
        </div>

        <div class="mb-3">
          <label for="filtre-min-personnes" class="form-label">Taille de groupe</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-people"></i></span>
            <input id="filtre-min-personnes" type="number" min="1" class="form-control" placeholder="Min. personnes (ex: 4)" />
          </div>
        </div>
      </div>
      <div class="offcanvas-footer p-3 d-grid gap-2">
        <button id="btn-reinitialiser-filtres" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i> Réinitialiser</button>
        <button class="btn btn-primary" data-bs-dismiss="offcanvas"><i class="bi bi-check2"></i> Appliquer</button>
      </div>
    </div>

    <!-- MODALE : VOIR / MODIFIER -->
    <div id="modal-reservation" class="modal fade" tabindex="-1" aria-labelledby="libelle-modal-reservation" aria-hidden="true">
      <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
          <form id="form-reservation-admin">
            <div class="modal-header">
              <h5 id="libelle-modal-reservation" class="modal-title">Détails de la réservation</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
              <!-- Champs éditables -->
              <input type="hidden" id="champ-id" />
              <div class="mb-3">
                <label for="champ-nom" class="form-label">Nom</label>
                <input id="champ-nom" type="text" class="form-control" required />
              </div>
              <div class="mb-3">
                <label for="champ-contact" class="form-label">Contact</label>
                <input id="champ-contact" type="text" class="form-control" required />
              </div>
              <div class="row g-3">
                <div class="col-6">
                  <label for="champ-personnes" class="form-label">Personnes</label>
                  <input id="champ-personnes" type="number" class="form-control" min="1" required />
                </div>
                <div class="col-6">
                  <label for="champ-heure" class="form-label">Heure</label>
                  <input id="champ-heure" type="time" class="form-control" required />
                </div>
              </div>
              <div class="mt-3">
                <label for="champ-statut" class="form-label">Statut</label>
                <select id="champ-statut" class="form-select">
                  <option>Confirmée</option>
                  <option>En attente</option>
                  <option>Annulée</option>
                </select>
              </div>
              <div class="mt-3">
                <label for="champ-notes" class="form-label">Notes</label>
                <textarea id="champ-notes" class="form-control" rows="2" placeholder="Allergies, préférence de table, etc."></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
              <button id="btn-enregistrer" type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- TOASTS -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
      <div id="toast-sauvegarde" class="toast align-items-center text-bg-success border-0" role="status" aria-live="polite" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body"><i class="bi bi-check2-circle"></i> Modifications enregistrées.</div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
        </div>
      </div>
      <div id="toast-suppression" class="toast align-items-center text-bg-danger border-0 mt-2" role="status" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body"><i class="bi bi-trash"></i> Réservation supprimée.</div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> 

   <!-- Script : gestion des données et interactions -->
    <script>
      // Exemples de données
      const reservations = [
        { id: 1, nom: "Marie Dupont", contact: "marie@example.com", personnes: 2, heure: "19:00", statut: "Confirmée", notes: "Allergie aux noix" },
        { id: 2, nom: "Alex Moreau", contact: "alex@gmail.com", people: 4, heure: "20:30", statut: "En attente", notes: "" },
        { id: 3, nom: "Samir Diallo", contact: "514-000-1234", personnes: 1, heure: "18:15", statut: "Annulée", notes: "Préfère une table en terrasse" }
      ].map(r => ({ ...r, personnes: r.personnes ?? r.people })); // normalise la clé personnes

      // État UI
      let triCourant = { cle: null, asc: true };
      let filtres = { statut: "", plage: "", minPersonnes: "", date: "" };
      let rechercheTexte = "";

      // Références DOM
      const tbodyReservations   = document.getElementById("tbody-reservations");
      const kpiTotal            = document.getElementById("kpi-total");
      const kpiConfirmees       = document.getElementById("kpi-confirmees");
      const kpiEnAttente        = document.getElementById("kpi-en-attente");
      const kpiAnnulees         = document.getElementById("kpi-annulees");

      const inputRecherche      = document.getElementById("recherche-tableau");
      const selFiltreStatut     = document.getElementById("filtre-statut");
      const selFiltrePlage      = document.getElementById("filtre-plage-horaire");
      const inputFiltreDate     = document.getElementById("filtre-date");
      const inputFiltreMinPers  = document.getElementById("filtre-min-personnes");
      const btnReinitFiltres    = document.getElementById("btn-reinitialiser-filtres");

      const toastSauvegarde = new bootstrap.Toast(document.getElementById("toast-sauvegarde"), { delay: 2000 });
      const toastSuppression = new bootstrap.Toast(document.getElementById("toast-suppression"), { delay: 2000 });

      const modalReservationEl = document.getElementById("modal-reservation");
      const modalReservation = new bootstrap.Modal(modalReservationEl);
      const formReservationAdmin = document.getElementById("form-reservation-admin");

      // Champs modale
      const champId         = document.getElementById("champ-id");
      const champNom        = document.getElementById("champ-nom");
      const champContact    = document.getElementById("champ-contact");
      const champPersonnes  = document.getElementById("champ-personnes");
      const champHeure      = document.getElementById("champ-heure");
      const champStatut     = document.getElementById("champ-statut");
      const champNotes      = document.getElementById("champ-notes");
      const labelModal      = document.getElementById("libelle-modal-reservation");
      const btnEnregistrer  = document.getElementById("btn-enregistrer");

      // Boutons
      const btnNouvelleReservation = document.getElementById("btn-nouvelle-reservation");

      // ---------------------------
      // Fonctions utilitaires
      // ---------------------------

      // Rend un badge de statut avec une puce colorée
      function rendreBadgeStatut(statut) {
        let cls = "statut-attente", puce = "puce-warning", label = statut;
        if (statut === "Confirmée") { cls = "statut-confirmee"; puce = "puce-success"; }
        if (statut === "Annulée")   { cls = "statut-annulee";   puce = "puce-danger"; }
        return `<span class="badge badge-statut ${cls}">
                  <span class="puce ${puce}"></span>${label}
                </span>`;
      }

      // Convertit HH:MM en minutes pour trier/filtrer
      function heureEnMinutes(hhmm) {
        const [h, m] = hhmm.split(":").map(Number);
        return (h * 60) + m;
      }

      // Applique les filtres + recherche
      function appliquerFiltres(list) {
        return list.filter(r => {
          // Filtre statut
          if (filtres.statut && r.statut !== filtres.statut) return false;

          // Filtre plage horaire
          const mins = heureEnMinutes(r.heure);
          if (filtres.plage === "early" && !(mins < 19*60)) return false;
          if (filtres.plage === "prime" && !(mins >= 19*60 && mins <= 20*60)) return false;
          if (filtres.plage === "late"  && !(mins > 20*60)) return false;

          // Filtre nombre de personnes
          if (filtres.minPersonnes && r.personnes < Number(filtres.minPersonnes)) return false;

          // Recherche globale (nom, contact, heure, statut, personnes)
          if (rechercheTexte) {
            const q = rechercheTexte.toLowerCase();
            const blob = `${r.nom} ${r.contact} ${r.heure} ${r.statut} ${r.personnes}`.toLowerCase();
            if (!blob.includes(q)) return false;
          }

          return true;
        });
      }

      // Tri
      function trierListe(list) {
        const { cle, asc } = triCourant;
        if (!cle) return list;
        const signe = asc ? 1 : -1;

        return [...list].sort((a, b) => {
          let va = a[cle], vb = b[cle];

          if (cle === "heure") {
            va = heureEnMinutes(a.heure); vb = heureEnMinutes(b.heure);
          } else if (["nom","statut","contact"].includes(cle)) {
            va = String(va).toLowerCase(); vb = String(vb).toLowerCase();
          } else if (cle === "personnes") {
            va = Number(va); vb = Number(vb);
          }

          if (va < vb) return -1 * signe;
          if (va > vb) return  1 * signe;
          return 0;
        });
      }

      // Rendu des lignes du tableau
      function rendreTableau() {
        const filtresAppliques = appliquerFiltres(reservations);
        const triées = trierListe(filtresAppliques);

        tbodyReservations.innerHTML = triées.map(r => `
          <tr>
            <td>${r.nom}</td>
            <td>${r.contact}</td>
            <td>${r.personnes}</td>
            <td>${r.heure}</td>
            <td>${rendreBadgeStatut(r.statut)}</td>
            <td class="text-end">
              <div class="btn-group" role="group" aria-label="Actions">
                <button class="btn btn-sm btn-info text-white" data-action="voir" data-id="${r.id}">
                  <i class="bi bi-eye"></i> Voir
                </button>
                <button class="btn btn-sm btn-warning text-dark" data-action="modifier" data-id="${r.id}">
                  <i class="bi bi-pencil-square"></i> Modifier
                </button>
                <button class="btn btn-sm btn-danger" data-action="supprimer" data-id="${r.id}">
                  <i class="bi bi-trash"></i> Supprimer
                </button>
              </div>
            </td>
          </tr>
        `).join("");

        // Met à jour les KPI (toujours sur l’ensemble des réservations)
        kpiTotal.textContent      = reservations.length;
        kpiConfirmees.textContent = reservations.filter(r => r.statut === "Confirmée").length;
        kpiEnAttente.textContent  = reservations.filter(r => r.statut === "En attente").length;
        kpiAnnulees.textContent   = reservations.filter(r => r.statut === "Annulée").length;
      }

      // Ouvre la modale (voir/modifier)
      function ouvrirModale(id, modeEdition = false) {
        const r = reservations.find(x => x.id === id);
        if (!r) return;

        champId.value        = r.id;
        champNom.value       = r.nom;
        champContact.value   = r.contact;
        champPersonnes.value = r.personnes;
        champHeure.value     = r.heure;
        champStatut.value    = r.statut;
        champNotes.value     = r.notes || "";

        labelModal.textContent = modeEdition ? "Modifier la réservation" : "Détails de la réservation";

        // Lecture seule si juste "Voir"
        [champNom, champContact, champPersonnes, champHeure, champStatut, champNotes].forEach(el => el.disabled = !modeEdition);
        btnEnregistrer.style.display = modeEdition ? "" : "none";

        modalReservation.show();
      }

      // ---------------------------
      // Écouteurs d’événements
      // ---------------------------

      // Enregistre (depuis la modale)
      formReservationAdmin.addEventListener("submit", (e) => {
        e.preventDefault();
        const id = Number(champId.value);
        const idx = reservations.findIndex(x => x.id === id);
        if (idx >= 0) {
          reservations[idx] = {
            ...reservations[idx],
            nom: champNom.value.trim(),
            contact: champContact.value.trim(),
            personnes: Number(champPersonnes.value),
            heure: champHeure.value,
            statut: champStatut.value,
            notes: champNotes.value.trim()
          };
          rendreTableau();
          modalReservation.hide();
          toastSauvegarde.show();
        }
      });

      // Gestion des clics sur le tableau (délégation)
      tbodyReservations.addEventListener("click", (e) => {
        const btn = e.target.closest("button[data-action]");
        if (!btn) return;
        const id = Number(btn.getAttribute("data-id"));
        const action = btn.getAttribute("data-action");

        if (action === "voir") {
          ouvrirModale(id, false);
        } else if (action === "modifier") {
          ouvrirModale(id, true);
        } else if (action === "supprimer") {
          if (confirm("Supprimer cette réservation ?")) {
            const idx = reservations.findIndex(r => r.id === id);
            if (idx >= 0) {
              reservations.splice(idx, 1);
              rendreTableau();
              toastSuppression.show();
            }
          }
        }
      });

      // Recherche
      inputRecherche.addEventListener("input", () => {
        rechercheTexte = inputRecherche.value.trim();
        rendreTableau();
      });

      // Tri rapide (boutons)
      document.querySelectorAll('button[data-sort]').forEach(btn => {
        btn.addEventListener("click", () => {
          const cle = btn.getAttribute("data-sort"); // "nom" | "heure" | "statut"
          if (triCourant.cle === cle) {
            triCourant.asc = !triCourant.asc;
          } else {
            triCourant.cle = cle;
            triCourant.asc = true;
          }
          rendreTableau();
        });
      });

      // Filtres (offcanvas)
      selFiltreStatut.addEventListener("change", () => { filtres.statut = selFiltreStatut.value; rendreTableau(); });
      selFiltrePlage .addEventListener("change", () => { filtres.plage  = selFiltrePlage.value;  rendreTableau(); });
      inputFiltreMinPers.addEventListener("input", () => { filtres.minPersonnes = inputFiltreMinPers.value; rendreTableau(); });
      inputFiltreDate .addEventListener("change", () => { filtres.date  = inputFiltreDate.value;  rendreTableau(); });

      // Réinitialiser filtres
      btnReinitFiltres.addEventListener("click", () => {
        filtres = { statut:"", plage:"", minPersonnes:"", date:"" };
        selFiltreStatut.value = "";
        selFiltrePlage.value = "";
        inputFiltreMinPers.value = "";
        inputFiltreDate.value = "";
        inputRecherche.value = "";
        rechercheTexte = "";
        triCourant = { cle: null, asc: true };
        rendreTableau();
      });

      // Bouton "Nouvelle réservation" (démo)
      btnNouvelleReservation.addEventListener("click", () => {
        const nextId = Math.max(0, ...reservations.map(r => r.id)) + 1;
        const demo = { id: nextId, nom: "Nouveau client", contact: "client@example.com", personnes: 2, heure: "19:45", statut: "En attente", notes: "" };
        reservations.unshift(demo);
        rendreTableau();
        ouvrirModale(demo.id, true);
      });

      // Initialisation
      rendreTableau();
    </script> 
    <div>
      <?php include __DIR__ . '/partials/_footer.php'; ?>
    </div>    
  </body>
</html>