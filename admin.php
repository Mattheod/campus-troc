<?php
require __DIR__ . '/includes/init.php';

exiger_admin();

afficher('admin', [
    'titre' => 'Administration',
    'categories' => categories_avec_nombre_annonces(),
    'prixMoyens' => prix_moyens_par_categorie(),
    'sansPhoto' => annonces_en_ligne_sans_photo(),
]);
