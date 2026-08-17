<?php
$titre_page = 'Reçus';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$receipt = null;
$error = '';

if (isset($_GET['numero']) && !empty($_GET['numero'])) {
    $numero = $_GET['numero'];
    $stmt = $pdo->prepare("SELECT p.*, a.nom, a.prenom, a.telephone, a.type_abonnement, a.frais_inscription, a.montant_abonnement, a.montant_paye, a.solde, u.prenom as agent_prenom 
                           FROM paiements p 
                           JOIN athletes a ON p.id_athlete = a.id_athlete 
                           JOIN utilisateurs u ON p.id_utilisateur = u.id 
                           WHERE p.numero_recu = ?");
    $stmt->execute([$numero]);
    $receipt = $stmt->fetch();
    if (!$receipt) {
        $error = "Reçu introuvable.";
    }
} elseif (isset($_GET['id']) && !empty($_GET['id'])) {
    // Afficher le dernier reçu pour cet athlète
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT p.*, a.nom, a.prenom, a.telephone, a.type_abonnement, a.frais_inscription, a.montant_abonnement, a.montant_paye, a.solde, u.prenom as agent_prenom 
                           FROM paiements p 
                           JOIN athletes a ON p.id_athlete = a.id_athlete 
                           JOIN utilisateurs u ON p.id_utilisateur = u.id 
                           WHERE p.id_athlete = ? 
                           ORDER BY p.date_creation DESC LIMIT 1");
    $stmt->execute([$id]);
    $receipt = $stmt->fetch();
    if (!$receipt) {
        $error = "Aucun reçu trouvé pour ce sportif.";
    }
}
?>

<main class="main">
  <header class="top-bar">
    <div class="header-left">
      <i class="fas fa-bars hamburger" id="hamburgerBtn"></i>
      <span class="page-title">Reçus</span>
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
      <h3>Rechercher un reçu</h3>
      <form method="GET" class="search-wrapper" style="margin-bottom:20px;">
        <input type="text" name="numero" placeholder="Numéro de reçu (ex: RECU-20260114-001)" value="<?= htmlspecialchars($_GET['numero'] ?? '') ?>">
        <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
      </form>
      
      <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
      <?php endif; ?>

      <?php if ($receipt): ?>
        <div class="receipt-display" style="border:1px dashed #aaa; padding:20px; max-width:350px; margin:0 auto;">
          <div style="text-align:center;">
            <i class="fas fa-dumbbell" style="font-size:24px;"></i>
            <h2>GYM FITNESS</h2>
            <p>Reçu N° <?= $receipt['numero_recu'] ?></p>
          </div>
          <hr style="border-top:1px dashed #aaa;">
          <p><strong>Date:</strong> <?= $receipt['date_paiement'] ?></p>
          <p><strong>ID:</strong> <?= $receipt['id_athlete'] ?></p>
          <p><strong>Nom:</strong> <?= $receipt['prenom'] . ' ' . $receipt['nom'] ?></p>
          <p><strong>Téléphone:</strong> <?= $receipt['telephone'] ?></p>
          <p><strong>Abonnement:</strong> <?= $receipt['type_abonnement'] ?></p>
          <p><strong>Total:</strong> <?= number_format($receipt['frais_inscription']+$receipt['montant_abonnement'],0,',',' ') ?> HTG</p>
          <p><strong>Montant payé:</strong> <?= number_format($receipt['montant'],0,',',' ') ?> HTG</p>
          <p><strong>Balance restante:</strong> <?= number_format($receipt['solde'],0,',',' ') ?> HTG</p>
          <hr style="border-top:1px dashed #aaa;">
          <p>Enregistré par: <?= $receipt['agent_prenom'] ?></p>
          <p style="text-align:center;">Merci de votre confiance!</p>
          <button onclick="window.print()" style="width:100%; margin-top:15px; padding:10px; background:#1B3B6F; color:white; border:none; border-radius:6px;"><i class="fas fa-print"></i> Imprimer</button>
        </div>
      <?php elseif (!$error && !isset($_GET['numero']) && !isset($_GET['id'])): ?>
        <p class="text-muted">Entrez un numéro de reçu pour l'afficher.</p>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>