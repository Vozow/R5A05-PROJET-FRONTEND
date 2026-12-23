<?php

function getCommentairesJoueur(int $idJoueur): array
{
    return apiGet('/comments/player/' . $idJoueur);
}

function getMesCommentaires(): array
{
    return apiGet('/comments');
}

function creerCommentaire(int $idJoueur, string $contenu): array
{
    return requete('POST', '/comments', [
        'content' => trim($contenu),
        'player' => ['playerId' => $idJoueur],
    ]);
}

function modifierCommentaire(int $id, string $contenu): array
{
    return requete('PUT', '/comments', [
        'commentId' => $id,
        'content' => trim($contenu),
    ]);
}

function supprimerCommentaire(int $id): array
{
    return requete('DELETE', '/comments/' . $id);
}
