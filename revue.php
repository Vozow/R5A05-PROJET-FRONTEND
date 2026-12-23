<?php
require_once 'includes/fonctions.php';
require_once 'controleur/match.php';
require_once 'controleur/affectation.php';
exigerConnexion();

$idMatch = (int) ($_GET['match'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notes = $_POST['notes'] ?? [];
    $erreur = null;
    foreach (getAffectationsMatch($idMatch) as $affectation) {
        $id = $affectation['assignmentId'];
        if (!array_key_exists($id, $notes)) {
            continue;
        }
        $note = nombreOuNull($notes[$id]);
        if ($note === $affectation['rating']) {
            continue;
        }
        $reponse = noterAffectation($affectation, $note);
        if (!estSucces($reponse)) {
            $erreur = messageErreur($reponse);
        }
    }
    ajouterMessage($erreur ? 'erreur' : 'succes', $erreur ?? 'Notes enregistrées.');
    rediriger('revue.php?match=' . $idMatch);
}

$matchs = array_reverse(getMatchsParEtat('FINISHED'));
$match = null;
foreach ($matchs as $m) {
    if ($m['matchId'] === $idMatch) {
        $match = $m;
    }
}

$affectations = [];
if ($match) {
    $affectations = getAffectationsMatch($idMatch);
    $ordrePostes = array_keys(POSTES);
    usort($affectations, function ($a, $b) use ($ordrePostes) {
        if ($a['isSubstitute'] !== $b['isSubstitute']) {
            return $a['isSubstitute'] ? 1 : -1;
        }
        return array_search($a['position'], $ordrePostes) - array_search($b['position'], $ordrePostes);
    });
}

$titre = 'Revue';
require 'includes/header.php';
?>

<section class="panneau">
    <h1>Revue</h1>
    <form method="get" class="selecteur">
        <label for="match">Match terminé</label>
        <select name="match" id="match">
            <option value="">Sélectionner un match</option>
            <?php foreach ($matchs as $m): ?>
                <option value="<?= $m['matchId'] ?>" <?= $m['matchId'] === $idMatch ? 'selected' : '' ?>>
                    <?= formaterDate($m['matchDate']) ?> - <?= e($m['opposingTeam']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-petit">Voir</button>
    </form>

    <?php if (!$match): ?>
        <p class="vide">Sélectionnez un match pour <?= estCoach() ? 'noter les joueurs' : 'voir les notes' ?>.<br>Seuls les matchs « Terminés » sont disponibles.</p>
    <?php else: ?>
        <?php $resultat = resultatMatch($match); ?>
        <div class="score-match">
            <span>Bask'Ip</span>
            <strong><?= $match['teamScore'] ?? '-' ?> : <?= $match['opponentScore'] ?? '-' ?></strong>
            <span><?= e($match['opposingTeam']) ?></span>
            <?php if ($resultat): ?>
                <span class="badge badge-<?= $resultat ?>"><?= RESULTATS[$resultat] ?></span>
            <?php endif; ?>
        </div>

        <?php if (empty($affectations)): ?>
            <p class="vide">Aucun joueur n'a été affecté à ce match.</p>
        <?php else: ?>
            <form method="post">
                <div class="tableau-conteneur">
                    <table class="tableau">
                        <thead>
                        <tr>
                            <th></th>
                            <th>Joueur</th>
                            <th>Poste</th>
                            <th>Rôle</th>
                            <th>Note / 20</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($affectations as $affectation): ?>
                            <tr>
                                <td><img src="images/avatar.png" alt="" class="avatar"></td>
                                <td><?= e($affectation['player']['firstName'] . ' ' . $affectation['player']['lastName']) ?></td>
                                <td><?= POSTES[$affectation['position']] ?? '' ?></td>
                                <td><?= $affectation['isSubstitute'] ? 'Remplaçant' : 'Titulaire' ?></td>
                                <td>
                                    <?php if (estCoach()): ?>
                                        <input type="number" name="notes[<?= $affectation['assignmentId'] ?>]" class="champ-note"
                                               min="0" max="20" step="0.5" value="<?= $affectation['rating'] ?? '' ?>">
                                    <?php else: ?>
                                        <?= $affectation['rating'] ?? '-' ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (estCoach()): ?>
                    <div class="actions-centrees">
                        <button type="submit" class="btn">Enregistrer les notes</button>
                    </div>
                <?php endif; ?>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
