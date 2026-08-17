<?php
session_start();
if (isset($_SESSION['utilisateur_id'])) {
    header('Location: dashboard.php');
    exit;
}
require_once 'includes/config.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['nom_utilisateur']);
    $password = $_POST['mot_de_passe'];
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE nom_utilisateur = ? AND statut = 'Actif'");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['utilisateur_id'] = $user['id'];
        header('Location: dashboard.php');
        exit;
    } else {
        $erreur = 'Identifiants incorrects ou compte inactif.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - GYM FITNESS</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #1B3B6F; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .login-card { background: white; border-radius: 16px; padding: 40px; width: 100%; max-width: 400px; box-shadow: 0 20px 30px rgba(0,0,0,0.2); }
        h2 { color: #1B3B6F; margin-bottom: 24px; text-align: center; }
        .input-group { margin-bottom: 20px; }
        label { font-weight: 600; color: #4A4A4A; display: block; margin-bottom: 6px; }
        input { width: 100%; padding: 14px; border: 1px solid #E0E0E0; border-radius: 8px; font-size: 1rem; }
        .btn-login { background: #27AE60; color: white; font-weight: 700; padding: 14px; border: none; border-radius: 8px; width: 100%; font-size: 1.1rem; cursor: pointer; }
        .erreur { color: #E74C3C; margin-bottom: 16px; text-align: center; }
        .logo { text-align: center; margin-bottom: 20px; color: #1B3B6F; }
        .logo i { font-size: 40px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo"><i class="fas fa-dumbbell"></i><h2>GYM FITNESS</h2></div>
        <?php if ($erreur): ?><div class="erreur"><?= $erreur ?></div><?php endif; ?>
        <form method="POST">
            <div class="input-group"><label>Nom d'utilisateur</label><input type="text" name="nom_utilisateur" required></div>
            <div class="input-group"><label>Mot de passe</label><input type="password" name="mot_de_passe" required></div>
            <button type="submit" class="btn-login">Se connecter</button>
        </form>
    </div>
</body>
</html>