<?php
$titre_page = 'Rapports';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
verifierAcces(['Administrateur']);

$debut = $_GET['debut'] ?? date('Y-m-01');
$fin = $_GET['fin'] ?? date('Y-m-d');

// Inscriptions
$stmt_inscriptions = $pdo->prepare("SELECT COUNT(*) as nb, SUM(frais_inscription) as total_frais FROM athletes WHERE date_enregistrement BETWEEN ? AND ?");
$stmt_inscriptions->execute([$debut, $fin]);
$stats_inscription = $stmt_inscriptions->fetch();

// Liste des nouveaux inscrits
$liste_inscriptions = $pdo->prepare("SELECT id_athlete, nom, prenom, telephone, date_enregistrement, frais_inscription FROM athletes WHERE date_enregistrement BETWEEN ? AND ? ORDER BY date_enregistrement DESC");
$liste_inscriptions->execute([$debut, $fin]);
$inscriptions = $liste_inscriptions->fetchAll();

// Paiements
$stmt_paiements = $pdo->prepare("SELECT COUNT(*) as nb, SUM(montant) as total FROM paiements WHERE date_paiement BETWEEN ? AND ?");
$stmt_paiements->execute([$debut, $fin]);
$stats_paiement = $stmt_paiements->fetch();

// Paiements par méthode
$paiements_par_methode = $pdo->prepare("SELECT mode_paiement, COUNT(*) as nb, SUM(montant) as total FROM paiements WHERE date_paiement BETWEEN ? AND ? GROUP BY mode_paiement");
$paiements_par_methode->execute([$debut, $fin]);
$methodes = $paiements_par_methode->fetchAll();

// Soldes impayés
$soldes = $pdo->query("SELECT COUNT(*) as nb, SUM(solde) as total FROM athletes WHERE solde > 0")->fetch();
$liste_soldes = $pdo->query("SELECT id_athlete, nom, prenom, telephone, solde FROM athletes WHERE solde > 0 ORDER BY solde DESC")->fetchAll();

// Global stats
$total_athletes = $pdo->query("SELECT COUNT(*) FROM athletes")->fetchColumn();
$actifs = $pdo->query("SELECT COUNT(*) FROM athletes WHERE statut_compte = 'Actif'")->fetchColumn();
$expires = $pdo->query("SELECT COUNT(*) FROM athletes WHERE statut_compte = 'Expiré'")->fetchColumn();
?>

<main class="main">
  <header class="top-bar">
    <div class="header-left">
      <i class="fas fa-bars hamburger" id="hamburgerBtn"></i>
      <span class="page-title">Rapports Généraux</span>
    </div>
    <div class="header-right">
      <div class="user-profile" id="profileDropdownBtn">
        <div class="avatar"><?= strtoupper(substr($utilisateur_connecte['prenom'],0,1)) ?></div>
        <span class="user-name"><?= $utilisateur_connecte['prenom'] ?> <i class="fas fa-chevron-down"></i></span>
      </div>
      <div class="dropdown-content" id="profileDropdown">
        <a href="profil.php"><i class="fas fa-user-circle"></i> Mon Profil</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
      </div>
    </div>
  </header>

  <div class="content">
    <div class="card">
      <form method="GET" style="display:flex; gap:10px; margin-bottom:20px;">
        <input type="date" name="debut" value="<?= $debut ?>">
        <input type="date" name="fin" value="<?= $fin ?>">
        <button type="submit" class="search-btn">Filtrer</button>
      </form>

      <h3>Résumé Global (instantané)</h3>
      <div class="stats-grid" style="margin-bottom:20px;">
        <div class="stat-card bg-navy"><i class="fas fa-user"></i><div class="stat-value"><?= $total_athletes ?></div><div class="stat-label">Total Sportifs</div></div>
        <div class="stat-card bg-blue"><i class="fas fa-user-friends"></i><div class="stat-value"><?= $actifs ?></div><div class="stat-label">Actifs</div></div>
        <div class="stat-card bg-red"><i class="fas fa-exclamation-triangle"></i><div class="stat-value"><?= $expires ?></div><div class="stat-label">Expirés</div></div>
        <div class="stat-card bg-green"><i class="fas fa-coins"></i><div class="stat-value"><?= number_format($soldes['total'],0,',',' ') ?> HTG</div><div class="stat-label">Soldes Impayés</div></div>
      </div>

      <h3>Période du <?= $debut ?> au <?= $fin ?></h3>
      
      <div class="two-col" style="margin-bottom:20px;">
        <div class="card" style="padding:15px;">
          <h4>Inscriptions</h4>
          <p><strong>Nombre :</strong> <?= $stats_inscription['nb'] ?></p>
          <p><strong>Frais d'inscription perçus :</strong> <?= number_format($stats_inscription['total_frais'],0,',',' ') ?> HTG</p>
          <?php if ($inscriptions): ?>
            <table style="margin-top:10px; width:100%;">
              <thead><tr><th>ID</th><th>Nom</th><th>Date</th><th>Frais</th></tr></thead>
              <tbody>
                <?php foreach($inscriptions as $i): ?>
                <tr><td><?= $i['id_athlete'] ?></td><td><?= $i['prenom'].' '.$i['nom'] ?></td><td><?= $i['date_enregistrement'] ?></td><td><?= $i['frais_inscription'] ?> HTG</td></tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
        <div class="card" style="padding:15px;">
          <h4>Paiements</h4>
          <p><strong>Total reçu :</strong> <?= number_format($stats_paiement['total'],0,',',' ') ?> HTG (<?= $stats_paiement['nb'] ?> transactions)</p>
          <p><strong>Par méthode :</strong></p>
          <ul>
            <?php foreach($methodes as $m): ?>
              <li><?= $m['mode_paiement'] ?>: <?= number_format($m['total'],0,',',' ') ?> HTG (<?= $m['nb'] ?>)</li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="card">
        <h4>Soldes impayés</h4>
        <p><strong>Nombre de sportifs avec solde :</strong> <?= $soldes['nb'] ?></p>
        <p><strong>Montant total dû :</strong> <?= number_format($soldes['total'],0,',',' ') ?> HTG</p>
        <?php if ($liste_soldes): ?>
          <table style="margin-top:10px; width:100%;">
            <thead><tr><th>ID</th><th>Nom</th><th>Téléphone</th><th>Solde</th></tr></thead>
            <tbody>
              <?php foreach($liste_soldes as $s): ?>
              <tr><td><?= $s['id_athlete'] ?></td><td><?= $s['prenom'].' '.$s['nom'] ?></td><td><?= $s['telephone'] ?></td><td><?= number_format($s['solde'],0,',',' ') ?> HTG</td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>