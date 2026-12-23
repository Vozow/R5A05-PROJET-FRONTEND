<?php
require_once 'includes/fonctions.php';
require_once 'controleur/joueur.php';
require_once 'controleur/match.php';
require_once 'controleur/affectation.php';
exigerConnexion();

$idMatch = (int) ($_GET['match'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'affecter') {
        $reponse = creerAffectation((int) $_POST['id_joueur'], $idMatch, $_POST['poste'], $_POST['remplacant'] === '1');
        traiterReponse($reponse, 'Joueur affecté.');
    }
    if ($action === 'deplacer') {
        traiterReponse(deplacerAffectation((int) $_POST['id'], $_POST['poste'], $_POST['remplacant'] === '1'), 'Poste modifié.');
    }
    if ($action === 'retirer') {
        traiterReponse(supprimerAffectation((int) $_POST['id']), 'Joueur retiré.');
    }
    rediriger('preparation.php?match=' . $idMatch);
}

$matchs = getMatchsParEtat('PREPARATION');
$match = null;
foreach ($matchs as $m) {
    if ($m['matchId'] === $idMatch) {
        $match = $m;
    }
}

$emplacements = [];
$idsAffectes = [];
$nbTitulaires = 0;
$joueursDisponibles = [];
$postesLibres = ['titulaire' => [], 'remplacant' => []];

if ($match) {
    foreach (getAffectationsMatch($idMatch) as $affectation) {
        $role = $affectation['isSubstitute'] ? 'remplacant' : 'titulaire';
        $emplacements[$affectation['position']][$role] = $affectation;
        $idsAffectes[] = $affectation['player']['playerId'];
        if (!$affectation['isSubstitute']) {
            $nbTitulaires++;
        }
    }
    foreach (POSTES as $poste => $libellePoste) {
        if (!isset($emplacements[$poste]['titulaire'])) {
            $postesLibres['titulaire'][$poste] = $libellePoste;
        }
        if (!isset($emplacements[$poste]['remplacant'])) {
            $postesLibres['remplacant'][$poste] = $libellePoste;
        }
    }
    foreach (getJoueursActifs() as $joueur) {
        if (!in_array($joueur['playerId'], $idsAffectes)) {
            $joueursDisponibles[] = $joueur;
        }
    }
}

$titre = 'Préparation';
require 'includes/header.php';
?>

<section class="panneau">
    <h1>Préparation</h1>
    <form method="get" class="selecteur">
        <label for="match">Match à préparer</label>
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
        <p class="vide">Sélectionnez un match pour <?= estCoach() ? "composer l'équipe" : "voir la composition" ?>.<br>Seuls les matchs en état « Préparation » sont disponibles.</p>
    <?php else: ?>
        <div class="preparation">
            <div class="postes">
                <?php foreach (POSTES as $poste => $libellePoste): ?>
                    <div class="carte-poste">
                        <h3><?= $libellePoste ?></h3>
                        <?php foreach (['titulaire' => 'Titulaire', 'remplacant' => 'Remplaçant'] as $role => $libelleRole): ?>
                            <?php $affectation = $emplacements[$poste][$role] ?? null; ?>
                            <div class="emplacement">
                                <span class="role"><?= $libelleRole ?></span>
                                <?php if ($affectation): ?>
                                    <div class="joueur-affecte">
                                        <img src="images/avatar.png" alt="" class="avatar">
                                        <div>
                                            <strong><?= e($affectation['player']['firstName'] . ' ' . $affectation['player']['lastName']) ?></strong>
                                            <small>Licence n°<?= $affectation['player']['licenseNumber'] ?></small>
                                        </div>
                                        <?php if (estCoach()): ?>
                                            <form method="post">
                                                <input type="hidden" name="action" value="retirer">
                                                <input type="hidden" name="id" value="<?= $affectation['assignmentId'] ?>">
                                                <button type="submit" class="btn-icone btn-danger" title="Retirer">✖</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (estCoach() && $postesLibres[$role]): ?>
                                        <form method="post" class="ajout-joueur deplacement">
                                            <input type="hidden" name="action" value="deplacer">
                                            <input type="hidden" name="id" value="<?= $affectation['assignmentId'] ?>">
                                            <input type="hidden" name="remplacant" value="<?= $role === 'remplacant' ? '1' : '0' ?>">
                                            <select name="poste" required>
                                                <option value="">Changer de poste</option>
                                                <?php foreach ($postesLibres[$role] as $valeur => $libelle): ?>
                                                    <option value="<?= $valeur ?>"><?= $libelle ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn-icone" title="Déplacer">⇄</button>
                                        </form>
                                    <?php endif; ?>
                                <?php elseif (estCoach()): ?>
                                    <form method="post" class="ajout-joueur">
                                        <input type="hidden" name="action" value="affecter">
                                        <input type="hidden" name="poste" value="<?= $poste ?>">
                                        <input type="hidden" name="remplacant" value="<?= $role === 'remplacant' ? '1' : '0' ?>">
                                        <select name="id_joueur" required>
                                            <option value="">Choisir un joueur</option>
                                            <?php foreach ($joueursDisponibles as $joueur): ?>
                                                <option value="<?= $joueur['playerId'] ?>"><?= e($joueur['firstName'] . ' ' . $joueur['lastName']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn-icone" title="Affecter">+</button>
                                    </form>
                                <?php else: ?>
                                    <p class="vide-petit">Non attribué</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <aside class="carte-match">
                <h2>Détails du match</h2>
                <p><span>Date</span><?= formaterDate($match['matchDate']) ?></p>
                <p><span>Heure</span><?= formaterDate($match['matchDate'], 'H:i') ?></p>
                <p><span>Adversaire</span><strong><?= e($match['opposingTeam']) ?></strong></p>
                <p><span>Lieu</span><?= $match['isHome'] ? 'Domicile' : 'Extérieur' ?></p>
                <p><span>Adresse</span><?= e($match['address']) ?></p>
                <div class="completion <?= $nbTitulaires === 5 ? 'complet' : '' ?>">
                    <?= $nbTitulaires ?> / 5 titulaires
                </div>
            </aside>
        </div>
    <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
