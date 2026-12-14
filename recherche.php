<?php
require __DIR__ . '/includes/init.php';

$categories = lister_categories();
$criteres = [
    'mot' => get('mot'),
    'prix_max' => str_replace(',', '.', get('prix_max')),
    'categorie' => get('categorie'),
];
$erreurs = [];
$annonces = null;

if (isset($_GET['mot'])) {
    if ($criteres['mot'] === '') {
        $erreurs['mot'] = 'Saisissez un mot à rechercher.';
    }
    if ($criteres['prix_max'] !== '' && (!is_numeric($criteres['prix_max']) || $criteres['prix_max'] < 0)) {
        $erreurs['prix_max'] = 'Le prix maximum doit être un nombre positif.';
    }
    if ($criteres['categorie'] !== '' && !in_array($criteres['categorie'], array_column($categories, 'id_categorie'))) {
        $erreurs['categorie'] = "Cette catégorie n'existe pas.";
    }

    if (!$erreurs) {
        $annonces = rechercher_annonces(
            $criteres['mot'],
            $criteres['prix_max'] === '' ? null : (float) $criteres['prix_max'],
            $criteres['categorie'] === '' ? null : (int) $criteres['categorie']
        );
    }
}

afficher('recherche', [
    'titre' => 'Recherche',
    'categories' => $categories,
    'criteres' => $criteres,
    'erreurs' => $erreurs,
    'annonces' => $annonces,
]);
