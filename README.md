# Campus Troc

Site d'annonces entre étudiants. PHP 8 et MySQL 8, sans framework (testé avec PHP 8.0 et 8.3, MySQL 8.4).

## Installation

1. Placer le projet dans `C:\wamp64\www\` (liens relatifs : le nom du dossier est libre).
2. Exécuter dans l'ordre `sql/creation.sql`, `sql/donnees.sql` puis `sql/modifications.sql`.
3. Adapter `config.php` si besoin (par défaut : `localhost:3306`, base `campus_troc`, `root` sans mot de passe).
4. Ouvrir `http://localhost/<dossier>/`.

## Comptes de test

Mot de passe commun : `Campus2026!`

| Rôle | Email |
|---|---|
| Membre | `jalilou@campus.fr` |
| Administrateur | `momo@campus.fr` |

## Notes

- `modifications.sql` ajoute `categorie.type` (`objet`, `service`, `logement`) : un objet a un état, un service ou un logement n'en a pas.
- Pas de transaction : la seule action multi-tables (suppression d'un compte) est un `DELETE` unique propagé par `ON DELETE CASCADE`.
- Images de test dans `uploads/annonces/`. `10_1`, `20_2`, `27_1` et `30_1` manquent volontairement, pour l'image par défaut.

## Améliorations

Aucune.
