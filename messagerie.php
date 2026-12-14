<?php
require __DIR__ . '/includes/init.php';

$idUtilisateur = exiger_connexion();

afficher('messagerie', [
    'titre' => 'Messagerie',
    'conversations' => conversations_utilisateur($idUtilisateur),
]);
