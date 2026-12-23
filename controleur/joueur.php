<?php

function getJoueurs(): array
{
    return apiGet('/players');
}

function getJoueursActifs(): array
{
    return apiGet('/players/status/ACTIVE');
}

function getJoueur(int $id): ?array
{
    return apiGet('/players/' . $id) ?: null;
}

function donneesJoueur(array $formulaire): array
{
    return [
        'lastName' => trim($formulaire['nom'] ?? ''),
        'firstName' => trim($formulaire['prenom'] ?? ''),
        'licenseNumber' => entierOuNull($formulaire['licence'] ?? null),
        'weight' => nombreOuNull($formulaire['poids'] ?? null),
        'height' => nombreOuNull($formulaire['taille'] ?? null),
        'birthDate' => ($formulaire['naissance'] ?? '') ?: null,
        'status' => ($formulaire['etat'] ?? '') ?: null,
    ];
}

function creerJoueur(array $formulaire): array
{
    return requete('POST', '/players', donneesJoueur($formulaire));
}

function modifierJoueur(int $id, array $formulaire): array
{
    $donnees = donneesJoueur($formulaire);
    $donnees['playerId'] = $id;
    return requete('PUT', '/players', $donnees);
}

function supprimerJoueur(int $id): array
{
    return requete('DELETE', '/players/' . $id);
}

function getStatistiques(int $idJoueur): ?array
{
    return apiGet('/players/' . $idJoueur . '/statistics') ?: null;
}
