<?php
$titre_page = 'Mon Profil';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ancien = $_POST['ancien'];
    $nouveau = $_POST['nouveau'];
    $confirme = $_POST['confirme'];
    $user = $pdo->prepare("SELECT mot_de_passe FROM utilisateurs WHERE id = ?");
    $user->execute([UTILISATEUR_ID]);
    $hash = $user->fetchColumn();
    if (password_verify($ancien, $hash)) {
        if ($nouveau === $confirme) {
            $newhash = password_hash($nouveau, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?")->execute([$newhash, UTILISATEUR_ID]);
            $message = '<div class="success">Mot de passe modifié.</div>';
        } else $message = '<div class="erreur">Les mots de passe ne correspondent pas.</div>';
    } else $message = '<div class="erreur">Ancien mot de passe incorrect.</div>';
}
?>
<main class="main">
  <header class="top-bar">...</header>
  <div class="content">
    <div class="card">
      <h3>Changer le mot de passe</h3>
      <?= $message ?>
      <form method="POST">
        <label>Ancien mot de passe</label><input type="password" name="ancien" required>
        <label>Nouveau mot de passe</label><input type="password" name="nouveau" required>
        <label>Confirmer</label><input type="password" name="confirme" required>
        <button type="submit" class="btn-primary">Mettre à jour</button>
      </form>
    </div>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>