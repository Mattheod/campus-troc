<?php
require __DIR__ . '/includes/init.php';

$idUtilisateur = exiger_connexion();

afficher('mes_annonces', [
    'titre' => 'Mes annonces',
    'annonces' => annonces_utilisateur($idUtilisateur),
]);
