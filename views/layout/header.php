<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campus Troc – <?= e($titre) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="entete">
    <div class="entete-contenu">
        <a class="logo" href="index.php"><span class="logo-icone" aria-hidden="true">CT</span>Campus Troc</a>

        <nav class="menu" aria-label="Menu principal">
            <a href="categorie.php">Catégories</a>
            <a href="recherche.php">Recherche</a>
            <?php if (est_connecte()): ?>
                <a href="mes_annonces.php">Mes annonces</a>
                <a href="mes_favoris.php">Mes favoris</a>
                <a href="messagerie.php">
                    Messagerie
                    <?php if ($nbNonLus > 0): ?>
                        <span class="compteur"><?= e($nbNonLus) ?><span class="masque"> non <?= $nbNonLus > 1 ? 'lus' : 'lu' ?></span></span>
                    <?php endif ?>
                </a>
                <?php if (est_admin()): ?>
                    <a href="admin.php">Administration</a>
                <?php endif ?>
            <?php endif ?>
        </nav>

        <div class="compte">
            <?php if (est_connecte()): ?>
                <span>Bonjour, <?= e(utilisateur_connecte()['prenom']) ?></span>
                <a href="compte.php">Mon compte</a>
                <a href="deconnexion.php">Déconnexion</a>
            <?php else: ?>
                <a href="connexion.php">Connexion</a>
                <a href="inscription.php">Inscription</a>
            <?php endif ?>
            <a class="bouton" href="publier.php">Publier une annonce</a>
        </div>
    </div>
</header>

<main class="page">
    <?php foreach ($flashs as $flash): ?>
        <p class="alerte alerte-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
    <?php endforeach ?>
