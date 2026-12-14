<h1><?= e($categorieChoisie['nom'] ?? 'Catégories') ?></h1>

<ul class="pastilles">
    <?php foreach ($categories as $categorie): ?>
        <li>
            <a href="categorie.php?id=<?= e($categorie['id_categorie']) ?>"
                <?= $categorie['id_categorie'] == ($categorieChoisie['id_categorie'] ?? null) ? 'aria-current="page"' : '' ?>>
                <?= e($categorie['nom']) ?>
            </a>
        </li>
    <?php endforeach ?>
</ul>

<?php if (!$categorieChoisie): ?>
    <p class="vide">Choisissez une catégorie pour voir ses annonces, de la moins chère à la plus chère.</p>
<?php elseif (!$annonces): ?>
    <p class="vide">Aucune annonce en ligne dans cette catégorie pour le moment.</p>
<?php else: ?>
    <h2 class="sous-titre">
        <?= e(count($annonces)) ?> annonce<?= count($annonces) > 1 ? 's' : '' ?>, de la moins chère à la plus chère
    </h2>
    <div class="grille">
        <?php foreach ($annonces as $annonce): ?>
            <?php include __DIR__ . '/partials/carte_annonce.php' ?>
        <?php endforeach ?>
    </div>
<?php endif ?>
