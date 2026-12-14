<?php

function connecter(array $utilisateur): void
{
    session_regenerate_id(true);
    $_SESSION['utilisateur'] = [
        'id' => (int) $utilisateur['id_utilisateur'],
        'prenom' => $utilisateur['prenom'],
        'role' => $utilisateur['role'],
    ];
}

function deconnecter(): void
{
    unset($_SESSION['utilisateur']);
    session_regenerate_id(true);
}

function est_connecte(): bool
{
    return isset($_SESSION['utilisateur']);
}

function est_admin(): bool
{
    return est_connecte() && $_SESSION['utilisateur']['role'] === 'admin';
}

function utilisateur_connecte(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

function id_utilisateur(): ?int
{
    return $_SESSION['utilisateur']['id'] ?? null;
}

function exiger_connexion(): int
{
    if (!est_connecte()) {
        flash('info', 'Connectez-vous pour accéder à cette page.');
        rediriger('connexion.php');
    }
    return id_utilisateur();
}

function exiger_admin(): void
{
    exiger_connexion();

    if (!est_admin()) {
        erreur(403);
    }
}

function est_auteur(array $annonce): bool
{
    return (int) $annonce['id_utilisateur'] === id_utilisateur();
}

function peut_voir(array $annonce): bool
{
    return $annonce['statut'] === 'en_ligne' || est_auteur($annonce) || est_admin();
}
