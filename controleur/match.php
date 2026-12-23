<?php

function trierParDate(array $matchs): array
{
    usort($matchs, fn($a, $b) => strcmp($a['matchDate'] ?? '', $b['matchDate'] ?? ''));
    return $matchs;
}

function getMatchs(): array
{
    return trierParDate(apiGet('/matches'));
}

function getMatchsParEtat(string $etat): array
{
    return trierParDate(apiGet('/matches/status/' . $etat));
}

function donneesMatch(array $formulaire): array
{
    $date = $formulaire['date'] ?? '';
    $heure = substr($formulaire['heure'] ?? '', 0, 5);
    $lieu = $formulaire['lieu'] ?? '';

    return [
        'matchDate' => ($date && $heure) ? $date . 'T' . $heure . ':00' : null,
        'opposingTeam' => trim($formulaire['adversaire'] ?? ''),
        'isHome' => $lieu === '' ? null : $lieu === '1',
        'address' => trim($formulaire['adresse'] ?? ''),
        'status' => ($formulaire['etat'] ?? '') ?: null,
        'teamScore' => entierOuNull($formulaire['score_equipe'] ?? null),
        'opponentScore' => entierOuNull($formulaire['score_adversaire'] ?? null),
    ];
}

function creerMatch(array $formulaire): array
{
    return requete('POST', '/matches', donneesMatch($formulaire));
}

function modifierMatch(int $id, array $formulaire): array
{
    $donnees = donneesMatch($formulaire);
    $donnees['matchId'] = $id;
    return requete('PUT', '/matches', $donnees);
}

function supprimerMatch(int $id): array
{
    return requete('DELETE', '/matches/' . $id);
}

function resultatMatch(array $match): string
{
    if ($match['teamScore'] === null || $match['opponentScore'] === null) {
        return '';
    }
    if ($match['teamScore'] > $match['opponentScore']) {
        return 'victoire';
    }
    return $match['teamScore'] < $match['opponentScore'] ? 'defaite' : 'nul';
}
