<?php

function connecter(string $utilisateur, string $motDePasse): array
{
    return requete('POST', '/auth/login', [
        'username' => trim($utilisateur),
        'password' => $motDePasse,
    ]);
}
