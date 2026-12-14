<h1>Mon compte</h1>
<p class="aide">Inscription le <?= e(date_fr($utilisateur['date_inscription'])) ?></p>

<div class="colonnes-compte">
    <section class="panneau">
        <h2>Mes informations</h2>

        <form class="formulaire" method="post" action="compte.php">
            <input type="hidden" name="action" value="infos">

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

            <button type="submit" class="bouton">Enregistrer</button>
        </form>
    </section>

    <section class="panneau">
        <h2>Changer de mot de passe</h2>

        <form class="formulaire" method="post" action="compte.php">
            <input type="hidden" name="action" value="mot_de_passe">

            <div class="champ">
                <label for="mot_de_passe_actuel">Mot de passe actuel</label>
                <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" autocomplete="current-password" required>
                <?php if (isset($erreurs['mot_de_passe_actuel'])): ?>
                    <p class="erreur-champ"><?= e($erreurs['mot_de_passe_actuel']) ?></p>
                <?php endif ?>
            </div>

            <div class="champ">
                <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" minlength="8" autocomplete="new-password" required>
                <p class="aide">8 caractères au minimum.</p>
                <?php if (isset($erreurs['nouveau_mot_de_passe'])): ?>
                    <p class="erreur-champ"><?= e($erreurs['nouveau_mot_de_passe']) ?></p>
                <?php endif ?>
            </div>

            <div class="champ">
                <label for="confirmation">Confirmation du nouveau mot de passe</label>
                <input type="password" id="confirmation" name="confirmation" minlength="8" autocomplete="new-password" required>
            </div>

            <button type="submit" class="bouton">Changer le mot de passe</button>
        </form>
    </section>
</div>

<section class="panneau panneau-danger">
    <h2>Supprimer mon compte</h2>
    <p>Vos annonces, vos favoris et vos messages seront supprimés définitivement.</p>

    <form class="formulaire" method="post" action="compte.php">
        <input type="hidden" name="action" value="supprimer">

        <div class="champ">
            <label for="mot_de_passe_suppression">Saisissez votre mot de passe pour confirmer</label>
            <input type="password" id="mot_de_passe_suppression" name="mot_de_passe" autocomplete="current-password" required<?= isset($erreurs['suppression']) ? ' autofocus' : '' ?>>
            <?php if (isset($erreurs['suppression'])): ?>
                <p class="erreur-champ"><?= e($erreurs['suppression']) ?></p>
            <?php endif ?>
        </div>

        <button type="submit" class="bouton bouton-danger">Supprimer mon compte</button>
    </form>
</section>
