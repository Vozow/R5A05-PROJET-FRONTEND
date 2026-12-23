<?php
require_once 'includes/fonctions.php';
require_once 'controleur/joueur.php';
exigerConnexion();

$joueurs = getJoueurs();
usort($joueurs, fn($a, $b) => strcasecmp($a['lastName'], $b['lastName']));

$idJoueur = (int) ($_GET['joueur'] ?? 0);
$joueur = null;
foreach ($joueurs as $j) {
    if ($j['playerId'] === $idJoueur) {
        $joueur = $j;
    }
}
$stats = $joueur ? getStatistiques($idJoueur) : null;

$titre = 'Statistiques';
require 'includes/header.php';
?>

<section class="panneau">
    <h1>Statistiques</h1>
    <form method="get" class="selecteur">
        <label for="joueur">Joueur</label>
        <select name="joueur" id="joueur">
            <option value="">Sélectionner un joueur</option>
            <?php foreach ($joueurs as $j): ?>
                <option value="<?= $j['playerId'] ?>" <?= $j['playerId'] === $idJoueur ? 'selected' : '' ?>>
                    <?= e($j['lastName'] . ' ' . $j['firstName']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-petit">Afficher</button>
    </form>

    <?php if (!$stats): ?>
        <p class="vide">Sélectionnez un joueur pour consulter ses performances.</p>
    <?php else: ?>
        <div class="profil-joueur">
            <img src="images/avatar.png" alt="" class="avatar avatar-grand">
            <h2><?= e($joueur['firstName'] . ' ' . $joueur['lastName']) ?></h2>
            <span class="badge badge-<?= strtolower($joueur['status'] ?? '') ?>"><?= ETATS_JOUEUR[$joueur['status']] ?? '' ?></span>
        </div>

        <p class="info">Statistiques calculées sur les matchs terminés.</p>

        <div class="grille-stats">
            <div class="carte-stat">
                <strong><?= $stats['bestPosition'] ? POSTES[$stats['bestPosition']] : '-' ?></strong>
                <span>Meilleur poste</span>
            </div>
            <div class="carte-stat">
                <strong><?= $stats['averageRating'] ?? '-' ?><small> / 20</small></strong>
                <span>Note moyenne</span>
            </div>
            <div class="carte-stat">
                <strong><?= $stats['totalMatches'] ?></strong>
                <span>Matchs joués</span>
            </div>
            <div class="carte-stat">
                <strong><?= $stats['wins'] ?></strong>
                <span>Victoires</span>
            </div>
            <div class="carte-stat">
                <strong><?= $stats['losses'] ?></strong>
                <span>Défaites</span>
            </div>
            <div class="carte-stat">
                <strong><?= $stats['winRate'] ?><small> %</small></strong>
                <span>Taux de victoire</span>
            </div>
            <div class="carte-stat">
                <strong><?= $stats['starts'] ?></strong>
                <span>Titularisations</span>
            </div>
            <div class="carte-stat">
                <strong><?= $stats['substitutions'] ?></strong>
                <span>Remplacements</span>
            </div>
            <div class="carte-stat">
                <strong><?= $stats['consecutiveSelections'] ?></strong>
                <span>Sélections consécutives (max)</span>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
