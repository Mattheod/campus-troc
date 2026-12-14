<p class="fil-ariane"><a href="admin.php">Administration</a></p>
<h1>Catégories</h1>

<section class="panneau">
    <h2>Ajouter une catégorie</h2>

    <form class="formulaire formulaire-ligne" method="post" action="admin_categories.php">
        <input type="hidden" name="action" value="ajouter">

        <div class="champ">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= e($nouvelle['nom']) ?>" maxlength="50" required>
            <?php if (isset($erreurs['nom'])): ?>
                <p class="erreur-champ"><?= e($erreurs['nom']) ?></p>
            <?php endif ?>
        </div>

        <div class="champ">
            <label for="type">Annonces de type</label>
            <select id="type" name="type">
                <?php foreach (TYPES_CATEGORIE as $valeur => $libelle): ?>
                    <option value="<?= e($valeur) ?>" <?= $nouvelle['type'] === $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                <?php endforeach ?>
            </select>
            <?php if (isset($erreurs['type'])): ?>
                <p class="erreur-champ"><?= e($erreurs['type']) ?></p>
            <?php endif ?>
        </div>

        <button type="submit" class="bouton">Ajouter</button>
    </form>
</section>

<section class="panneau">
    <h2>Catégories existantes</h2>
    <p class="aide">Une catégorie qui contient encore des annonces ne peut pas être supprimée.</p>

    <div class="tableau">
        <table class="table-categories">
            <thead>
                <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">Type</th>
                    <th scope="col" class="nombre">Annonces</th>
                    <th scope="col"><span class="masque">Suppression</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $categorie): ?>
                    <?php $enErreur = $renommage && $renommage['id'] === (int) $categorie['id_categorie'] ?>
                    <tr>
                        <td>
                            <form class="form-renommer" method="post" action="admin_categories.php">
                                <input type="hidden" name="action" value="renommer">
                                <input type="hidden" name="id_categorie" value="<?= e($categorie['id_categorie']) ?>">
                                <label class="masque" for="nom-<?= e($categorie['id_categorie']) ?>">Nouveau nom de « <?= e($categorie['nom']) ?> »</label>
                                <input type="text" id="nom-<?= e($categorie['id_categorie']) ?>" name="nom"
                                       value="<?= e($enErreur ? $renommage['nom'] : $categorie['nom']) ?>" maxlength="50" required<?= $enErreur ? ' autofocus' : '' ?>>
                                <button type="submit" class="bouton bouton-secondaire">Renommer</button>
                            </form>
                            <?php if ($enErreur): ?>
                                <p class="erreur-champ"><?= e($renommage['erreur']) ?></p>
                            <?php endif ?>
                        </td>
                        <td><?= e(TYPES_CATEGORIE[$categorie['type']]) ?></td>
                        <td class="nombre"><?= e($categorie['nb_annonces']) ?></td>
                        <td>
                            <form method="post" action="admin_categories.php">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id_categorie" value="<?= e($categorie['id_categorie']) ?>">
                                <button type="submit" class="bouton bouton-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</section>
