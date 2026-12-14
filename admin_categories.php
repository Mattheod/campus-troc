<?php
require __DIR__ . '/includes/init.php';

exiger_admin();

$nouvelle = ['nom' => '', 'type' => 'objet'];
$erreurs = [];
$renommage = null;
$action = est_post() ? post('action') : '';

if ($action === 'ajouter') {
    $nouvelle = ['nom' => post('nom'), 'type' => post('type')];

    $erreurNom = valider_nom_categorie($nouvelle['nom']);
    if ($erreurNom) {
        $erreurs['nom'] = $erreurNom;
    }
    if (!isset(TYPES_CATEGORIE[$nouvelle['type']])) {
        $erreurs['type'] = 'Choisissez un type dans la liste.';
    }

    if (!$erreurs) {
        if (ajouter_categorie($nouvelle['nom'], $nouvelle['type'])) {
            flash('succes', 'La catégorie « ' . $nouvelle['nom'] . ' » a été ajoutée.');
            rediriger('admin_categories.php');
        }
        $erreurs['nom'] = 'Une catégorie porte déjà ce nom.';
    }
}

if ($action === 'renommer' || $action === 'supprimer') {
    $categorie = trouver_categorie((int) post('id_categorie'));

    if (!$categorie) {
        erreur(404);
    }
}

if ($action === 'renommer') {
    $nom = post('nom');
    $erreur = valider_nom_categorie($nom);

    if ($erreur === null && !renommer_categorie($categorie['id_categorie'], $nom)) {
        $erreur = 'Une catégorie porte déjà ce nom.';
    }
    if ($erreur === null) {
        flash('succes', 'La catégorie « ' . $categorie['nom'] . ' » est renommée en « ' . $nom . ' ».');
        rediriger('admin_categories.php');
    }
    $renommage = ['id' => (int) $categorie['id_categorie'], 'nom' => $nom, 'erreur' => $erreur];
}

if ($action === 'supprimer') {
    if (supprimer_categorie($categorie['id_categorie'])) {
        flash('succes', 'La catégorie « ' . $categorie['nom'] . ' » a été supprimée.');
    } else {
        flash('erreur', 'La catégorie « ' . $categorie['nom'] . ' » contient encore des annonces : elle ne peut pas être supprimée.');
    }
    rediriger('admin_categories.php');
}

afficher('admin_categories', [
    'titre' => 'Catégories',
    'categories' => categories_avec_nombre_annonces(),
    'nouvelle' => $nouvelle,
    'erreurs' => $erreurs,
    'renommage' => $renommage,
]);
