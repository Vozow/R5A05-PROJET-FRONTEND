<?php
require_once 'includes/fonctions.php';
require_once 'controleur/authentification.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['token']);
    $reponse = connecter($_POST['utilisateur'] ?? '', $_POST['mot_de_passe'] ?? '');

    if (estSucces($reponse)) {
        session_regenerate_id(true);
        $_SESSION['token'] = $reponse['data']['token'];
        $_SESSION['utilisateur'] = $reponse['data']['username'];
        $_SESSION['roles'] = $reponse['data']['roles'];
        rediriger('index.php');
    }

    if ($reponse['code'] === 401) {
        ajouterMessage('erreur', 'Identifiant ou mot de passe incorrect.');
    } else {
        ajouterMessage('erreur', messageErreur($reponse));
    }
    rediriger('authentification.php');
}

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);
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
    <?php if ($message): ?>
        <div class="alerte alerte-<?= $message['type'] ?>"><?= e($message['texte']) ?></div>
    <?php endif; ?>
    <label for="utilisateur">Nom d'utilisateur</label>
    <input type="text" name="utilisateur" id="utilisateur" placeholder="Votre nom d'utilisateur" required>
    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="Votre mot de passe" required>
    <button type="submit" class="btn btn-large">Se connecter</button>
</form>
</body>
</html>
