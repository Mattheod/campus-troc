<?php
require __DIR__ . '/includes/init.php';

exiger_connexion();

$existante = trouver_annonce((int) get('id'));

if (!$existante) {
    erreur(404);
}
if (!est_auteur($existante)) {
    erreur(403, "Seul l'auteur d'une annonce peut la modifier.");
}

$annonce = [
    'titre' => $existante['titre'],
    'description' => $existante['description'],
    'prix' => $existante['prix'],
    'ville' => $existante['ville'],
    'id_categorie' => $existante['id_categorie'],
    'etat' => $existante['etat'] ?? '',
];
$erreurs = [];

if (est_post()) {
    $annonce = donnees_annonce();
    $erreurs = valider_annonce($annonce);

    if (!$erreurs) {
        modifier_annonce($existante['id_annonce'], $annonce);
        flash('succes', 'Votre annonce a été modifiée.');
        rediriger('annonce.php?id=' . $existante['id_annonce']);
    }
}

afficher('formulaire_annonce', [
    'titre' => "Modifier l'annonce",
    'action' => 'modifier_annonce.php?id=' . $existante['id_annonce'],
    'bouton' => 'Enregistrer les modifications',
    'annonce' => $annonce,
    'erreurs' => $erreurs,
    'categories' => lister_categories(),
]);
