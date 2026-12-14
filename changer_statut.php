<?php
require __DIR__ . '/includes/init.php';

exiger_connexion();

if (!est_post()) {
    rediriger('mes_annonces.php');
}

$annonce = trouver_annonce((int) post('id_annonce'));

if (!$annonce) {
    erreur(404);
}
if (!est_auteur($annonce)) {
    erreur(403, "Seul l'auteur d'une annonce peut changer son statut.");
}

$statut = post('statut');

if (isset(STATUTS[$statut])) {
    changer_statut($annonce['id_annonce'], $statut);
    flash('succes', '« ' . $annonce['titre'] . ' » est maintenant : ' . mb_strtolower(STATUTS[$statut]) . '.');
} else {
    flash('erreur', "Ce statut n'existe pas.");
}

rediriger('mes_annonces.php');
