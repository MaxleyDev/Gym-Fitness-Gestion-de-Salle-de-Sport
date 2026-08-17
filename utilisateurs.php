<?php
$titre_page = 'Gestion des Utilisateurs';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
verifierAcces(['Administrateur']);

$message = '';

// Ajout d'utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $nom_utilisateur = trim($_POST['nom_utilisateur']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $courriel = trim($_POST['courriel']);
    $role = $_POST['role'];
    $statut = $_POST['statut'];

    if (!empty($nom_utilisateur) && !empty($mot_de_passe)) {
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom_utilisateur, mot_de_passe, nom, prenom, telephone, courriel, role, statut) VALUES (?,?,?,?,?,?,?,?)");
        if ($stmt->execute([$nom_utilisateur, $hash, $nom, $prenom, $telephone, $courriel, $role, $statut])) {
            $message = '<div class="alert alert-success">Utilisateur ajouté avec succès.</div>';
        } else {
            $message = '<div class="alert alert-error">Erreur lors de l\'ajout.</div>';
        }
    }
}

// Suppression
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    if ($id != UTILISATEUR_ID) { // Empêcher de se supprimer soi-même
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
        $message = '<div class="alert alert-success">Utilisateur supprimé.</div>';
    } else {
        $message = '<div class="alert alert-error">Vous ne pouvez pas supprimer votre propre compte.</div>';
    }
}

// Liste des utilisateurs
$utilisateurs = $pdo->query("SELECT * FROM utilisateurs ORDER BY date_creation DESC")->fetchAll();
?>

<main class="main">
  <header class="top-bar">
    <div class="header-left">
      <i class="fas fa-bars hamburger" id="hamburgerBtn"></i>
      <span class="page-title">Gestion des Utilisateurs</span>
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
    <?= $message ?>

    <div class="card">
      <h3>Ajouter un nouvel utilisateur</h3>
      <form method="POST">
        <div class="form-grid">
          <div><label>Nom</label><input name="nom" required></div>
          <div><label>Prénom</label><input name="prenom" required></div>
          <div><label>Nom d'utilisateur</label><input name="nom_utilisateur" required></div>
          <div><label>Mot de passe</label><input type="password" name="mot_de_passe" required></div>
          <div><label>Téléphone</label><input name="telephone"></div>
          <div><label>Courriel</label><input type="email" name="courriel"></div>
          <div>
            <label>Rôle</label>
            <select name="role">
              <option value="Administrateur">Administrateur</option>
              <option value="Secretaire">Secrétaire</option>
              <option value="Caissier">Caissier</option>
              <option value="Coach">Coach</option>
            </select>
          </div>
          <div>
            <label>Statut</label>
            <select name="statut">
              <option value="Actif">Actif</option>
              <option value="Inactif">Inactif</option>
            </select>
          </div>
          <div class="full-width">
            <button type="submit" name="ajouter" class="btn-primary">Ajouter l'utilisateur</button>
          </div>
        </div>
      </form>
    </div>

    <div class="card">
      <h3>Liste des utilisateurs</h3>
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>ID</th><th>Nom</th><th>Prénom</th><th>Nom d'utilisateur</th><th>Rôle</th><th>Statut</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($utilisateurs as $u): ?>
            <tr>
              <td><?= $u['id'] ?></td>
              <td><?= $u['nom'] ?></td>
              <td><?= $u['prenom'] ?></td>
              <td><?= $u['nom_utilisateur'] ?></td>
              <td><?= $u['role'] ?></td>
              <td><span class="status-pill <?= $u['statut']=='Actif'?'status-actif':'status-expire' ?>"><?= $u['statut'] ?></span></td>
              <td>
                <a href="edit_utilisateur.php?id=<?= $u['id'] ?>" class="btn-icon"><i class="fas fa-edit"></i></a>
                <?php if ($u['id'] != UTILISATEUR_ID): ?>
                <a href="?supprimer=<?= $u['id'] ?>" onclick="return confirm('Supprimer cet utilisateur ?')" class="btn-icon"><i class="fas fa-trash"></i></a>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>