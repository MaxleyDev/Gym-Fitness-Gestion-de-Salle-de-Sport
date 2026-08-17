<?php
$titre_page = 'Historique des Paiements';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$id_athlete = $_GET['id'] ?? '';
if (!$id_athlete) {
    header('Location: verification.php');
    exit;
}

// Récupérer infos athlète
$stmt = $pdo->prepare("SELECT * FROM athletes WHERE id_athlete = ?");
$stmt->execute([$id_athlete]);
$athlete = $stmt->fetch();
if (!$athlete) {
    header('Location: verification.php');
    exit;
}

// Récupérer historique des paiements
$stmt = $pdo->prepare("SELECT p.*, u.prenom as agent_prenom FROM paiements p JOIN utilisateurs u ON p.id_utilisateur = u.id WHERE p.id_athlete = ? ORDER BY p.date_paiement DESC, p.date_creation DESC");
$stmt->execute([$id_athlete]);
$paiements = $stmt->fetchAll();
?>

<main class="main">
  <header class="top-bar">
    <div class="header-left">
      <i class="fas fa-bars hamburger" id="hamburgerBtn"></i>
      <span class="page-title">Historique des Paiements</span>
    </div>
    <div class="header-right">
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
    <div class="card">
      <h3>Sportif : <?= htmlspecialchars($athlete['prenom'] . ' ' . $athlete['nom']) ?> (ID: <?= $athlete['id_athlete'] ?>)</h3>
      <div style="margin-bottom:20px;">
        <strong>Téléphone :</strong> <?= $athlete['telephone'] ?><br>
        <strong>Abonnement :</strong> <?= $athlete['type_abonnement'] ?><br>
        <strong>Solde actuel :</strong> <?= number_format($athlete['solde'], 0, ',', ' ') ?> HTG
      </div>

      <h4>Liste des paiements</h4>
      <?php if (count($paiements) > 0): ?>
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>N° Reçu</th>
                <th>Date</th>
                <th>Montant</th>
                <th>Mode</th>
                <th>Agent</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($paiements as $p): ?>
                <tr>
                  <td><?= $p['numero_recu'] ?></td>
                  <td><?= date('d/m/Y', strtotime($p['date_paiement'])) ?></td>
                  <td><?= number_format($p['montant'], 0, ',', ' ') ?> HTG</td>
                  <td><?= $p['mode_paiement'] ?></td>
                  <td><?= $p['agent_prenom'] ?></td>
                  <td>
                    <a href="recu.php?numero=<?= urlencode($p['numero_recu']) ?>" target="_blank" class="btn-icon" title="Voir reçu"><i class="fas fa-print"></i></a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p>Aucun paiement enregistré pour ce sportif.</p>
      <?php endif; ?>

      <div style="margin-top:20px;">
        <a href="verification.php?recherche=<?= urlencode($athlete['id_athlete']) ?>" class="btn-sm btn-blue"><i class="fas fa-arrow-left"></i> Retour à la vérification</a>
        <a href="paiement.php?id=<?= $athlete['id_athlete'] ?>" class="btn-sm btn-green"><i class="fas fa-plus"></i> Nouveau paiement</a>
      </div>
    </div>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>