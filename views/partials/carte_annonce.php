<a class="carte" href="annonce.php?id=<?= e($annonce['id_annonce']) ?>">
    <img src="<?= e(photo($annonce['photo'])) ?>" alt="" width="600" height="400" loading="lazy">
    <div class="carte-corps">
        <p class="carte-categorie"><?= e($annonce['categorie']) ?></p>
        <h3 class="carte-titre"><?= e($annonce['titre']) ?></h3>
        <p class="prix<?= $annonce['prix'] == 0 ? ' don' : '' ?>"><?= e(prix($annonce['prix'])) ?></p>
        <p class="carte-infos"><?= e($annonce['ville']) ?> · le <?= e(date_fr($annonce['date_publication'], 'd/m')) ?></p>
    </div>
</a>
