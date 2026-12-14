<?php

function nb_messages_non_lus(int $idUtilisateur): int
{
    $requete = db()->prepare('SELECT COUNT(*) FROM message WHERE id_destinataire = ? AND lu = FALSE');
    $requete->execute([$idUtilisateur]);
    return (int) $requete->fetchColumn();
}

function conversations_utilisateur(int $idUtilisateur): array
{
    $requete = db()->prepare(
        'SELECT a.id_annonce, a.titre, a.statut,
                i.id_utilisateur AS id_interlocuteur, i.prenom, i.nom,
                MAX(m.date_envoi) AS dernier_message,
                SUM(m.id_destinataire = ? AND m.lu = FALSE) AS non_lus
         FROM message m
         JOIN annonce a ON a.id_annonce = m.id_annonce
         JOIN utilisateur i ON i.id_utilisateur = IF(m.id_expediteur = ?, m.id_destinataire, m.id_expediteur)
         WHERE ? IN (m.id_expediteur, m.id_destinataire)
         GROUP BY a.id_annonce, a.titre, a.statut, i.id_utilisateur, i.prenom, i.nom
         ORDER BY dernier_message DESC'
    );
    $requete->execute([$idUtilisateur, $idUtilisateur, $idUtilisateur]);
    return $requete->fetchAll();
}

function messages_conversation(int $idAnnonce, int $idUtilisateur, int $idInterlocuteur): array
{
    $requete = db()->prepare(
        'SELECT m.id_message, m.contenu, m.date_envoi, m.lu, m.id_expediteur
         FROM message m
         WHERE m.id_annonce = ?
           AND ((m.id_expediteur = ? AND m.id_destinataire = ?)
             OR (m.id_expediteur = ? AND m.id_destinataire = ?))
         ORDER BY m.date_envoi, m.id_message'
    );
    $requete->execute([$idAnnonce, $idUtilisateur, $idInterlocuteur, $idInterlocuteur, $idUtilisateur]);
    return $requete->fetchAll();
}

function marquer_messages_lus(int $idAnnonce, int $idUtilisateur, int $idInterlocuteur): void
{
    $requete = db()->prepare(
        'UPDATE message SET lu = TRUE
         WHERE id_annonce = ? AND id_destinataire = ? AND id_expediteur = ? AND lu = FALSE'
    );
    $requete->execute([$idAnnonce, $idUtilisateur, $idInterlocuteur]);
}

function valider_message(array $annonce, int $idExpediteur, int $idDestinataire, string $contenu): ?string
{
    $idAuteur = (int) $annonce['id_utilisateur'];

    if ($idExpediteur === $idDestinataire) {
        return 'Vous ne pouvez pas vous écrire à vous-même.';
    }
    if ($idExpediteur !== $idAuteur && $idDestinataire !== $idAuteur) {
        return "Une conversation se fait toujours avec l'auteur de l'annonce.";
    }
    if ($contenu === '') {
        return 'Le message ne peut pas être vide.';
    }
    if (mb_strlen($contenu) > 2000) {
        return 'Le message ne doit pas dépasser 2000 caractères.';
    }
    return null;
}

function envoyer_message(int $idAnnonce, int $idExpediteur, int $idDestinataire, string $contenu): void
{
    $requete = db()->prepare(
        'INSERT INTO message (contenu, id_expediteur, id_destinataire, id_annonce) VALUES (?, ?, ?, ?)'
    );
    $requete->execute([$contenu, $idExpediteur, $idDestinataire, $idAnnonce]);
}
