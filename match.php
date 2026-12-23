<?php
require_once 'includes/fonctions.php';
require_once 'controleur/match.php';
exigerConnexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'ajouter') {
        $ok = traiterReponse(creerMatch($_POST), 'Match programmé avec succès.');
        rediriger($ok ? 'match.php' : 'match.php?ajouter');
    }
    if ($action === 'modifier') {
        $ok = traiterReponse(modifierMatch($id, $_POST), 'Match modifié avec succès.');
        rediriger($ok ? 'match.php' : 'match.php?modifier=' . $id);
    }
    if ($action === 'supprimer') {
        traiterReponse(supprimerMatch($id), 'Match supprimé avec succès.');
    }
    rediriger('match.php');
}

$filtre = $_GET['filtre'] ?? 'tous';
$maintenant = date('Y-m-d\TH:i:s');

$tousLesMatchs = getMatchs();
$matchs = array_filter($tousLesMatchs, function ($match) use ($filtre, $maintenant) {
    if ($filtre === 'avenir') {
        return $match['matchDate'] > $maintenant;
    }
    if ($filtre === 'passes') {
        return $match['matchDate'] <= $maintenant;
    }
    return true;
});
if ($filtre === 'passes') {
    $matchs = array_reverse($matchs);
}

$matchEdite = null;
$matchASupprimer = null;
foreach ($tousLesMatchs as $match) {
    if (estCoach() && isset($_GET['modifier']) && $match['matchId'] === (int) $_GET['modifier']) {
        $matchEdite = $match;
    }
    if (estCoach() && isset($_GET['supprimer']) && $match['matchId'] === (int) $_GET['supprimer']) {
        $matchASupprimer = $match;
    }
}
$afficherFormulaire = estCoach() && (isset($_GET['ajouter']) || $matchEdite);

$matchPasse = $matchEdite && $matchEdite['matchDate'] <= $maintenant;
$verrou = $matchPasse ? 'readonly' : '';
$etatsProposes = $matchPasse ? ETATS_MATCH : array_slice(ETATS_MATCH, 0, 2, true);

$titre = 'Matchs';
require 'includes/header.php';
?>

<section class="panneau">
    <div class="entete-panneau">
        <h1>Matchs</h1>
        <?php if (estCoach()): ?>
            <a href="match.php?ajouter" class="btn">Programmer un match</a>
        <?php endif; ?>
    </div>

    <?php if ($matchASupprimer): ?>
        <form method="post" class="confirmation">
            <input type="hidden" name="action" value="supprimer">
            <input type="hidden" name="id" value="<?= $matchASupprimer['matchId'] ?>">
            <p>Voulez-vous vraiment supprimer le match contre <strong><?= e($matchASupprimer['opposingTeam']) ?></strong>
                du <?= formaterDate($matchASupprimer['matchDate'], 'd/m/Y à H:i') ?> ?</p>
            <div class="actions-formulaire">
                <a href="match.php" class="btn btn-secondaire">Annuler</a>
                <button type="submit" class="btn">Supprimer</button>
            </div>
        </form>
    <?php endif; ?>

    <?php if ($afficherFormulaire): ?>
        <form method="post" class="formulaire">
            <h2><?= $matchEdite ? 'Modifier le match contre ' . e($matchEdite['opposingTeam']) : 'Nouveau match' ?></h2>
            <input type="hidden" name="action" value="<?= $matchEdite ? 'modifier' : 'ajouter' ?>">
            <input type="hidden" name="id" value="<?= $matchEdite['matchId'] ?? '' ?>">
            <?php if ($matchPasse): ?>
                <p class="info">Ce match est passé : seuls l'état et le score peuvent être modifiés.</p>
            <?php endif; ?>
            <div class="grille-champs">
                <label>Date
                    <input type="date" name="date" min="<?= $matchPasse ? '' : date('Y-m-d') ?>" value="<?= formaterDate($matchEdite['matchDate'] ?? null, 'Y-m-d') ?>" required <?= $verrou ?>>
                </label>
                <label>Heure
                    <input type="time" name="heure" value="<?= formaterDate($matchEdite['matchDate'] ?? null, 'H:i') ?>" required <?= $verrou ?>>
                </label>
                <label>Équipe adverse
                    <input type="text" name="adversaire" value="<?= e($matchEdite['opposingTeam'] ?? '') ?>" required <?= $verrou ?>>
                </label>
                <label>Lieu
                    <?php if ($matchPasse): ?>
                        <input type="hidden" name="lieu" value="<?= $matchEdite['isHome'] ? '1' : '0' ?>">
                        <input type="text" value="<?= $matchEdite['isHome'] ? 'Domicile' : 'Extérieur' ?>" readonly>
                    <?php else: ?>
                        <select name="lieu">
                            <option value="1" <?= ($matchEdite['isHome'] ?? true) ? 'selected' : '' ?>>Domicile</option>
                            <option value="0" <?= ($matchEdite['isHome'] ?? true) ? '' : 'selected' ?>>Extérieur</option>
                        </select>
                    <?php endif; ?>
                </label>
                <label>Adresse
                    <input type="text" name="adresse" value="<?= e($matchEdite['address'] ?? '') ?>" required <?= $verrou ?>>
                </label>
                <label>État
                    <select name="etat">
                        <?php foreach ($etatsProposes as $code => $libelle): ?>
                            <option value="<?= $code ?>" <?= ($matchEdite['status'] ?? 'WAITING') === $code ? 'selected' : '' ?>><?= $libelle ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <?php if ($matchPasse): ?>
                    <label>Score de l'équipe
                        <input type="number" name="score_equipe" min="0" value="<?= $matchEdite['teamScore'] ?? '' ?>">
                    </label>
                    <label>Score de l'adversaire
                        <input type="number" name="score_adversaire" min="0" value="<?= $matchEdite['opponentScore'] ?? '' ?>">
                    </label>
                <?php endif; ?>
            </div>
            <div class="actions-formulaire">
                <a href="match.php" class="btn btn-secondaire">Annuler</a>
                <button type="submit" class="btn"><?= $matchEdite ? 'Enregistrer' : 'Programmer' ?></button>
            </div>
        </form>
    <?php endif; ?>

    <div class="filtres">
        <a href="match.php?filtre=tous" class="btn-filtre <?= $filtre === 'tous' ? 'actif' : '' ?>">Tous</a>
        <a href="match.php?filtre=avenir" class="btn-filtre <?= $filtre === 'avenir' ? 'actif' : '' ?>">À venir</a>
        <a href="match.php?filtre=passes" class="btn-filtre <?= $filtre === 'passes' ? 'actif' : '' ?>">Passés</a>
    </div>

    <?php if (empty($matchs)): ?>
        <p class="vide">Aucun match trouvé.</p>
    <?php else: ?>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead>
                <tr>
                    <th></th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Adversaire</th>
                    <th>Lieu</th>
                    <th>Adresse</th>
                    <th>Score</th>
                    <th>Résultat</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($matchs as $match): ?>
                    <?php $resultat = resultatMatch($match); ?>
                    <tr>
                        <td><img src="images/logo.png" alt="" class="avatar"></td>
                        <td><?= formaterDate($match['matchDate']) ?></td>
                        <td><?= formaterDate($match['matchDate'], 'H:i') ?></td>
                        <td><?= e($match['opposingTeam']) ?></td>
                        <td><?= $match['isHome'] ? 'Domicile' : 'Extérieur' ?></td>
                        <td><?= e($match['address']) ?></td>
                        <td><?= $resultat ? $match['teamScore'] . ' - ' . $match['opponentScore'] : '' ?></td>
                        <td><?php if ($resultat): ?><span class="badge badge-<?= $resultat ?>"><?= RESULTATS[$resultat] ?></span><?php endif; ?></td>
                        <td><?= ETATS_MATCH[$match['status']] ?? '' ?></td>
                        <td>
                            <div class="actions">
                                <?php if (estCoach()): ?>
                                    <a href="match.php?modifier=<?= $match['matchId'] ?>" class="btn-icone" title="Modifier">✎</a>
                                <?php endif; ?>
                                <?php if ($match['status'] === 'PREPARATION'): ?>
                                    <a href="preparation.php?match=<?= $match['matchId'] ?>" class="btn-texte"><?= estCoach() ? 'Préparer' : 'Composition' ?></a>
                                <?php elseif ($match['status'] === 'FINISHED'): ?>
                                    <a href="revue.php?match=<?= $match['matchId'] ?>" class="btn-texte"><?= estCoach() ? 'Noter' : 'Notes' ?></a>
                                <?php endif; ?>
                                <?php if (estCoach() && $match['matchDate'] > $maintenant): ?>
                                    <a href="match.php?supprimer=<?= $match['matchId'] ?>" class="btn-icone btn-danger" title="Supprimer">✖</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="compteur"><?= count($matchs) ?> match(s)</p>
    <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
