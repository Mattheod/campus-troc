<?php
require __DIR__ . '/includes/init.php';

if (est_connecte()) {
    rediriger('index.php');
}

$infos = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''];
$erreurs = [];

if (est_post()) {
    $infos = donnees_utilisateur();
    $motDePasse = post_brut('mot_de_passe');

    $erreurs = valider_utilisateur($infos);
    $erreurMotDePasse = valider_mot_de_passe($motDePasse, post_brut('confirmation'));
    if ($erreurMotDePasse) {
        $erreurs['mot_de_passe'] = $erreurMotDePasse;
    }

    if (!$erreurs) {
        $id = creer_utilisateur($infos, $motDePasse);

        if ($id) {
            connecter(trouver_utilisateur($id));
            flash('succes', 'Bienvenue sur Campus Troc, ' . $infos['prenom'] . ' !');
            rediriger('index.php');
        }
        $erreurs['email'] = 'Cette adresse email est déjà utilisée.';
    }
}

afficher('inscription', [
    'titre' => 'Inscription',
    'infos' => $infos,
    'erreurs' => $erreurs,
]);
