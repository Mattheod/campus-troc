<div class="entete-page">
    <h1>Administration</h1>
    <a class="bouton bouton-secondaire" href="admin_categories.php">Gérer les catégories</a>
</div>

<div class="admin-grille">
    <section class="panneau">
        <h2>Annonces par catégorie</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Catégorie</th>
                        <th scope="col" class="nombre">Annonces</th>
                        <th scope="col" class="nombre">Dont en ligne</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $categorie): ?>
                        <tr>
                            <td><?= e($categorie['nom']) ?></td>
                            <td class="nombre"><?= e($categorie['nb_annonces']) ?></td>
                            <td class="nombre"><?= e($categorie['nb_en_ligne']) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panneau">
        <h2>Prix moyen des annonces en ligne</h2>
        <p class="aide">Les dons ne sont pas comptés.</p>

        <?php if (!$prixMoyens): ?>
            <p class="vide">Aucune annonce payante en ligne.</p>
        <?php else: ?>
            <div class="tableau">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Catégorie</th>
                            <th scope="col" class="nombre">Prix moyen</th>
                            <th scope="col" class="nombre">Annonces</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prixMoyens as $ligne): ?>
                            <tr>
                                <td><?= e($ligne['nom']) ?></td>
                                <td class="nombre"><?= e(prix($ligne['prix_moyen'])) ?></td>
                                <td class="nombre"><?= e($ligne['nb_annonces']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </section>
</div>

<section class="panneau">
    <h2>Annonces en ligne sans photo</h2>

    <?php if (!$sansPhoto): ?>
        <p class="vide">Toutes les annonces en ligne ont au moins une photo.</p>
    <?php else: ?>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Annonce</th>
                        <th scope="col">Auteur</th>
                        <th scope="col">Ville</th>
                        <th scope="col">Publiée le</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sansPhoto as $annonce): ?>
                        <tr>
                            <td><a href="annonce.php?id=<?= e($annonce['id_annonce']) ?>"><?= e($annonce['titre']) ?></a></td>
                            <td><?= e($annonce['prenom'] . ' ' . $annonce['nom']) ?></td>
                            <td><?= e($annonce['ville']) ?></td>
                            <td><?= e(date_fr($annonce['date_publication'])) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</section>
