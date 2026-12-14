<p class="fil-ariane">
    <a href="categorie.php?id=<?= e($annonce['id_categorie']) ?>"><?= e($annonce['categorie']) ?></a>
</p>

<div class="annonce">
    <div class="galerie">
        <?php if ($photos): ?>
            <?php foreach ($photos as $numero => $chemin): ?>
                <img src="<?= e(photo($chemin)) ?>" alt="<?= e($annonce['titre']) ?>, photo <?= e($numero + 1) ?>" width="800" height="600"<?= $numero === 0 ? ' fetchpriority="high"' : '' ?>>
            <?php endforeach ?>
        <?php else: ?>
            <img src="<?= e(photo(null)) ?>" alt="Pas de photo pour cette annonce" width="800" height="600">
        <?php endif ?>
    </div>

    <div class="annonce-infos">
        <?php if ($annonce['statut'] !== 'en_ligne'): ?>
            <p><span class="statut statut-<?= e($annonce['statut']) ?>"><?= e(STATUTS[$annonce['statut']]) ?></span></p>
        <?php endif ?>

        <h1><?= e($annonce['titre']) ?></h1>
        <p class="prix prix-grand<?= $annonce['prix'] == 0 ? ' don' : '' ?>"><?= e(prix($annonce['prix'])) ?></p>

        <dl class="details">
            <?php if ($annonce['etat']): ?>
                <dt>État</dt>
                <dd><?= e(ETATS[$annonce['etat']]) ?></dd>
            <?php endif ?>
            <dt>Ville</dt>
            <dd><?= e($annonce['ville']) ?></dd>
            <dt>Publiée le</dt>
            <dd><?= e(date_fr($annonce['date_publication'])) ?></dd>
            <dt>Proposée par</dt>
            <dd><?= e($annonce['vendeur_prenom']) ?></dd>
            <?php if (est_connecte() && $annonce['vendeur_telephone']): ?>
                <dt>Téléphone</dt>
                <dd><a href="tel:<?= e($annonce['vendeur_telephone']) ?>"><?= e($annonce['vendeur_telephone']) ?></a></dd>
            <?php endif ?>
        </dl>

        <div class="actions">
            <?php if (!est_connecte()): ?>
                <p class="aide">
                    <a href="connexion.php">Connectez-vous</a> pour voir le téléphone du vendeur,
                    lui écrire ou ajouter l'annonce à vos favoris.
                </p>
            <?php elseif (est_auteur($annonce)): ?>
                <a class="bouton" href="modifier_annonce.php?id=<?= e($annonce['id_annonce']) ?>">Modifier l'annonce</a>
                <a class="bouton bouton-secondaire" href="mes_annonces.php">Changer le statut</a>
            <?php elseif ($enFavori || $annonce['statut'] === 'en_ligne'): ?>
                <form method="post" action="favori.php">
                    <input type="hidden" name="id_annonce" value="<?= e($annonce['id_annonce']) ?>">
                    <?php if ($enFavori): ?>
                        <input type="hidden" name="action" value="retirer">
                        <button type="submit" class="bouton bouton-secondaire">Retirer de mes favoris</button>
                    <?php else: ?>
                        <input type="hidden" name="action" value="ajouter">
                        <button type="submit" class="bouton bouton-secondaire">Ajouter à mes favoris</button>
                    <?php endif ?>
                </form>
            <?php endif ?>

            <?php if (est_admin() && $annonce['statut'] !== 'retiree'): ?>
                <form method="post" action="retirer_annonce.php">
                    <input type="hidden" name="id_annonce" value="<?= e($annonce['id_annonce']) ?>">
                    <button type="submit" class="bouton bouton-danger">Retirer l'annonce (modération)</button>
                </form>
            <?php endif ?>
        </div>
    </div>
</div>

<div class="annonce-bas">
    <section class="panneau">
        <h2>Description</h2>
        <p><?= nl2br(e($annonce['description'])) ?></p>
    </section>

    <?php if ($peutEcrire): ?>
        <section class="panneau">
            <h2>Écrire à <?= e($annonce['vendeur_prenom']) ?></h2>
            <form method="post" action="annonce.php?id=<?= e($annonce['id_annonce']) ?>">
                <div class="champ">
                    <label for="message">Votre message</label>
                    <textarea id="message" name="message" rows="5" maxlength="2000" required<?= $erreur ? ' autofocus' : '' ?>><?= e($message) ?></textarea>
                    <?php if ($erreur): ?>
                        <p class="erreur-champ"><?= e($erreur) ?></p>
                    <?php endif ?>
                </div>
                <button type="submit" class="bouton">Envoyer le message</button>
            </form>
        </section>
    <?php endif ?>
</div>
