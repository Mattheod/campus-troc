<?php
require __DIR__ . '/includes/init.php';

$idUtilisateur = exiger_connexion();
$utilisateur = trouver_utilisateur($idUtilisateur);

$infos = [
    'nom' => $utilisateur['nom'],
    'prenom' => $utilisateur['prenom'],
    'email' => $utilisateur['email'],
    'telephone' => $utilisateur['telephone'] ?? '',
];
$erreurs = [];

if (est_post() && post('action') === 'infos') {
    $infos = donnees_utilisateur();
    $erreurs = valider_utilisateur($infos);

    if (!$erreurs && !modifier_utilisateur($idUtilisateur, $infos)) {
        $erreurs['email'] = 'Cette adresse email est déjà utilisée.';
    }
    if (!$erreurs) {
        $_SESSION['utilisateur']['prenom'] = $infos['prenom'];
        flash('succes', 'Vos informations ont été enregistrées.');
        rediriger('compte.php');
    }
}

if (est_post() && post('action') === 'mot_de_passe') {
    $nouveau = post_brut('nouveau_mot_de_passe');

    if (!password_verify(post_brut('mot_de_passe_actuel'), $utilisateur['mot_de_passe'])) {
        $erreurs['mot_de_passe_actuel'] = 'Le mot de passe actuel est incorrect.';
    }
    $erreurNouveau = valider_mot_de_passe($nouveau, post_brut('confirmation'));
    if ($erreurNouveau) {
        $erreurs['nouveau_mot_de_passe'] = $erreurNouveau;
    }

    if (!$erreurs) {
        changer_mot_de_passe($idUtilisateur, $nouveau);
        flash('succes', 'Votre mot de passe a été changé.');
        rediriger('compte.php');
    }
}

if (est_post() && post('action') === 'supprimer') {
    if (password_verify(post_brut('mot_de_passe'), $utilisateur['mot_de_passe'])) {
        supprimer_utilisateur($idUtilisateur);
        deconnecter();
        flash('succes', 'Votre compte a été supprimé.');
        rediriger('index.php');
    }
    $erreurs['suppression'] = "Mot de passe incorrect : votre compte n'a pas été supprimé.";
}

afficher('compte', [
    'titre' => 'Mon compte',
    'utilisateur' => $utilisateur,
    'infos' => $infos,
    'erreurs' => $erreurs,
]);
