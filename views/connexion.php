<div class="boite-formulaire">
    <h1>Connexion</h1>

    <?php if ($erreur): ?>
        <p class="alerte alerte-erreur"><?= e($erreur) ?></p>
    <?php endif ?>

    <form class="formulaire" method="post" action="connexion.php">
        <div class="champ">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
        </div>

        <div class="champ">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password" required>
        </div>

        <button type="submit" class="bouton">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="inscription.php">Inscrivez-vous</a></p>
</div>
