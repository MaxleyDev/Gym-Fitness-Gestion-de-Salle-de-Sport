<?php
$titre_page = 'Vérification';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$athlete = null;
$message = '';

// Vérifiez si une identification directe est fournie (à partir de l'icône en forme d'œil).
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM athletes WHERE id_athlete = ?");
    $stmt->execute([$_GET['id']]);
    $athlete = $stmt->fetch();
    if (!$athlete) {
        $message = '<div class="erreur">Aucun sportif trouvé avec cet ID.</div>';
    }
}
// Sinon gérer la recherche
elseif (isset($_GET['recherche']) && !empty($_GET['recherche'])) {
    $terme = $_GET['recherche'];
    $stmt = $pdo->prepare("SELECT * FROM athletes WHERE id_athlete = ? OR telephone = ?");
    $stmt->execute([$terme, $terme]);
    $athlete = $stmt->fetch();
    if (!$athlete) {
        $message = '<div class="erreur">Aucun sportif trouvé.</div>';
    }
}
?>
<main class="main">
  <header class="top-bar">...</header>
  <div class="content">
    <div class="card">
      <h3>Vérification Sportif</h3>
      <form method="GET" class="search-wrapper">
        <input type="text" name="recherche" placeholder="ID ou Téléphone" required>
        <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
      </form>
      <?= $message ?>
      <?php if ($athlete): ?>
      <div class="profile-preview">
        <div class="profile-pic"><i class="fas fa-user-circle"></i></div>
        <div class="member-name"><?= $athlete['prenom'] . ' ' . $athlete['nom'] ?></div>
        <div class="member-id"><?= $athlete['id_athlete'] ?></div>
        <div class="membership-badge"><?= $athlete['type_abonnement'] ?></div>
        <div class="finance-row"><span>Total:</span><strong><?= number_format($athlete['frais_inscription']+$athlete['montant_abonnement'],0,',',' ') ?> HTG</strong></div>
        <div class="finance-row"><span>Payé:</span><strong><?= number_format($athlete['montant_paye'],0,',',' ') ?> HTG</strong></div>
        <div class="finance-row"><span>Balance:</span><span class="balance-highlight"><?= number_format($athlete['solde'],0,',',' ') ?> HTG</span></div>
      </div>
      <div class="action-buttons">
    <a href="paiement.php?id=<?= $athlete['id_athlete'] ?>" class="btn-sm btn-green"><i class="fas fa-plus-circle"></i> Ajouter Paiement</a>
    <a href="recu.php?id=<?= $athlete['id_athlete'] ?>&dernier=1" class="btn-sm btn-blue"><i class="fas fa-print"></i> Imprimer Reçu</a>
    <a href="historique_paiements.php?id=<?= $athlete['id_athlete'] ?>" class="btn-sm btn-navy"><i class="fas fa-history"></i> Voir Historique</a>
</div>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>