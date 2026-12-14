<?php
require __DIR__ . '/includes/init.php';

afficher('accueil', [
    'titre' => 'Accueil',
    'categories' => lister_categories(),
    'annonces' => dernieres_annonces(),
]);
