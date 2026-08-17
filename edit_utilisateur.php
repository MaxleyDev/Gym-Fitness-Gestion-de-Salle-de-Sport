<?php
$titre_page = 'Modifier Utilisateur';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
verifierAcces(['Administrateur']);

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: utilisateurs.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];
    $courriel = $_POST['courriel'];
    $role = $_POST['role'];
    $statut = $_POST['statut'];
    $mot_de_passe = $_POST['mot_de_passe'];

    if (!empty($mot_de_passe)) {
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE utilisateurs SET nom=?, prenom=?, telephone=?, courriel=?, role=?, statut=?, mot_de_passe=? WHERE id=?");
        $stmt->execute([$nom, $prenom, $telephone, $courriel, $role, $statut, $hash, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE utilisateurs SET nom=?, prenom=?, telephone=?, courriel=?, role=?, statut=? WHERE id=?");
        $stmt->execute([$nom, $prenom, $telephone, $courriel, $role, $statut, $id]);
    }
    $message = '<div class="alert alert-success">Utilisateur mis à jour.</div>';
    // Refresh data
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
}
?>

<main class="main">
  <header class="top-bar">
    <div class="header-left">
      <i class="fas fa-bars hamburger" id="hamburgerBtn"></i>
      <span class="page-title">Modifier Utilisateur</span>
    </div>
    <!-- ... profile dropdown ... -->
  </header>

  <div class="content">
    <?= $message ?>
    <div class="card">
      <form method="POST">
        <div class="form-grid">
          <div><label>Nom</label><input name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required></div>
          <div><label>Prénom</label><input name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required></div>
          <div><label>Téléphone</label><input name="telephone" value="<?= htmlspecialchars($user['telephone']) ?>"></div>
          <div><label>Courriel</label><input type="email" name="courriel" value="<?= htmlspecialchars($user['courriel']) ?>"></div>
          <div>
            <label>Rôle</label>
            <select name="role">
              <option <?= $user['role']=='Administrateur'?'selected':'' ?>>Administrateur</option>
              <option <?= $user['role']=='Secretaire'?'selected':'' ?>>Secrétaire</option>
              <option <?= $user['role']=='Caissier'?'selected':'' ?>>Caissier</option>
              <option <?= $user['role']=='Coach'?'selected':'' ?>>Coach</option>
            </select>
          </div>
          <div>
            <label>Statut</label>
            <select name="statut">
              <option value="Actif" <?= $user['statut']=='Actif'?'selected':'' ?>>Actif</option>
              <option value="Inactif" <?= $user['statut']=='Inactif'?'selected':'' ?>>Inactif</option>
            </select>
          </div>
          <div><label>Nouveau mot de passe (laisser vide pour ne pas changer)</label><input type="password" name="mot_de_passe"></div>
          <div class="full-width">
            <button type="submit" class="btn-primary">Mettre à jour</button>
            <a href="utilisateurs.php" class="btn-secondary">Annuler</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>