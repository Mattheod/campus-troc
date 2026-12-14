<?php
require __DIR__ . '/includes/init.php';

$idUtilisateur = exiger_connexion();

afficher('mes_favoris', [
    'titre' => 'Mes favoris',
    'favoris' => favoris_utilisateur($idUtilisateur),
]);
