<?php
require __DIR__ . '/includes/init.php';

$idUtilisateur = exiger_connexion();

if (!est_post()) {
    rediriger('mes_favoris.php');
}

$annonce = trouver_annonce((int) post('id_annonce'));

if (!$annonce) {
    erreur(404);
}

if (post('action') === 'retirer') {
    retirer_favori($idUtilisateur, $annonce['id_annonce']);
    flash('succes', 'Annonce retirée de vos favoris.');
} elseif (est_auteur($annonce)) {
    flash('erreur', 'Vous ne pouvez pas mettre votre propre annonce en favori.');
} elseif ($annonce['statut'] !== 'en_ligne') {
    erreur(403, "Cette annonce n'est plus en ligne.");
} elseif (ajouter_favori($idUtilisateur, $annonce['id_annonce'])) {
    flash('succes', 'Annonce ajoutée à vos favoris.');
} else {
    flash('erreur', 'Cette annonce est déjà dans vos favoris.');
}

if (post('retour') === 'favoris') {
    rediriger('mes_favoris.php');
}
rediriger('annonce.php?id=' . $annonce['id_annonce']);
