<h1>Mes annonces</h1>

<?php if (!$annonces): ?>
    <p class="vide">
        Vous n'avez publié aucune annonce pour l'instant.
        <a href="publier.php">Publier ma première annonce</a>
    </p>
<?php else: ?>
    <ul class="liste">
        <?php foreach ($annonces as $annonce): ?>
            <li class="ligne">
                <img src="<?= e(photo($annonce['photo'])) ?>" alt="" width="120" height="80">

                <div class="ligne-infos">
                    <a class="ligne-titre" href="annonce.php?id=<?= e($annonce['id_annonce']) ?>"><?= e($annonce['titre']) ?></a>
                    <p class="ligne-details">
                        <?= e($annonce['categorie']) ?> · <?= e(prix($annonce['prix'])) ?> · publiée le <?= e(date_fr($annonce['date_publication'])) ?>
                    </p>
                    <span class="statut statut-<?= e($annonce['statut']) ?>"><?= e(STATUTS[$annonce['statut']]) ?></span>
                </div>

                <div class="ligne-actions">
                    <a class="bouton bouton-secondaire" href="modifier_annonce.php?id=<?= e($annonce['id_annonce']) ?>">Modifier</a>

                    <form class="form-statut" method="post" action="changer_statut.php">
                        <input type="hidden" name="id_annonce" value="<?= e($annonce['id_annonce']) ?>">
                        <label for="statut-<?= e($annonce['id_annonce']) ?>">Statut</label>
                        <select id="statut-<?= e($annonce['id_annonce']) ?>" name="statut">
                            <?php foreach (STATUTS as $valeur => $libelle): ?>
                                <option value="<?= e($valeur) ?>" <?= $annonce['statut'] === $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                            <?php endforeach ?>
                        </select>
                        <button type="submit" class="bouton bouton-secondaire">Valider</button>
                    </form>
                </div>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
