<?php
require __DIR__ . '/includes/init.php';

$categorieChoisie = null;
$annonces = [];

if (get('id') !== '') {
    $categorieChoisie = trouver_categorie((int) get('id'));

    if (!$categorieChoisie) {
        erreur(404);
    }
    $annonces = annonces_categorie($categorieChoisie['id_categorie']);
}

afficher('categorie', [
    'titre' => $categorieChoisie['nom'] ?? 'Catégories',
    'categories' => lister_categories(),
    'categorieChoisie' => $categorieChoisie,
    'annonces' => $annonces,
]);
