<h1>Mes favoris</h1>

<?php if (!$favoris): ?>
    <p class="vide">Aucune annonce en favori. Ajoutez-en depuis la page d'une annonce qui vous intéresse.</p>
<?php else: ?>
    <ul class="liste">
        <?php foreach ($favoris as $annonce): ?>
            <li class="ligne">
                <img src="<?= e(photo($annonce['photo'])) ?>" alt="" width="120" height="80">

                <div class="ligne-infos">
                    <?php if (peut_voir($annonce)): ?>
                        <a class="ligne-titre" href="annonce.php?id=<?= e($annonce['id_annonce']) ?>"><?= e($annonce['titre']) ?></a>
                    <?php else: ?>
                        <span class="ligne-titre"><?= e($annonce['titre']) ?></span>
                    <?php endif ?>
                    <p class="ligne-details">
                        <?= e($annonce['categorie']) ?> · <?= e(prix($annonce['prix'])) ?> · <?= e($annonce['ville']) ?>
                        · ajoutée le <?= e(date_fr($annonce['date_ajout'])) ?>
                    </p>
                    <span class="statut statut-<?= e($annonce['statut']) ?>"><?= e(STATUTS[$annonce['statut']]) ?></span>
                </div>

                <div class="ligne-actions">
                    <form method="post" action="favori.php">
                        <input type="hidden" name="id_annonce" value="<?= e($annonce['id_annonce']) ?>">
                        <input type="hidden" name="action" value="retirer">
                        <input type="hidden" name="retour" value="favoris">
                        <button type="submit" class="bouton bouton-secondaire">Retirer des favoris</button>
                    </form>
                </div>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
