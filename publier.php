<?php
require __DIR__ . '/includes/init.php';

$idUtilisateur = exiger_connexion();

$annonce = ['titre' => '', 'description' => '', 'prix' => '', 'ville' => '', 'id_categorie' => '', 'etat' => ''];
$erreurs = [];

if (est_post()) {
    $annonce = donnees_annonce();
    $erreurs = valider_annonce($annonce);

    if (!$erreurs) {
        $id = creer_annonce($idUtilisateur, $annonce);
        flash('succes', 'Votre annonce est en ligne.');
        rediriger('annonce.php?id=' . $id);
    }
}

afficher('formulaire_annonce', [
    'titre' => 'Publier une annonce',
    'action' => 'publier.php',
    'bouton' => "Publier l'annonce",
    'annonce' => $annonce,
    'erreurs' => $erreurs,
    'categories' => lister_categories(),
]);
