<?php

const TYPES_CATEGORIE = [
    'objet' => 'Objets',
    'service' => 'Services',
    'logement' => 'Logement',
];

function lister_categories(): array
{
    return db()->query('SELECT * FROM categorie ORDER BY id_categorie')->fetchAll();
}

function trouver_categorie(int $id): ?array
{
    $requete = db()->prepare('SELECT * FROM categorie WHERE id_categorie = ?');
    $requete->execute([$id]);
    return $requete->fetch() ?: null;
}

function categories_avec_nombre_annonces(): array
{
    return db()->query(
        "SELECT c.id_categorie, c.nom, c.type,
                COUNT(a.id_annonce) AS nb_annonces,
                COUNT(CASE WHEN a.statut = 'en_ligne' THEN 1 END) AS nb_en_ligne
         FROM categorie c
         LEFT JOIN annonce a ON a.id_categorie = c.id_categorie
         GROUP BY c.id_categorie, c.nom, c.type
         ORDER BY c.id_categorie"
    )->fetchAll();
}

function prix_moyens_par_categorie(): array
{
    return db()->query(
        "SELECT c.nom, ROUND(AVG(a.prix), 2) AS prix_moyen, COUNT(*) AS nb_annonces
         FROM annonce a
         JOIN categorie c ON c.id_categorie = a.id_categorie
         WHERE a.statut = 'en_ligne' AND a.prix > 0
         GROUP BY c.id_categorie, c.nom
         ORDER BY c.id_categorie"
    )->fetchAll();
}

function valider_nom_categorie(string $nom): ?string
{
    if ($nom === '' || mb_strlen($nom) > 50) {
        return 'Le nom est obligatoire (50 caractères au maximum).';
    }
    return null;
}

function ajouter_categorie(string $nom, string $type): bool
{
    $requete = db()->prepare('INSERT INTO categorie (nom, type) VALUES (?, ?)');

    try {
        $requete->execute([$nom, $type]);
    } catch (PDOException $e) {
        if (code_erreur_sql($e) === ERREUR_DOUBLON) {
            return false;
        }
        throw $e;
    }

    return true;
}

function renommer_categorie(int $id, string $nom): bool
{
    $requete = db()->prepare('UPDATE categorie SET nom = ? WHERE id_categorie = ?');

    try {
        $requete->execute([$nom, $id]);
    } catch (PDOException $e) {
        if (code_erreur_sql($e) === ERREUR_DOUBLON) {
            return false;
        }
        throw $e;
    }

    return true;
}

function supprimer_categorie(int $id): bool
{
    $requete = db()->prepare('DELETE FROM categorie WHERE id_categorie = ?');

    try {
        $requete->execute([$id]);
    } catch (PDOException $e) {
        if (code_erreur_sql($e) === ERREUR_CLE_UTILISEE) {
            return false;
        }
        throw $e;
    }

    return true;
}
