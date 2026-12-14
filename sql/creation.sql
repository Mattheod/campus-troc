DROP DATABASE IF EXISTS campus_troc;
CREATE DATABASE campus_troc CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE campus_troc;

CREATE TABLE utilisateur (
    id_utilisateur INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    role ENUM('membre', 'admin') NOT NULL DEFAULT 'membre',
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_utilisateur_email UNIQUE (email)
) ENGINE=InnoDB;

CREATE TABLE categorie (
    id_categorie INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    CONSTRAINT uq_categorie_nom UNIQUE (nom)
) ENGINE=InnoDB;

CREATE TABLE annonce (
    id_annonce INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    prix DECIMAL(8,2) NOT NULL DEFAULT 0,
    etat ENUM('comme_neuf', 'tres_bon', 'bon', 'correct'),
    ville VARCHAR(50) NOT NULL,
    statut ENUM('en_ligne', 'reservee', 'vendue', 'retiree') NOT NULL DEFAULT 'en_ligne',
    date_publication DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_utilisateur INT UNSIGNED NOT NULL,
    id_categorie INT UNSIGNED NOT NULL,
    CONSTRAINT chk_annonce_prix CHECK (prix >= 0),
    CONSTRAINT fk_annonce_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_annonce_categorie FOREIGN KEY (id_categorie)
        REFERENCES categorie(id_categorie) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE photo (
    id_photo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    chemin VARCHAR(255) NOT NULL,
    ordre TINYINT UNSIGNED NOT NULL,
    id_annonce INT UNSIGNED NOT NULL,
    CONSTRAINT chk_photo_ordre CHECK (ordre BETWEEN 1 AND 5),
    CONSTRAINT uq_photo_annonce_ordre UNIQUE (id_annonce, ordre),
    CONSTRAINT fk_photo_annonce FOREIGN KEY (id_annonce)
        REFERENCES annonce(id_annonce) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE favori (
    id_utilisateur INT UNSIGNED,
    id_annonce INT UNSIGNED,
    date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_favori PRIMARY KEY (id_utilisateur, id_annonce),
    CONSTRAINT fk_favori_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_favori_annonce FOREIGN KEY (id_annonce)
        REFERENCES annonce(id_annonce) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE message (
    id_message INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contenu TEXT NOT NULL,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    lu BOOLEAN NOT NULL DEFAULT FALSE,
    id_expediteur INT UNSIGNED NOT NULL,
    id_destinataire INT UNSIGNED NOT NULL,
    id_annonce INT UNSIGNED NOT NULL,
    CONSTRAINT fk_message_expediteur FOREIGN KEY (id_expediteur)
        REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_message_destinataire FOREIGN KEY (id_destinataire)
        REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_message_annonce FOREIGN KEY (id_annonce)
        REFERENCES annonce(id_annonce) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
