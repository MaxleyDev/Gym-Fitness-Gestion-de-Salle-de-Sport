<?php
$titre_page = 'Modifier Sportif';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
verifierAcces(['Administrateur']); // Only admin

$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: gestion_athletes.php');
    exit;
}

// Fetch athlete data
$stmt = $pdo->prepare("SELECT * FROM athletes WHERE id_athlete = ?");
$stmt->execute([$id]);
$athlete = $stmt->fetch();
if (!$athlete) {
    header('Location: gestion_athletes.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get updated values
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $sexe = $_POST['sexe'];
    $date_naissance = $_POST['date_naissance'] ?: null;
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse'] ?? '');
    $courriel = trim($_POST['courriel'] ?? '');
    $type_abonnement = $_POST['type_abonnement'];
    $activite = $_POST['activite'];
    $date_debut = $_POST['date_debut'];
    $frais_inscription = (float)$_POST['frais_inscription'];
    $montant_abonnement = (float)$_POST['montant_abonnement'];
    $montant_paye = (float)$_POST['montant_paye'];
    $statut_compte = $_POST['statut_compte'];
    $remarques = trim($_POST['remarques'] ?? '');

    // Validation (same as registration)
    $abonnements_valides = ['Mensuel', 'Trimestriel', 'Semestriel', 'Annuel'];
    $activites_valides = ['Musculation', 'Cardio', 'Fitness', 'Zumba', 'Cross Training', 'Coaching Personnel'];
    $sexes_valides = ['Homme', 'Femme'];
    $statuts_valides = ['Actif', 'Expiré', 'Suspendu'];

    $erreurs = [];
    if (!in_array($type_abonnement, $abonnements_valides)) $erreurs[] = "Type d'abonnement invalide.";
    if (!in_array($activite, $activites_valides)) $erreurs[] = "Activité invalide.";
    if (!in_array($sexe, $sexes_valides)) $erreurs[] = "Sexe invalide.";
    if (!in_array($statut_compte, $statuts_valides)) $erreurs[] = "Statut invalide.";

    if (empty($erreurs)) {
        try {
            $sql = "UPDATE athletes SET 
                nom = ?, prenom = ?, sexe = ?, date_naissance = ?, telephone = ?, 
                adresse = ?, courriel = ?, type_abonnement = ?, activite = ?, 
                date_debut = ?, frais_inscription = ?, montant_abonnement = ?, 
                montant_paye = ?, statut_compte = ?, remarques = ?
                WHERE id_athlete = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom, $prenom, $sexe, $date_naissance, $telephone, $adresse, $courriel, 
                           $type_abonnement, $activite, $date_debut, $frais_inscription, $montant_abonnement, 
                           $montant_paye, $statut_compte, $remarques, $id]);
            $message = '<div class="alert alert-success">Sportif modifié avec succès.</div>';
            // Refresh athlete data
            $stmt = $pdo->prepare("SELECT * FROM athletes WHERE id_athlete = ?");
            $stmt->execute([$id]);
            $athlete = $stmt->fetch();
        } catch (PDOException $e) {
            $message = '<div class="alert alert-error">Erreur : ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-error"><ul><li>' . implode('</li><li>', $erreurs) . '</li></ul></div>';
    }
}
?>
<main class="main">
  <header class="top-bar">
    <div class="header-left">
      <i class="fas fa-bars hamburger" id="hamburgerBtn"></i>
      <span class="page-title">Modifier Sportif : <?= htmlspecialchars($athlete['prenom'] . ' ' . $athlete['nom']) ?></span>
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
      <form method="POST">
        <div class="form-grid">
          <div><label>Nom</label><input name="nom" value="<?= htmlspecialchars($athlete['nom']) ?>" required></div>
          <div><label>Prénom</label><input name="prenom" value="<?= htmlspecialchars($athlete['prenom']) ?>" required></div>
          <div><label>Téléphone</label><input name="telephone" value="<?= htmlspecialchars($athlete['telephone']) ?>" required></div>
          <div>
            <label>Sexe</label>
            <select name="sexe">
              <option value="Homme" <?= $athlete['sexe']=='Homme'?'selected':'' ?>>Homme</option>
              <option value="Femme" <?= $athlete['sexe']=='Femme'?'selected':'' ?>>Femme</option>
            </select>
          </div>
          <div><label>Date de naissance</label><input type="date" name="date_naissance" value="<?= $athlete['date_naissance'] ?>"></div>
          <div><label>Adresse</label><input name="adresse" value="<?= htmlspecialchars($athlete['adresse']) ?>"></div>
          <div><label>Courriel</label><input type="email" name="courriel" value="<?= htmlspecialchars($athlete['courriel']) ?>"></div>
          <div>
            <label>Type d'abonnement</label>
            <select name="type_abonnement">
              <?php foreach(['Mensuel','Trimestriel','Semestriel','Annuel'] as $opt): ?>
                <option <?= $athlete['type_abonnement']==$opt?'selected':'' ?>><?= $opt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label>Activité</label>
            <select name="activite">
              <?php foreach(['Musculation','Cardio','Fitness','Zumba','Cross Training','Coaching Personnel'] as $opt): ?>
                <option <?= $athlete['activite']==$opt?'selected':'' ?>><?= $opt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div><label>Date de début</label><input type="date" name="date_debut" value="<?= $athlete['date_debut'] ?>" required></div>
          <div><label>Frais inscription (HTG)</label><input type="number" step="0.01" name="frais_inscription" value="<?= $athlete['frais_inscription'] ?>"></div>
          <div><label>Montant abonnement (HTG)</label><input type="number" step="0.01" name="montant_abonnement" value="<?= $athlete['montant_abonnement'] ?>"></div>
          <div><label>Montant payé (HTG)</label><input type="number" step="0.01" name="montant_paye" value="<?= $athlete['montant_paye'] ?>"></div>
          <div>
            <label>Statut</label>
            <select name="statut_compte">
              <?php foreach(['Actif','Expiré','Suspendu'] as $opt): ?>
                <option <?= $athlete['statut_compte']==$opt?'selected':'' ?>><?= $opt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="full-width"><label>Remarques</label><textarea name="remarques" rows="2"><?= htmlspecialchars($athlete['remarques']) ?></textarea></div>
          <div class="full-width"><button type="submit" class="btn-primary"><i class="fas fa-save"></i> Enregistrer les modifications</button></div>
        </div>
      </form>
    </div>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>