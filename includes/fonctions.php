<?php

function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function get(string $champ): string
{
    $valeur = $_GET[$champ] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function post(string $champ): string
{
    $valeur = $_POST[$champ] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function post_brut(string $champ): string
{
    $valeur = $_POST[$champ] ?? '';
    return is_string($valeur) ? $valeur : '';
}

function est_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function rediriger(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function messages_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function afficher(string $vue, array $donnees = []): void
{
    $nbNonLus = est_connecte() ? nb_messages_non_lus(id_utilisateur()) : 0;
    $flashs = messages_flash();
    extract($donnees);

    require __DIR__ . '/../views/layout/header.php';
    require __DIR__ . '/../views/' . $vue . '.php';
    require __DIR__ . '/../views/layout/footer.php';
}

function erreur(int $code, string $message = ''): void
{
    $pages = [
        403 => ['Accès interdit', "Vous n'avez pas le droit d'accéder à cette page."],
        404 => ['Page introuvable', "Cette page n'existe pas ou n'existe plus."],
    ];
    [$titre, $messageParDefaut] = $pages[$code];

    http_response_code($code);
    afficher('erreur', [
        'titre' => $titre,
        'code' => $code,
        'message' => $message ?: $messageParDefaut,
    ]);
    exit;
}

function prix($prix): string
{
    $prix = (float) $prix;

    if ($prix == 0) {
        return 'Don';
    }

    $decimales = floor($prix) == $prix ? 0 : 2;
    return number_format($prix, $decimales, ',', "\u{a0}") . "\u{a0}€";
}

function date_fr(string $date, string $format = 'd/m/Y'): string
{
    return date($format, strtotime($date));
}

function photo(?string $chemin): string
{
    if ($chemin !== null && file_exists(__DIR__ . '/../' . $chemin)) {
        return $chemin;
    }
    return 'assets/img/photo-defaut.svg';
}
