<?php
$titre_page = 'Tableau de Bord';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Statistiques
$total_athletes = $pdo->query("SELECT COUNT(*) FROM athletes")->fetchColumn();
$actifs = $pdo->query("SELECT COUNT(*) FROM athletes WHERE statut_compte = 'Actif'")->fetchColumn();
$expires = $pdo->query("SELECT COUNT(*) FROM athletes WHERE statut_compte = 'Expiré'")->fetchColumn();
$paiements_jour = $pdo->query("SELECT COALESCE(SUM(montant),0) FROM paiements WHERE DATE(date_paiement) = CURDATE()")->fetchColumn();

// Derniers athlètes
$derniers = $pdo->query("SELECT id_athlete, nom, prenom, telephone, type_abonnement, statut_compte, solde FROM athletes ORDER BY date_enregistrement DESC LIMIT 5")->fetchAll();
?>
<main class="main">
  <header class="top-bar">
    <div class="header-left">
      <i class="fas fa-bars hamburger" id="hamburgerBtn"></i>
      <span class="page-title">Tableau de Bord</span>
    </div>
    <div class="header-right">
      <i class="far fa-bell"></i>
      <div class="user-profile" id="profileDropdownBtn">
        <div class="avatar"><?= strtoupper(substr($utilisateur_connecte['prenom'],0,1)) ?></div>
        <span class="user-name"><?= $utilisateur_connecte['prenom'] ?> <i class="fas fa-chevron-down" style="font-size:0.8rem; margin-left:5px;"></i></span>
      </div>
      <div class="dropdown-content" id="profileDropdown">
        <a href="profil.php"><i class="fas fa-user-circle"></i> Mon Profil</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
      </div>
    </div>
  </header>

  <div class="content">
    <div class="stats-grid">
      <div class="stat-card bg-navy"><i class="fas fa-user"></i><div class="stat-value"><?= $total_athletes ?></div><div class="stat-label">Total Sportifs</div></div>
      <div class="stat-card bg-blue"><i class="fas fa-user-friends"></i><div class="stat-value"><?= $actifs ?></div><div class="stat-label">Sportifs Actifs</div></div>
      <div class="stat-card bg-red"><i class="fas fa-exclamation-triangle"></i><div class="stat-value"><?= $expires ?></div><div class="stat-label">Abonnements Expirés</div></div>
      <div class="stat-card bg-green"><i class="fas fa-money-bill-wave"></i><div class="stat-value"><?= number_format($paiements_jour,0,',',' ') ?> HTG</div><div class="stat-label">Paiements du Jour</div></div>
    </div>

    <div class="quick-actions">
      <a href="inscription.php" class="quick-btn"><i class="fas fa-user-plus"></i> + Inscription</a>
      <a href="gestion_athletes.php" class="quick-btn"><i class="fas fa-users-cog"></i> Gestion Sportif</a>
      <a href="verification.php" class="quick-btn"><i class="fas fa-check-double"></i> Vérification</a>
      <a href="paiement.php" class="quick-btn"><i class="fas fa-hand-holding-usd"></i> Paiement</a>
      <?php if (EST_ADMIN): ?><a href="utilisateurs.php" class="quick-btn"><i class="fas fa-user"></i> Utilisateurs</a><?php endif; ?>
    </div>

    <div class="card">
      <h3 style="margin-bottom:12px; color:#1B3B6F;">Derniers Sportifs Inscrits</h3>
      <div class="table-container">
        <table>
          <thead><tr><th>ID</th><th>Nom</th><th>Téléphone</th><th>Abonnement</th><th>Statut</th><th>Balance</th></tr></thead>
          <tbody>
            <?php foreach ($derniers as $a): ?>
            <tr>
              <td><?= $a['id_athlete'] ?></td>
              <td><?= $a['prenom'] . ' ' . $a['nom'] ?></td>
              <td><?= $a['telephone'] ?></td>
              <td><?= $a['type_abonnement'] ?></td>
              <td><span class="status-pill <?= $a['statut_compte'] == 'Actif' ? 'status-actif' : 'status-expire' ?>"><?= $a['statut_compte'] ?></span></td>
              <td><?= number_format($a['solde'],0,',',' ') ?> HTG</td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>