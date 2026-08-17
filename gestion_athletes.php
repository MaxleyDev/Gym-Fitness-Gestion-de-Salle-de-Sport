<?php
$titre_page = 'Gestion des Sportifs';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Récupération avec filtres éventuels
$where = [];
$params = [];
if (!empty($_GET['recherche'])) {
    $where[] = "(nom LIKE ? OR prenom LIKE ? OR telephone LIKE ? OR id_athlete LIKE ?)";
    $q = '%'.$_GET['recherche'].'%';
    $params = [$q,$q,$q,$q];
}
$sql = "SELECT * FROM athletes";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY date_enregistrement DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$athletes = $stmt->fetchAll();
?>
<main class="main">
  <header class="top-bar">...</header>
  <div class="content">
    <div class="card">
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <h3>Liste des Sportifs</h3>
        <form method="GET" style="display:flex;">
          <input type="text" name="recherche" placeholder="Rechercher..." value="<?= $_GET['recherche'] ?? '' ?>">
          <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
        </form>
      </div>
      <div class="table-container">
        <table>
          <thead><tr><th>ID</th><th>Nom</th><th>Téléphone</th><th>Activité</th><th>Abonnement</th><th>Statut</th><th>Solde</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach($athletes as $a): ?>
            <tr>
              <td><?= $a['id_athlete'] ?></td>
              <td><?= $a['prenom'] . ' ' . $a['nom'] ?></td>
              <td><?= $a['telephone'] ?></td>
              <td><?= $a['activite'] ?></td>
              <td><?= $a['type_abonnement'] ?></td>
              <td><span class="status-pill <?= $a['statut_compte']=='Actif'?'status-actif':'status-expire' ?>"><?= $a['statut_compte'] ?></span></td>
              <td><?= number_format($a['solde'],0,',',' ') ?> HTG</td>
              <td>
                <a href="verification.php?id=<?= $a['id_athlete'] ?>" class="btn-icon"><i class="fas fa-eye"></i></a>
                <?php if (EST_ADMIN): ?>
                <a href="edit_athlete.php?id=<?= $a['id_athlete'] ?>" class="btn-icon"><i class="fas fa-edit"></i></a>
                <a href="delete_athlete.php?id=<?= $a['id_athlete'] ?>" onclick="return confirm('Supprimer ce sportif ?')" class="btn-icon"><i class="fas fa-trash"></i></a>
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