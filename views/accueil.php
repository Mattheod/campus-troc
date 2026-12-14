<section class="bandeau">
    <h1>Vendez, donnez, échangez entre étudiants</h1>

    <form class="recherche-rapide" action="recherche.php" method="get">
        <div class="champ">
            <label for="mot">Mot recherché</label>
            <input type="search" id="mot" name="mot" placeholder="Ex. : bureau, calculatrice…" required>
        </div>
        <div class="champ">
            <label for="prix_max">Prix maximum (€)</label>
            <input type="number" id="prix_max" name="prix_max" min="0" step="0.01" placeholder="50">
        </div>
        <div class="champ">
            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= e($categorie['id_categorie']) ?>"><?= e($categorie['nom']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <button type="submit" class="bouton bouton-accent">Rechercher</button>
    </form>
</section>

<section class="section">
    <h2>Catégories</h2>
    <ul class="pastilles">
        <?php foreach ($categories as $categorie): ?>
            <li><a href="categorie.php?id=<?= e($categorie['id_categorie']) ?>"><?= e($categorie['nom']) ?></a></li>
        <?php endforeach ?>
    </ul>
</section>

<section class="section">
    <h2>Dernières annonces</h2>

    <?php if ($annonces): ?>
        <div class="grille">
            <?php foreach ($annonces as $annonce): ?>
                <?php include __DIR__ . '/partials/carte_annonce.php' ?>
            <?php endforeach ?>
        </div>
    <?php else: ?>
        <p class="vide">Aucune annonce en ligne pour le moment.</p>
    <?php endif ?>
</section>
