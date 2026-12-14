<div class="boite-formulaire boite-large">
    <h1><?= e($titre) ?></h1>

    <form class="formulaire" method="post" action="<?= e($action) ?>">
        <div class="champ">
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= e($annonce['titre']) ?>" maxlength="100" required>
            <?php if (isset($erreurs['titre'])): ?>
                <p class="erreur-champ"><?= e($erreurs['titre']) ?></p>
            <?php endif ?>
        </div>

        <div class="champ">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="6" maxlength="5000" required><?= e($annonce['description']) ?></textarea>
            <?php if (isset($erreurs['description'])): ?>
                <p class="erreur-champ"><?= e($erreurs['description']) ?></p>
            <?php endif ?>
        </div>

        <div class="deux-colonnes">
            <div class="champ">
                <label for="id_categorie">Catégorie</label>
                <select id="id_categorie" name="id_categorie" required>
                    <option value="">Choisir une catégorie</option>
                    <?php foreach ($categories as $categorie): ?>
                        <option value="<?= e($categorie['id_categorie']) ?>" <?= $annonce['id_categorie'] == $categorie['id_categorie'] ? 'selected' : '' ?>>
                            <?= e($categorie['nom']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <?php if (isset($erreurs['id_categorie'])): ?>
                    <p class="erreur-champ"><?= e($erreurs['id_categorie']) ?></p>
                <?php endif ?>
            </div>

            <div class="champ">
                <label for="etat">État</label>
                <select id="etat" name="etat">
                    <option value="">Aucun</option>
                    <?php foreach (ETATS as $valeur => $libelle): ?>
                        <option value="<?= e($valeur) ?>" <?= $annonce['etat'] === $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                    <?php endforeach ?>
                </select>
                <p class="aide">Obligatoire pour un objet. Laissez « Aucun » pour un cours ou un logement.</p>
                <?php if (isset($erreurs['etat'])): ?>
                    <p class="erreur-champ"><?= e($erreurs['etat']) ?></p>
                <?php endif ?>
            </div>
        </div>

        <div class="deux-colonnes">
            <div class="champ">
                <label for="prix">Prix (€)</label>
                <input type="text" id="prix" name="prix" value="<?= e($annonce['prix']) ?>" inputmode="decimal" required>
                <p class="aide">Mettez 0 pour un don.</p>
                <?php if (isset($erreurs['prix'])): ?>
                    <p class="erreur-champ"><?= e($erreurs['prix']) ?></p>
                <?php endif ?>
            </div>

            <div class="champ">
                <label for="ville">Ville</label>
                <input type="text" id="ville" name="ville" value="<?= e($annonce['ville']) ?>" maxlength="50" required>
                <?php if (isset($erreurs['ville'])): ?>
                    <p class="erreur-champ"><?= e($erreurs['ville']) ?></p>
                <?php endif ?>
            </div>
        </div>

        <button type="submit" class="bouton"><?= e($bouton) ?></button>
    </form>
</div>
