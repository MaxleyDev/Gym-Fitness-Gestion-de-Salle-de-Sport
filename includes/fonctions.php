<?php
function genererIdAthlete() {
    return 'SP' . date('Ymd') . rand(100, 999);
}

function genererNumeroRecu() {
    return 'RECU-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
}

function calculerSolde($frais, $abonnement, $paye) {
    return ($frais + $abonnement) - $paye;
}

function obtenirStatutCompte($date_debut, $type_abonnement) {
    $now = new DateTime();
    $debut = new DateTime($date_debut);
    switch ($type_abonnement) {
        case 'Mensuel': $debut->modify('+1 month'); break;
        case 'Trimestriel': $debut->modify('+3 months'); break;
        case 'Semestriel': $debut->modify('+6 months'); break;
        case 'Annuel': $debut->modify('+1 year'); break;
    }
    return ($now > $debut) ? 'Expiré' : 'Actif';
}

function estAutorise($roles_autorises) {
    return in_array(UTILISATEUR_ROLE, $roles_autorises);
}

// Redirection si non autorisé
function verifierAcces($roles_autorises) {
    if (!estAutorise($roles_autorises)) {
        header('Location: dashboard.php');
        exit;
    }
}
?>