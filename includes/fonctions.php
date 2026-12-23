<?php

require_once __DIR__ . '/../config.php';

session_start();

const ETATS_JOUEUR = [
    'ACTIVE' => 'Actif',
    'INJURED' => 'Blessé',
    'ABSENT' => 'Absent',
    'SUSPENDED' => 'Suspendu',
    'INACTIVE' => 'Inactif',
];

const ETATS_MATCH = [
    'WAITING' => 'En attente',
    'PREPARATION' => 'Préparation',
    'IN_PROGRESS' => 'En cours',
    'FINISHED' => 'Terminé',
];

const RESULTATS = [
    'victoire' => 'Victoire',
    'defaite' => 'Défaite',
    'nul' => 'Nul',
];

const POSTES = [
    'POINT_GUARD' => 'Meneur',
    'SHOOTING_GUARD' => 'Arrière',
    'SMALL_FORWARD' => 'Ailier',
    'POWER_FORWARD' => 'Ailier fort',
    'CENTER' => 'Pivot',
];

function requete(string $methode, string $chemin, ?array $donnees = null): array
{
    $curl = curl_init(API_URL . $chemin);
    $entetes = ['Accept: application/json'];
    if (isset($_SESSION['token'])) {
        $entetes[] = 'Authorization: Bearer ' . $_SESSION['token'];
    }
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $methode);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    if ($donnees !== null) {
        $entetes[] = 'Content-Type: application/json';
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($donnees));
    }
    curl_setopt($curl, CURLOPT_HTTPHEADER, $entetes);

    $reponse = curl_exec($curl);
    $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    if ($code === 401 && isset($_SESSION['token'])) {
        unset($_SESSION['token']);
        ajouterMessage('erreur', 'Votre session a expiré, veuillez vous reconnecter.');
        rediriger('authentification.php');
    }

    return [
        'code' => $reponse === false ? 0 : $code,
        'data' => $reponse === false ? null : json_decode($reponse, true),
    ];
}

function apiGet(string $chemin): array
{
    $reponse = requete('GET', $chemin);
    if ($reponse['code'] === 0) {
        ajouterMessage('erreur', messageErreur($reponse));
    }
    return $reponse['code'] === 200 && is_array($reponse['data']) ? $reponse['data'] : [];
}

function estSucces(array $reponse): bool
{
    return $reponse['code'] >= 200 && $reponse['code'] < 300;
}

function messageErreur(array $reponse): string
{
    if ($reponse['code'] === 0) {
        return 'Erreur - Le serveur est injoignable, vérifiez que le backend est lancé.';
    }
    if ($reponse['code'] === 403) {
        return "Erreur - Vous n'avez pas les droits nécessaires.";
    }
    return $reponse['data']['message'] ?? 'Erreur - Une erreur imprévue est survenue.';
}

function ajouterMessage(string $type, string $texte): void
{
    $_SESSION['message'] = ['type' => $type, 'texte' => $texte];
}

function traiterReponse(array $reponse, string $messageSucces): bool
{
    if (estSucces($reponse)) {
        ajouterMessage('succes', $messageSucces);
        return true;
    }
    ajouterMessage('erreur', messageErreur($reponse));
    return false;
}

function rediriger(string $url): void
{
    header('Location: ' . $url);
    exit();
}

function exigerConnexion(): void
{
    if (empty($_SESSION['token'])) {
        rediriger('authentification.php');
    }
}

function estCoach(): bool
{
    return in_array('ROLE_ADMIN', $_SESSION['roles'] ?? []);
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES);
}

function formaterDate(?string $date, string $format = 'd/m/Y'): string
{
    return $date ? (new DateTime($date))->format($format) : '';
}

function nombreOuNull(?string $valeur): ?float
{
    return ($valeur === null || $valeur === '') ? null : (float) $valeur;
}

function entierOuNull(?string $valeur): ?int
{
    return ($valeur === null || $valeur === '') ? null : (int) $valeur;
}
