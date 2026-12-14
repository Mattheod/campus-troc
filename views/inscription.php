<div class="boite-formulaire">
    <h1>Créer un compte</h1>

    <form class="formulaire" method="post" action="inscription.php">
        <div class="deux-colonnes">
            <div class="champ">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= e($infos['prenom']) ?>" maxlength="50" autocomplete="given-name" required>
                <?php if (isset($erreurs['prenom'])): ?>
                    <p class="erreur-champ"><?= e($erreurs['prenom']) ?></p>
                <?php endif ?>
            </div>

            <div class="champ">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= e($infos['nom']) ?>" maxlength="50" autocomplete="family-name" required>
                <?php if (isset($erreurs['nom'])): ?>
                    <p class="erreur-champ"><?= e($erreurs['nom']) ?></p>
                <?php endif ?>
            </div>
        </div>

        <div class="champ">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" value="<?= e($infos['email']) ?>" maxlength="255" autocomplete="email" required>
            <?php if (isset($erreurs['email'])): ?>
                <p class="erreur-champ"><?= e($erreurs['email']) ?></p>
            <?php endif ?>
        </div>

        <div class="champ">
            <label for="telephone">Téléphone <span class="facultatif">facultatif</span></label>
            <input type="tel" id="telephone" name="telephone" value="<?= e($infos['telephone']) ?>" autocomplete="tel">
            <?php if (isset($erreurs['telephone'])): ?>
                <p class="erreur-champ"><?= e($erreurs['telephone']) ?></p>
            <?php endif ?>
        </div>

        <div class="champ">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" autocomplete="new-password" required>
            <p class="aide">8 caractères au minimum.</p>
            <?php if (isset($erreurs['mot_de_passe'])): ?>
                <p class="erreur-champ"><?= e($erreurs['mot_de_passe']) ?></p>
            <?php endif ?>
        </div>

        <div class="champ">
            <label for="confirmation">Confirmation du mot de passe</label>
            <input type="password" id="confirmation" name="confirmation" minlength="8" autocomplete="new-password" required>
        </div>

        <button type="submit" class="bouton">Créer mon compte</button>
    </form>

    <p>Vous avez déjà un compte ? <a href="connexion.php">Connectez-vous</a></p>
</div>
