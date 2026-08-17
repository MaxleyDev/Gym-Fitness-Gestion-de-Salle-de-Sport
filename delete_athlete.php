<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
verifierAcces(['Administrateur']);

$id = $_GET['id'] ?? '';
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM athletes WHERE id_athlete = ?");
    $stmt->execute([$id]);
}
header('Location: gestion_athletes.php');
exit;