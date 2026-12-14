<p class="fil-ariane"><a href="messagerie.php">Messagerie</a></p>

<h1>Conversation avec <?= e($interlocuteur['prenom']) ?></h1>
<p class="aide">
    À propos de
    <?php if (peut_voir($annonce)): ?>
        <a href="annonce.php?id=<?= e($annonce['id_annonce']) ?>">« <?= e($annonce['titre']) ?> »</a>
    <?php else: ?>
        « <?= e($annonce['titre']) ?> »
        <span class="statut statut-<?= e($annonce['statut']) ?>"><?= e(STATUTS[$annonce['statut']]) ?></span>
    <?php endif ?>
</p>

<ol class="fil-messages">
    <?php foreach ($messages as $message): ?>
        <?php $deMoi = (int) $message['id_expediteur'] === id_utilisateur() ?>
        <li class="bulle <?= $deMoi ? 'bulle-moi' : 'bulle-autre' ?>">
            <p class="bulle-auteur">
                <?= $deMoi ? 'Vous' : e($interlocuteur['prenom']) ?>, le <?= e(date_fr($message['date_envoi'], 'd/m/Y à H:i')) ?>
                <?php if (!$deMoi && !$message['lu']): ?>
                    <span class="nouveau">Nouveau</span>
                <?php endif ?>
            </p>
            <p><?= nl2br(e($message['contenu'])) ?></p>
        </li>
    <?php endforeach ?>
</ol>

<section class="panneau">
    <h2>Répondre</h2>
    <form method="post" action="conversation.php?annonce=<?= e($annonce['id_annonce']) ?>&amp;avec=<?= e($interlocuteur['id_utilisateur']) ?>">
        <div class="champ">
            <label for="contenu">Votre message</label>
            <textarea id="contenu" name="contenu" rows="4" maxlength="2000" required><?= e($contenu) ?></textarea>
            <?php if ($erreur): ?>
                <p class="erreur-champ"><?= e($erreur) ?></p>
            <?php endif ?>
        </div>
        <button type="submit" class="bouton">Envoyer</button>
    </form>
</section>
