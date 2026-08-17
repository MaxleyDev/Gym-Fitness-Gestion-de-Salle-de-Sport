<?php
require_once __DIR__ . '/config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: index.php');
    exit;
}

// Récupérer les infos de l'utilisateur connecté
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$_SESSION['utilisateur_id']]);
$utilisateur_connecte = $stmt->fetch();

if (!$utilisateur_connecte || $utilisateur_connecte['statut'] !== 'Actif') {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Définir les constantes de rôle pour faciliter les vérifications
define('EST_ADMIN', $utilisateur_connecte['role'] === 'Administrateur');
define('UTILISATEUR_ID', $utilisateur_connecte['id']);
define('UTILISATEUR_NOM', $utilisateur_connecte['nom'] . ' ' . $utilisateur_connecte['prenom']);
define('UTILISATEUR_ROLE', $utilisateur_connecte['role']);
?>