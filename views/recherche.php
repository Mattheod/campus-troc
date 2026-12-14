<h1>Recherche</h1>

<form class="formulaire-recherche" action="recherche.php" method="get">
    <div class="champ">
        <label for="mot">Mot recherché</label>
        <input type="search" id="mot" name="mot" value="<?= e($criteres['mot']) ?>" required>
        <?php if (isset($erreurs['mot'])): ?>
            <p class="erreur-champ"><?= e($erreurs['mot']) ?></p>
        <?php endif ?>
    </div>

    <div class="champ">
        <label for="prix_max">Prix maximum (€) <span class="facultatif">facultatif</span></label>
        <input type="number" id="prix_max" name="prix_max" value="<?= e($criteres['prix_max']) ?>" min="0" step="0.01">
        <?php if (isset($erreurs['prix_max'])): ?>
            <p class="erreur-champ"><?= e($erreurs['prix_max']) ?></p>
        <?php endif ?>
    </div>

    <div class="champ">
        <label for="categorie">Catégorie <span class="facultatif">facultatif</span></label>
        <select id="categorie" name="categorie">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= e($categorie['id_categorie']) ?>" <?= $criteres['categorie'] == $categorie['id_categorie'] ? 'selected' : '' ?>>
                    <?= e($categorie['nom']) ?>
                </option>
            <?php endforeach ?>
        </select>
        <?php if (isset($erreurs['categorie'])): ?>
            <p class="erreur-champ"><?= e($erreurs['categorie']) ?></p>
        <?php endif ?>
    </div>

    <button type="submit" class="bouton">Rechercher</button>
</form>

<?php if ($annonces === []): ?>
    <p class="vide">Aucune annonce en ligne ne correspond à « <?= e($criteres['mot']) ?> ». Essayez un autre mot ou retirez un filtre.</p>
<?php elseif ($annonces): ?>
    <h2 class="sous-titre">
        <?= e(count($annonces)) ?> résultat<?= count($annonces) > 1 ? 's' : '' ?> pour « <?= e($criteres['mot']) ?> »
    </h2>
    <div class="grille">
        <?php foreach ($annonces as $annonce): ?>
            <?php include __DIR__ . '/partials/carte_annonce.php' ?>
        <?php endforeach ?>
    </div>
<?php endif ?>
