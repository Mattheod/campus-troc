<?php

function trouver_utilisateur(int $id): ?array
{
    $requete = db()->prepare('SELECT * FROM utilisateur WHERE id_utilisateur = ?');
    $requete->execute([$id]);
    return $requete->fetch() ?: null;
}

function trouver_utilisateur_par_email(string $email): ?array
{
    $requete = db()->prepare('SELECT * FROM utilisateur WHERE email = ?');
    $requete->execute([$email]);
    return $requete->fetch() ?: null;
}

function donnees_utilisateur(): array
{
    return [
        'nom' => post('nom'),
        'prenom' => post('prenom'),
        'email' => mb_strtolower(post('email')),
        'telephone' => str_replace([' ', '.', '-'], '', post('telephone')),
    ];
}

function valider_utilisateur(array $infos): array
{
    $erreurs = [];

    if ($infos['nom'] === '' || mb_strlen($infos['nom']) > 50) {
        $erreurs['nom'] = 'Le nom est obligatoire (50 caractères au maximum).';
    }
    if ($infos['prenom'] === '' || mb_strlen($infos['prenom']) > 50) {
        $erreurs['prenom'] = 'Le prénom est obligatoire (50 caractères au maximum).';
    }
    if (!filter_var($infos['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($infos['email']) > 255) {
        $erreurs['email'] = "L'adresse email n'est pas valide.";
    }
    if ($infos['telephone'] !== '' && !preg_match('/^\+?[0-9]{10,15}$/', $infos['telephone'])) {
        $erreurs['telephone'] = "Le numéro de téléphone n'est pas valide.";
    }

    return $erreurs;
}

function valider_mot_de_passe(string $motDePasse, string $confirmation): ?string
{
    if (mb_strlen($motDePasse) < 8) {
        return 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if ($motDePasse !== $confirmation) {
        return 'Les deux mots de passe ne sont pas identiques.';
    }
    return null;
}

function creer_utilisateur(array $infos, string $motDePasse): ?int
{
    $requete = db()->prepare(
        'INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, telephone)
         VALUES (?, ?, ?, ?, ?)'
    );

    try {
        $requete->execute([
            $infos['nom'],
            $infos['prenom'],
            $infos['email'],
            password_hash($motDePasse, PASSWORD_DEFAULT),
            $infos['telephone'] ?: null,
        ]);
    } catch (PDOException $e) {
        if (code_erreur_sql($e) === ERREUR_DOUBLON) {
            return null;
        }
        throw $e;
    }

    return (int) db()->lastInsertId();
}

function modifier_utilisateur(int $id, array $infos): bool
{
    $requete = db()->prepare(
        'UPDATE utilisateur SET nom = ?, prenom = ?, email = ?, telephone = ?
         WHERE id_utilisateur = ?'
    );

    try {
        $requete->execute([$infos['nom'], $infos['prenom'], $infos['email'], $infos['telephone'] ?: null, $id]);
    } catch (PDOException $e) {
        if (code_erreur_sql($e) === ERREUR_DOUBLON) {
            return false;
        }
        throw $e;
    }

    return true;
}

function changer_mot_de_passe(int $id, string $motDePasse): void
{
    $requete = db()->prepare('UPDATE utilisateur SET mot_de_passe = ? WHERE id_utilisateur = ?');
    $requete->execute([password_hash($motDePasse, PASSWORD_DEFAULT), $id]);
}

// Les annonces, photos, favoris et messages du compte partent avec lui (ON DELETE CASCADE).
function supprimer_utilisateur(int $id): void
{
    $requete = db()->prepare('DELETE FROM utilisateur WHERE id_utilisateur = ?');
    $requete->execute([$id]);
}
