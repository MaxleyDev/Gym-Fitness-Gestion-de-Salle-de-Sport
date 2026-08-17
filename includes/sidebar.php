<?php
$page_active = basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <i class="fas fa-dumbbell"></i>
    <span>GYM FITNESS</span>
  </div>
  <div class="nav-menu">
    <a href="dashboard.php" class="nav-item <?= $page_active == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-chart-pie"></i> Tableau de Bord</a>
    <a href="inscription.php" class="nav-item <?= $page_active == 'inscription' ? 'active' : '' ?>"><i class="fas fa-user-plus"></i> Inscription</a>
    <a href="gestion_athletes.php" class="nav-item <?= $page_active == 'gestion_athletes' ? 'active' : '' ?>"><i class="fas fa-users"></i> Gestion Sportif</a>
    <a href="verification.php" class="nav-item <?= $page_active == 'verification' ? 'active' : '' ?>"><i class="fas fa-check-circle"></i> Vérification</a>
    <a href="paiement.php" class="nav-item <?= $page_active == 'paiement' ? 'active' : '' ?>"><i class="fas fa-credit-card"></i> Paiement</a>
    <a href="recu.php" class="nav-item <?= $page_active == 'recu' ? 'active' : '' ?>"><i class="fas fa-receipt"></i> Reçus</a>
    <a href="rapports.php" class="nav-item <?= $page_active == 'rapports' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Rapports</a>
    <?php if (EST_ADMIN): ?>
    <a href="utilisateurs.php" class="nav-item <?= $page_active == 'utilisateurs' ? 'active' : '' ?>"><i class="fas fa-user-cog"></i> Utilisateurs</a>
    <?php endif; ?>
    <a href="logout.php" class="nav-item logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>
</aside>