<?php
$pages = [
    'index.php' => 'Accueil',
    'equipe.php' => 'Équipe',
    'match.php' => 'Matchs',
    'preparation.php' => 'Préparation',
    'revue.php' => 'Revue',
    'statistique.php' => 'Statistiques',
];
$pageActive = basename($_SERVER['SCRIPT_NAME']);
$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bask'Ip - <?= e($titre) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
</head>
<body>
<header class="site-header">
    <a href="index.php" class="logo">
        <img src="images/favicon.png" alt="Logo Bask'Ip">
        <span>Bask'Ip</span>
    </a>
    <nav class="menu">
        <?php foreach ($pages as $fichier => $libelle): ?>
            <a href="<?= $fichier ?>" class="<?= $fichier === $pageActive ? 'actif' : '' ?>"><?= $libelle ?></a>
        <?php endforeach; ?>
    </nav>
    <a href="deconnexion.php" class="deconnexion">Déconnexion (<?= e($_SESSION['utilisateur'] ?? '') ?>)</a>
</header>

<main class="contenu">
    <?php if ($message): ?>
        <div class="alerte alerte-<?= $message['type'] ?>"><?= e($message['texte']) ?></div>
    <?php endif; ?>
