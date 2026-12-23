<?php

function getAffectationsMatch(int $idMatch): array
{
    return apiGet('/match-assignments/match/' . $idMatch);
}

function creerAffectation(int $idJoueur, int $idMatch, string $poste, bool $remplacant): array
{
    return requete('POST', '/match-assignments', [
        'player' => ['playerId' => $idJoueur],
        'match' => ['matchId' => $idMatch],
        'position' => $poste,
        'isSubstitute' => $remplacant,
    ]);
}

function deplacerAffectation(int $id, string $poste, bool $remplacant): array
{
    return requete('PUT', '/match-assignments', [
        'assignmentId' => $id,
        'position' => $poste,
        'isSubstitute' => $remplacant,
    ]);
}

function noterAffectation(array $affectation, ?float $note): array
{
    return requete('PUT', '/match-assignments', [
        'assignmentId' => $affectation['assignmentId'],
        'position' => $affectation['position'],
        'isSubstitute' => $affectation['isSubstitute'],
        'rating' => $note,
    ]);
}

function supprimerAffectation(int $id): array
{
    return requete('DELETE', '/match-assignments/' . $id);
}
