<?php
$titre_page = 'Ajouter Paiement';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$athlete = null;
$id = $_GET['id'] ?? '';
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM athletes WHERE id_athlete = ?");
    $stmt->execute([$id]);
    $athlete = $stmt->fetch();
}
if (!$athlete && $id) {
    header('Location: verification.php');
    exit;
}

$message = '';
$success_recu = $_GET['recu'] ?? '';

if (isset($_GET['success']) && $_GET['success'] == 1 && $success_recu) {
    $message = '<div class="alert alert-success">Paiement enregistré avec succès. <a href="recu.php?numero='.urlencode($success_recu).'" target="_blank">Voir le reçu</a></div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_athlete = $_POST['id_athlete'];
    $montant = (float)$_POST['montant'];
    $mode = $_POST['mode_paiement'];
    $remarques = $_POST['remarques'] ?? '';

    $check = $pdo->prepare("SELECT solde FROM athletes WHERE id_athlete = ?");
    $check->execute([$id_athlete]);
    $athleteData = $check->fetch();

    if ($athleteData) {
        if ($montant > 0 && $montant <= $athleteData['solde']) {
            $pdo->beginTransaction();
            try {
                $numero = genererNumeroRecu();
                $stmt = $pdo->prepare("INSERT INTO paiements (numero_recu, id_athlete, montant, date_paiement, mode_paiement, id_utilisateur, remarques) VALUES (?, ?, ?, CURDATE(), ?, ?, ?)");
                $stmt->execute([$numero, $id_athlete, $montant, $mode, UTILISATEUR_ID, $remarques]);

                $stmt = $pdo->prepare("UPDATE athletes SET montant_paye = montant_paye + ? WHERE id_athlete = ?");
                $stmt->execute([$montant, $id_athlete]);

                $pdo->commit();
                // Redirection pour empêcher la soumission à nouveau
                header("Location: paiement.php?id=" . urlencode($id_athlete) . "&success=1&recu=" . urlencode($numero));
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $message = '<div class="alert alert-error">Erreur : ' . $e->getMessage() . '</div>';
            }
        } else {
            $message = '<div class="alert alert-error">Montant invalide ou supérieur au solde dû.</div>';
        }
    }
}
?>
<main class="main">
  <header class="top-bar">
    <div class="header-left">
      <i class="fas fa-bars hamburger" id="hamburgerBtn"></i>
      <span class="page-title">Ajouter un Paiement</span>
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
    <?= $message ?>
    <?php if (!$id): ?>
      <!-- Recherche d'athlète si aucun ID fourni -->
      <div class="card">
        <h3>Rechercher un sportif</h3>
        <form method="GET" action="verification.php" class="search-wrapper">
          <input type="text" name="recherche" placeholder="ID ou Téléphone" required>
          <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
        </form>
        <p class="text-muted">Utilisez la recherche pour trouver un sportif, puis cliquez sur "Ajouter Paiement".</p>
      </div>
    <?php else: ?>
      <!-- Formulaire de paiement pour un athlète spécifique -->
      <div class="card">
        <h3>Paiement pour : <?= htmlspecialchars($athlete['prenom'] . ' ' . $athlete['nom']) ?></h3>
        <div class="profile-preview" style="margin-bottom:20px;">
          <div><strong>ID :</strong> <?= $athlete['id_athlete'] ?></div>
          <div><strong>Téléphone :</strong> <?= $athlete['telephone'] ?></div>
          <div><strong>Abonnement :</strong> <?= $athlete['type_abonnement'] ?></div>
          <div><strong>Total à payer :</strong> <?= number_format($athlete['frais_inscription'] + $athlete['montant_abonnement'], 0, ',', ' ') ?> HTG</div>
          <div><strong>Déjà payé :</strong> <?= number_format($athlete['montant_paye'], 0, ',', ' ') ?> HTG</div>
          <div><strong>Solde restant :</strong> <?= number_format($athlete['solde'], 0, ',', ' ') ?> HTG</div>
        </div>

        <form method="POST">
          <input type="hidden" name="id_athlete" value="<?= $athlete['id_athlete'] ?>">
          <div style="margin-bottom:20px;">
            <label>Montant à payer (HTG)</label>
            <input type="number" step="0.01" name="montant" min="0.01" max="<?= $athlete['solde'] ?>" required>
          </div>
          <div style="margin-bottom:20px;">
            <label>Mode de paiement</label>
            <select name="mode_paiement" required>
              <option value="Espèces">Espèces</option>
              <option value="Virement Bancaire">Virement Bancaire</option>
              <option value="MonCash">MonCash</option>
              <option value="Autre">Autre</option>
            </select>
          </div>
          <div style="margin-bottom:20px;">
            <label>Remarques</label>
            <textarea name="remarques" rows="2" style="width:100%; padding:12px;"></textarea>
          </div>
          <button type="submit" class="btn-primary">Enregistrer le paiement</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>