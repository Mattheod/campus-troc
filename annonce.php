<?php
require __DIR__ . '/includes/init.php';

$annonce = trouver_annonce((int) get('id'));

if (!$annonce) {
    erreur(404);
}
if (!peut_voir($annonce)) {
    erreur(403, "Cette annonce n'est plus en ligne.");
}

$peutEcrire = est_connecte() && !est_auteur($annonce) && $annonce['statut'] === 'en_ligne';
$message = '';
$erreur = null;

if (est_post()) {
    $idUtilisateur = exiger_connexion();
    if (!$peutEcrire) {
        erreur(403, "Vous ne pouvez pas écrire au sujet de cette annonce.");
    }
    $message = post('message');
    $erreur = valider_message($annonce, $idUtilisateur, (int) $annonce['id_utilisateur'], $message);

    if ($erreur === null) {
        envoyer_message($annonce['id_annonce'], $idUtilisateur, $annonce['id_utilisateur'], $message);
        flash('succes', 'Votre message a été envoyé.');
        rediriger('conversation.php?annonce=' . $annonce['id_annonce'] . '&avec=' . $annonce['id_utilisateur']);
    }
}

afficher('annonce', [
    'titre' => $annonce['titre'],
    'annonce' => $annonce,
    'photos' => photos_annonce($annonce['id_annonce']),
    'enFavori' => est_connecte() && est_favori(id_utilisateur(), $annonce['id_annonce']),
    'peutEcrire' => $peutEcrire,
    'message' => $message,
    'erreur' => $erreur,
]);
