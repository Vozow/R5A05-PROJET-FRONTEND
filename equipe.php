<?php
require_once 'includes/fonctions.php';
require_once 'controleur/joueur.php';
require_once 'controleur/commentaire.php';
exigerConnexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $idJoueur = (int) ($_POST['id_joueur'] ?? 0);

    if ($action === 'ajouter') {
        $ok = traiterReponse(creerJoueur($_POST), 'Joueur ajouté avec succès.');
        rediriger($ok ? 'equipe.php' : 'equipe.php?ajouter');
    }
    if ($action === 'modifier') {
        $ok = traiterReponse(modifierJoueur($id, $_POST), 'Joueur modifié avec succès.');
        rediriger($ok ? 'equipe.php' : 'equipe.php?modifier=' . $id);
    }
    if ($action === 'supprimer') {
        traiterReponse(supprimerJoueur($id), 'Joueur supprimé avec succès.');
    }
    if ($action === 'ajouter_commentaire') {
        traiterReponse(creerCommentaire($idJoueur, $_POST['contenu'] ?? ''), 'Commentaire ajouté.');
        rediriger('equipe.php?detail=' . $idJoueur);
    }
    if ($action === 'modifier_commentaire') {
        traiterReponse(modifierCommentaire($id, $_POST['contenu'] ?? ''), 'Commentaire modifié.');
        rediriger('equipe.php?detail=' . $idJoueur);
    }
    if ($action === 'supprimer_commentaire') {
        traiterReponse(supprimerCommentaire($id), 'Commentaire supprimé.');
        rediriger('equipe.php?detail=' . $idJoueur);
    }
    rediriger('equipe.php');
}

$recherche = trim($_GET['recherche'] ?? '');
$etatFiltre = $_GET['etat'] ?? '';
$idDetail = (int) ($_GET['detail'] ?? 0);
$idCommentaireModifie = (int) ($_GET['commentaire'] ?? 0);
$idCommentaireSupprime = (int) ($_GET['supprimer_commentaire'] ?? 0);

$joueurs = getJoueurs();
usort($joueurs, fn($a, $b) => strcasecmp($a['lastName'], $b['lastName']));
$joueurs = array_filter($joueurs, function ($joueur) use ($recherche, $etatFiltre) {
    $nomComplet = $joueur['lastName'] . ' ' . $joueur['firstName'];
    $correspondNom = $recherche === '' || stripos($nomComplet, $recherche) !== false;
    $correspondEtat = $etatFiltre === '' || $joueur['status'] === $etatFiltre;
    return $correspondNom && $correspondEtat;
});

$joueurEdite = null;
if (estCoach() && isset($_GET['modifier'])) {
    $joueurEdite = getJoueur((int) $_GET['modifier']);
}
$afficherFormulaire = estCoach() && (isset($_GET['ajouter']) || $joueurEdite);

$joueurASupprimer = null;
if (estCoach() && isset($_GET['supprimer'])) {
    $joueurASupprimer = getJoueur((int) $_GET['supprimer']);
}

$titre = 'Équipe';
require 'includes/header.php';
?>

<section class="panneau">
    <div class="entete-panneau">
        <h1>Équipe</h1>
        <?php if (estCoach()): ?>
            <a href="equipe.php?ajouter" class="btn">Ajouter un joueur</a>
        <?php endif; ?>
    </div>

    <?php if ($joueurASupprimer): ?>
        <form method="post" class="confirmation">
            <input type="hidden" name="action" value="supprimer">
            <input type="hidden" name="id" value="<?= $joueurASupprimer['playerId'] ?>">
            <p>Voulez-vous vraiment supprimer <strong><?= e($joueurASupprimer['firstName'] . ' ' . $joueurASupprimer['lastName']) ?></strong> ?</p>
            <div class="actions-formulaire">
                <a href="equipe.php" class="btn btn-secondaire">Annuler</a>
                <button type="submit" class="btn">Supprimer</button>
            </div>
        </form>
    <?php endif; ?>

    <?php if ($afficherFormulaire): ?>
        <form method="post" class="formulaire">
            <h2><?= $joueurEdite ? 'Modifier ' . e($joueurEdite['firstName'] . ' ' . $joueurEdite['lastName']) : 'Nouveau joueur' ?></h2>
            <input type="hidden" name="action" value="<?= $joueurEdite ? 'modifier' : 'ajouter' ?>">
            <input type="hidden" name="id" value="<?= $joueurEdite['playerId'] ?? '' ?>">
            <div class="grille-champs">
                <label>Nom
                    <input type="text" name="nom" value="<?= e($joueurEdite['lastName'] ?? '') ?>" required>
                </label>
                <label>Prénom
                    <input type="text" name="prenom" value="<?= e($joueurEdite['firstName'] ?? '') ?>" required>
                </label>
                <label>Numéro de licence
                    <input type="number" name="licence" min="1" max="99999999" value="<?= $joueurEdite['licenseNumber'] ?? '' ?>" required>
                </label>
                <label>Date de naissance
                    <input type="date" name="naissance" max="<?= date('Y-m-d', strtotime('-1 day')) ?>" value="<?= $joueurEdite['birthDate'] ?? '' ?>" required>
                </label>
                <label>Poids (kg)
                    <input type="number" name="poids" min="30" max="200" step="0.1" value="<?= $joueurEdite['weight'] ?? '' ?>" required>
                </label>
                <label>Taille (m)
                    <input type="number" name="taille" min="1" max="2.5" step="0.01" value="<?= $joueurEdite['height'] ?? '' ?>" required>
                </label>
                <label>État
                    <select name="etat">
                        <?php foreach (ETATS_JOUEUR as $code => $libelle): ?>
                            <option value="<?= $code ?>" <?= ($joueurEdite['status'] ?? 'ACTIVE') === $code ? 'selected' : '' ?>><?= $libelle ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <div class="actions-formulaire">
                <a href="equipe.php" class="btn btn-secondaire">Annuler</a>
                <button type="submit" class="btn"><?= $joueurEdite ? 'Enregistrer' : 'Ajouter' ?></button>
            </div>
        </form>
    <?php endif; ?>

    <form method="get" class="filtres">
        <input type="search" name="recherche" value="<?= e($recherche) ?>" placeholder="Rechercher un joueur...">
        <select name="etat">
            <option value="">Tous les états</option>
            <?php foreach (ETATS_JOUEUR as $code => $libelle): ?>
                <option value="<?= $code ?>" <?= $etatFiltre === $code ? 'selected' : '' ?>><?= $libelle ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-petit">Filtrer</button>
        <?php if ($recherche !== '' || $etatFiltre !== ''): ?>
            <a href="equipe.php" class="lien-secondaire">Réinitialiser</a>
        <?php endif; ?>
    </form>

    <?php if (empty($joueurs)): ?>
        <p class="vide">Aucun joueur trouvé.</p>
    <?php else: ?>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead>
                <tr>
                    <th></th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Licence</th>
                    <th>Poids</th>
                    <th>Taille</th>
                    <th>Naissance</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($joueurs as $joueur): ?>
                    <?php $id = $joueur['playerId']; ?>
                    <tr>
                        <td><img src="images/avatar.png" alt="" class="avatar"></td>
                        <td><?= e($joueur['lastName']) ?></td>
                        <td><?= e($joueur['firstName']) ?></td>
                        <td><?= $joueur['licenseNumber'] ?></td>
                        <td><?= $joueur['weight'] !== null ? $joueur['weight'] . ' kg' : '' ?></td>
                        <td><?= $joueur['height'] !== null ? number_format($joueur['height'], 2, ',', ' ') . ' m' : '' ?></td>
                        <td><?= formaterDate($joueur['birthDate']) ?></td>
                        <td><span class="badge badge-<?= strtolower($joueur['status'] ?? '') ?>"><?= ETATS_JOUEUR[$joueur['status']] ?? '' ?></span></td>
                        <td>
                            <div class="actions">
                                <?php if (estCoach()): ?>
                                    <a href="equipe.php?modifier=<?= $id ?>" class="btn-icone" title="Modifier">✎</a>
                                <?php endif; ?>
                                <a href="equipe.php<?= $idDetail === $id ? '' : '?detail=' . $id ?>" class="btn-icone <?= $idDetail === $id ? 'ouvert' : '' ?>" title="Commentaires">☰</a>
                                <a href="statistique.php?joueur=<?= $id ?>" class="btn-texte">Stats</a>
                                <?php if (estCoach()): ?>
                                    <a href="equipe.php?supprimer=<?= $id ?>" class="btn-icone btn-danger" title="Supprimer">✖</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php if ($idDetail === $id): ?>
                        <?php $commentaires = getCommentairesJoueur($id); ?>
                        <tr class="ligne-detail">
                            <td colspan="9">
                                <div class="commentaires">
                                    <h3>Commentaires</h3>
                                    <?php if (empty($commentaires)): ?>
                                        <p class="vide-petit">Aucun commentaire pour ce joueur.</p>
                                    <?php endif; ?>
                                    <?php foreach ($commentaires as $commentaire): ?>
                                        <?php if (estCoach() && $idCommentaireModifie === $commentaire['commentId']): ?>
                                            <form method="post" class="commentaire">
                                                <input type="hidden" name="action" value="modifier_commentaire">
                                                <input type="hidden" name="id" value="<?= $commentaire['commentId'] ?>">
                                                <input type="hidden" name="id_joueur" value="<?= $id ?>">
                                                <textarea name="contenu" rows="2" maxlength="2000" required><?= e($commentaire['content']) ?></textarea>
                                                <button type="submit" class="btn btn-petit">Enregistrer</button>
                                                <a href="equipe.php?detail=<?= $id ?>" class="lien-secondaire">Annuler</a>
                                            </form>
                                        <?php elseif (estCoach() && $idCommentaireSupprime === $commentaire['commentId']): ?>
                                            <form method="post" class="commentaire confirmation">
                                                <input type="hidden" name="action" value="supprimer_commentaire">
                                                <input type="hidden" name="id" value="<?= $commentaire['commentId'] ?>">
                                                <input type="hidden" name="id_joueur" value="<?= $id ?>">
                                                <p>Supprimer « <?= e($commentaire['content']) ?> » ?</p>
                                                <a href="equipe.php?detail=<?= $id ?>" class="lien-secondaire">Annuler</a>
                                                <button type="submit" class="btn btn-petit">Supprimer</button>
                                            </form>
                                        <?php else: ?>
                                            <div class="commentaire">
                                                <p>« <?= e($commentaire['content']) ?> »</p>
                                                <?php if (estCoach()): ?>
                                                    <a href="equipe.php?detail=<?= $id ?>&commentaire=<?= $commentaire['commentId'] ?>" class="btn-icone" title="Modifier">✎</a>
                                                    <a href="equipe.php?detail=<?= $id ?>&supprimer_commentaire=<?= $commentaire['commentId'] ?>" class="btn-icone btn-danger" title="Supprimer">✖</a>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                    <?php if (estCoach()): ?>
                                        <form method="post" class="nouveau-commentaire">
                                            <input type="hidden" name="action" value="ajouter_commentaire">
                                            <input type="hidden" name="id_joueur" value="<?= $id ?>">
                                            <textarea name="contenu" rows="2" maxlength="2000" placeholder="Écrire un commentaire..." required></textarea>
                                            <button type="submit" class="btn btn-petit">Ajouter</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="compteur"><?= count($joueurs) ?> joueur(s)</p>
    <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
