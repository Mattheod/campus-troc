<?php

const ETATS = [
    'comme_neuf' => 'Comme neuf',
    'tres_bon' => 'Très bon état',
    'bon' => 'Bon état',
    'correct' => 'État correct',
];

const STATUTS = [
    'en_ligne' => 'En ligne',
    'reservee' => 'Réservée',
    'vendue' => 'Vendue',
    'retiree' => 'Retirée',
];

function dernieres_annonces(): array
{
    return db()->query(
        "SELECT a.id_annonce, a.titre, a.prix, a.ville, a.date_publication,
                c.nom AS categorie, p.chemin AS photo
         FROM annonce a
         JOIN categorie c ON c.id_categorie = a.id_categorie
         LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
         WHERE a.statut = 'en_ligne'
         ORDER BY a.date_publication DESC
         LIMIT 10"
    )->fetchAll();
}

function annonces_categorie(int $idCategorie): array
{
    $requete = db()->prepare(
        "SELECT a.id_annonce, a.titre, a.prix, a.ville, a.date_publication,
                c.nom AS categorie, p.chemin AS photo
         FROM annonce a
         JOIN categorie c ON c.id_categorie = a.id_categorie
         LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
         WHERE a.statut = 'en_ligne' AND a.id_categorie = ?
         ORDER BY a.prix, a.date_publication DESC"
    );
    $requete->execute([$idCategorie]);
    return $requete->fetchAll();
}

function rechercher_annonces(string $mot, ?float $prixMax, ?int $idCategorie): array
{
    $motif = '%' . addcslashes($mot, '%_\\') . '%';

    $sql = "SELECT a.id_annonce, a.titre, a.prix, a.ville, a.date_publication,
                   c.nom AS categorie, p.chemin AS photo
            FROM annonce a
            JOIN categorie c ON c.id_categorie = a.id_categorie
            LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
            WHERE a.statut = 'en_ligne' AND (a.titre LIKE ? OR a.description LIKE ?)";
    $parametres = [$motif, $motif];

    if ($prixMax !== null) {
        $sql .= ' AND a.prix <= ?';
        $parametres[] = $prixMax;
    }
    if ($idCategorie !== null) {
        $sql .= ' AND a.id_categorie = ?';
        $parametres[] = $idCategorie;
    }

    $requete = db()->prepare($sql . ' ORDER BY a.date_publication DESC');
    $requete->execute($parametres);
    return $requete->fetchAll();
}

function trouver_annonce(int $id): ?array
{
    $requete = db()->prepare(
        'SELECT a.*, c.nom AS categorie, c.type AS type_categorie,
                u.prenom AS vendeur_prenom, u.telephone AS vendeur_telephone
         FROM annonce a
         JOIN categorie c ON c.id_categorie = a.id_categorie
         JOIN utilisateur u ON u.id_utilisateur = a.id_utilisateur
         WHERE a.id_annonce = ?'
    );
    $requete->execute([$id]);
    return $requete->fetch() ?: null;
}

function photos_annonce(int $idAnnonce): array
{
    $requete = db()->prepare('SELECT chemin FROM photo WHERE id_annonce = ? ORDER BY ordre');
    $requete->execute([$idAnnonce]);
    return $requete->fetchAll(PDO::FETCH_COLUMN);
}

function annonces_utilisateur(int $idUtilisateur): array
{
    $requete = db()->prepare(
        'SELECT a.id_annonce, a.titre, a.prix, a.ville, a.statut, a.date_publication,
                c.nom AS categorie, p.chemin AS photo
         FROM annonce a
         JOIN categorie c ON c.id_categorie = a.id_categorie
         LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
         WHERE a.id_utilisateur = ?
         ORDER BY a.date_publication DESC'
    );
    $requete->execute([$idUtilisateur]);
    return $requete->fetchAll();
}

function annonces_en_ligne_sans_photo(): array
{
    return db()->query(
        "SELECT a.id_annonce, a.titre, a.ville, a.date_publication, u.prenom, u.nom
         FROM annonce a
         JOIN utilisateur u ON u.id_utilisateur = a.id_utilisateur
         WHERE a.statut = 'en_ligne'
           AND NOT EXISTS (SELECT 1 FROM photo p WHERE p.id_annonce = a.id_annonce)
         ORDER BY a.date_publication DESC"
    )->fetchAll();
}

function donnees_annonce(): array
{
    return [
        'titre' => post('titre'),
        'description' => post('description'),
        'prix' => str_replace(',', '.', post('prix')),
        'ville' => post('ville'),
        'id_categorie' => post('id_categorie'),
        'etat' => post('etat'),
    ];
}

function valider_annonce(array $annonce): array
{
    $erreurs = [];

    if ($annonce['titre'] === '' || mb_strlen($annonce['titre']) > 100) {
        $erreurs['titre'] = 'Le titre est obligatoire (100 caractères au maximum).';
    }
    if ($annonce['description'] === '' || mb_strlen($annonce['description']) > 5000) {
        $erreurs['description'] = 'La description est obligatoire (5000 caractères au maximum).';
    }
    if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/', $annonce['prix'])) {
        $erreurs['prix'] = 'Le prix doit être un nombre positif ou nul, par exemple 15 ou 12,50.';
    }
    if ($annonce['ville'] === '' || mb_strlen($annonce['ville']) > 50) {
        $erreurs['ville'] = 'La ville est obligatoire (50 caractères au maximum).';
    }

    $categorie = trouver_categorie((int) $annonce['id_categorie']);

    if (!$categorie) {
        $erreurs['id_categorie'] = 'Choisissez une catégorie.';
    } elseif ($categorie['type'] === 'objet' && !isset(ETATS[$annonce['etat']])) {
        $erreurs['etat'] = "Indiquez l'état de l'objet.";
    } elseif ($categorie['type'] !== 'objet' && $annonce['etat'] !== '') {
        $erreurs['etat'] = "Un service ou un logement n'a pas d'état : choisissez « Aucun ».";
    }

    return $erreurs;
}

function creer_annonce(int $idUtilisateur, array $annonce): int
{
    $requete = db()->prepare(
        'INSERT INTO annonce (titre, description, prix, etat, ville, id_utilisateur, id_categorie)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $requete->execute([
        $annonce['titre'],
        $annonce['description'],
        $annonce['prix'],
        $annonce['etat'] ?: null,
        $annonce['ville'],
        $idUtilisateur,
        $annonce['id_categorie'],
    ]);

    return (int) db()->lastInsertId();
}

function modifier_annonce(int $id, array $annonce): void
{
    $requete = db()->prepare(
        'UPDATE annonce
         SET titre = ?, description = ?, prix = ?, etat = ?, ville = ?, id_categorie = ?
         WHERE id_annonce = ?'
    );
    $requete->execute([
        $annonce['titre'],
        $annonce['description'],
        $annonce['prix'],
        $annonce['etat'] ?: null,
        $annonce['ville'],
        $annonce['id_categorie'],
        $id,
    ]);
}

function changer_statut(int $id, string $statut): void
{
    $requete = db()->prepare('UPDATE annonce SET statut = ? WHERE id_annonce = ?');
    $requete->execute([$statut, $id]);
}
