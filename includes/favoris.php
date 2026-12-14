<?php

function est_favori(int $idUtilisateur, int $idAnnonce): bool
{
    $requete = db()->prepare('SELECT COUNT(*) FROM favori WHERE id_utilisateur = ? AND id_annonce = ?');
    $requete->execute([$idUtilisateur, $idAnnonce]);
    return $requete->fetchColumn() > 0;
}

function ajouter_favori(int $idUtilisateur, int $idAnnonce): bool
{
    $requete = db()->prepare('INSERT INTO favori (id_utilisateur, id_annonce) VALUES (?, ?)');

    try {
        $requete->execute([$idUtilisateur, $idAnnonce]);
    } catch (PDOException $e) {
        if (code_erreur_sql($e) === ERREUR_DOUBLON) {
            return false;
        }
        throw $e;
    }

    return true;
}

function retirer_favori(int $idUtilisateur, int $idAnnonce): void
{
    $requete = db()->prepare('DELETE FROM favori WHERE id_utilisateur = ? AND id_annonce = ?');
    $requete->execute([$idUtilisateur, $idAnnonce]);
}

function favoris_utilisateur(int $idUtilisateur): array
{
    $requete = db()->prepare(
        'SELECT a.id_annonce, a.titre, a.prix, a.ville, a.statut, a.id_utilisateur, f.date_ajout,
                c.nom AS categorie, p.chemin AS photo
         FROM favori f
         JOIN annonce a ON a.id_annonce = f.id_annonce
         JOIN categorie c ON c.id_categorie = a.id_categorie
         LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
         WHERE f.id_utilisateur = ?
         ORDER BY f.date_ajout DESC'
    );
    $requete->execute([$idUtilisateur]);
    return $requete->fetchAll();
}
