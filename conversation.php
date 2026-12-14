<?php
require __DIR__ . '/includes/init.php';

$idUtilisateur = exiger_connexion();

$annonce = trouver_annonce((int) get('annonce'));
$interlocuteur = trouver_utilisateur((int) get('avec'));

if (!$annonce || !$interlocuteur) {
    erreur(404);
}

$idInterlocuteur = (int) $interlocuteur['id_utilisateur'];
$messages = messages_conversation($annonce['id_annonce'], $idUtilisateur, $idInterlocuteur);

if (!$messages) {
    erreur(404);
}

$contenu = '';
$erreur = null;

if (est_post()) {
    $contenu = post('contenu');
    $erreur = valider_message($annonce, $idUtilisateur, $idInterlocuteur, $contenu);

    if ($erreur === null) {
        envoyer_message($annonce['id_annonce'], $idUtilisateur, $idInterlocuteur, $contenu);
        flash('succes', 'Message envoyé.');
        rediriger('conversation.php?annonce=' . $annonce['id_annonce'] . '&avec=' . $idInterlocuteur);
    }
}

marquer_messages_lus($annonce['id_annonce'], $idUtilisateur, $idInterlocuteur);

afficher('conversation', [
    'titre' => 'Conversation avec ' . $interlocuteur['prenom'],
    'annonce' => $annonce,
    'interlocuteur' => $interlocuteur,
    'messages' => $messages,
    'contenu' => $contenu,
    'erreur' => $erreur,
]);
