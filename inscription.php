<?php
$titre_page = 'Inscription';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = genererIdAthlete();
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $sexe = $_POST['sexe'];
    $date_naissance = $_POST['date_naissance'];
    $telephone = $_POST['telephone'];
    $adresse = $_POST['adresse'];
    $courriel = $_POST['courriel'];
    $type_abonnement = $_POST['type_abonnement'];
    $activite = $_POST['activite'];
    $date_debut = $_POST['date_debut'];
    $frais_inscription = $_POST['frais_inscription'];
    $montant_abonnement = $_POST['montant_abonnement'];
    $montant_paye = $_POST['montant_paye'];
    $remarques = $_POST['remarques'];
    
    $stmt = $pdo->prepare("INSERT INTO athletes (id_athlete, nom, prenom, sexe, date_naissance, telephone, adresse, courriel, type_abonnement, activite, date_debut, frais_inscription, montant_abonnement, montant_paye, remarques, statut_compte) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, 'Actif')");
    if ($stmt->execute([$id, $nom, $prenom, $sexe, $date_naissance, $telephone, $adresse, $courriel, $type_abonnement, $activite, $date_debut, $frais_inscription, $montant_abonnement, $montant_paye, $remarques])) {
        $message = '<div class="alert alert-success">Sportif enregistré avec succès. ID: ' . $id . '</div>';
    } else {
        $message = '<div class="alert alert-error">Erreur lors de l\'enregistrement.</div>';
    }
}
?>
<main class="main">
  <header class="top-bar"><div class="header-left"><i class="fas fa-bars hamburger" id="hamburgerBtn"></i><span class="page-title">Inscription d'un Sportif</span></div><div class="header-right">...</div></header>
  <div class="content">
    <?= $message ?>
    <div class="card">
      <form method="POST">
        <div class="form-grid">
          <div><label>Nom</label><input name="nom" required></div>
          <div><label>Prénom</label><input name="prenom" required></div>
          <div><label>Téléphone</label><input name="telephone" required></div>
          <div>
  <label>Sexe</label>
  <select name="sexe" required>
    <option value="Homme">Homme</option>
    <option value="Femme">Femme</option>
  </select>
</div>
          <div><label>Date de naissance</label><input type="date" name="date_naissance"></div>
          <div><label>Adresse</label><input name="adresse"></div>
          <div><label>Courriel</label><input type="email" name="courriel"></div>
          <div><label>Type d'abonnement</label><select name="type_abonnement"><option>Mensuel</option><option>Trimestriel</option><option>Semestriel</option><option>Annuel</option></select></div>
          <div><label>Activité</label><select name="activite"><option>Musculation</option><option>Cardio</option><option>Fitness</option><option>Zumba</option><option>Cross Training</option><option>Coaching Personnel</option></select></div>
          <div><label>Date de début</label><input type="date" name="date_debut" value="<?= date('Y-m-d') ?>" required></div>
          <div><label>Frais inscription (HTG)</label><input type="number" step="0.01" name="frais_inscription" value="0"></div>
          <div><label>Montant abonnement (HTG)</label><input type="number" step="0.01" name="montant_abonnement" required></div>
          <div><label>Montant versé (HTG)</label><input type="number" step="0.01" name="montant_paye" value="0"></div>
          <div class="full-width"><label>Remarques</label><textarea name="remarques" rows="2" style="width:100%; padding:12px;"></textarea></div>
          <div class="full-width"><button type="submit" class="btn-primary"><i class="fas fa-save"></i> Enregistrer</button></div>
        </div>
      </form>
    </div>
  </div>
</main>
<?php require_once 'includes/footer.php'; ?>