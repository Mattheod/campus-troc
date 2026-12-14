<?php
require __DIR__ . '/includes/init.php';

if (est_connecte()) {
    rediriger('index.php');
}

$email = '';
$erreur = null;

if (est_post()) {
    $email = post('email');
    $utilisateur = trouver_utilisateur_par_email($email);

    if ($utilisateur && password_verify(post_brut('mot_de_passe'), $utilisateur['mot_de_passe'])) {
        connecter($utilisateur);
        flash('succes', 'Bonjour ' . $utilisateur['prenom'] . ', bon retour sur Campus Troc !');
        rediriger('index.php');
    }
    $erreur = 'Adresse email ou mot de passe incorrect.';
}

afficher('connexion', [
    'titre' => 'Connexion',
    'email' => $email,
    'erreur' => $erreur,
]);
