USE campus_troc;

ALTER TABLE categorie
    ADD COLUMN type ENUM('objet', 'service', 'logement') NOT NULL DEFAULT 'objet';

UPDATE categorie SET type = 'logement' WHERE nom = 'Logement';
UPDATE categorie SET type = 'service' WHERE nom = 'Cours particuliers';
