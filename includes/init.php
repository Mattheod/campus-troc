<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/utilisateurs.php';
require_once __DIR__ . '/categories.php';
require_once __DIR__ . '/annonces.php';
require_once __DIR__ . '/favoris.php';
require_once __DIR__ . '/messages.php';

session_start();

set_exception_handler(function (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    require __DIR__ . '/../views/erreur_serveur.php';
});
