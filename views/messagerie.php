<h1>Messagerie</h1>

<?php if (!$conversations): ?>
    <p class="vide">Aucune conversation pour l'instant. Pour contacter un vendeur, écrivez-lui depuis la page de son annonce.</p>
<?php else: ?>
    <ul class="liste">
        <?php foreach ($conversations as $conversation): ?>
            <li>
                <a class="ligne ligne-lien<?= $conversation['non_lus'] > 0 ? ' non-lu' : '' ?>"
                   href="conversation.php?annonce=<?= e($conversation['id_annonce']) ?>&amp;avec=<?= e($conversation['id_interlocuteur']) ?>">
                    <span class="ligne-infos">
                        <span class="ligne-titre"><?= e($conversation['titre']) ?></span>
                        <span class="ligne-details">avec <?= e($conversation['prenom']) ?> · dernier message le <?= e(date_fr($conversation['dernier_message'], 'd/m/Y à H:i')) ?></span>
                    </span>
                    <?php if ($conversation['non_lus'] > 0): ?>
                        <span class="compteur"><?= e($conversation['non_lus']) ?><span class="masque"> non <?= $conversation['non_lus'] > 1 ? 'lus' : 'lu' ?></span></span>
                    <?php endif ?>
                </a>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
