<?php
require __DIR__ . '/includes/init.php';

exiger_admin();

if (!est_post()) {
    rediriger('admin.php');
}

$annonce = trouver_annonce((int) post('id_annonce'));

if (!$annonce) {
    erreur(404);
}

changer_statut($annonce['id_annonce'], 'retiree');
flash('succes', "L'annonce « " . $annonce['titre'] . ' » a été retirée du site.');

rediriger('annonce.php?id=' . $annonce['id_annonce']);
