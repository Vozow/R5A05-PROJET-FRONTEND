<?php
require_once 'includes/fonctions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['utilisateur'] = trim($_POST['utilisateur'] ?? '') ?: 'Coach';
    rediriger('index.php');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bask'Ip - Authentification</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
</head>
<body class="page-connexion">
<form method="post" class="carte-connexion">
    <img src="images/favicon.png" alt="Logo Bask'Ip" class="logo-connexion">
    <h1>Authentification</h1>
    <?php if (!AUTHENTIFICATION_ACTIVE): ?>
        <p class="info">L'authentification n'est pas encore active : n'importe quel identifiant est accepté.</p>
    <?php endif; ?>
    <label for="utilisateur">Nom d'utilisateur</label>
    <input type="text" name="utilisateur" id="utilisateur" placeholder="Votre nom d'utilisateur">
    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="Votre mot de passe">
    <button type="submit" class="btn btn-large">Se connecter</button>
</form>
</body>
</html>
