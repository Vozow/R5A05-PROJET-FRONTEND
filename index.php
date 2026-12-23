<?php
require_once 'includes/fonctions.php';
require_once 'controleur/commentaire.php';
exigerConnexion();

$commentaires = estCoach() ? [] : getMesCommentaires();

$titre = 'Accueil';
require 'includes/header.php';
?>

<section class="panneau accueil">
    <h1>Bask'Ip - Gestion d'équipe</h1>
    <?php if (estCoach()): ?>
        <p>
            Votre équipe est prête à jouer. Consultez la page <strong>Équipe</strong> pour gérer vos joueurs
            et la page <strong>Matchs</strong> pour programmer vos prochaines rencontres.
        </p>
    <?php else: ?>
        <p>
            Consultez la page <strong>Équipe</strong> pour voir vos coéquipiers
            et la page <strong>Matchs</strong> pour suivre vos prochaines rencontres.
        </p>
    <?php endif; ?>
    <div class="actions-centrees">
        <a href="equipe.php" class="btn">Équipe</a>
        <a href="match.php" class="btn">Matchs</a>
    </div>
</section>

<?php if (!estCoach()): ?>
    <section class="panneau">
        <h2>Mes commentaires</h2>
        <?php if (empty($commentaires)): ?>
            <p class="vide">Aucun commentaire pour le moment.</p>
        <?php endif; ?>
        <?php foreach ($commentaires as $commentaire): ?>
            <div class="commentaire">
                <p>« <?= e($commentaire['content']) ?> »</p>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
