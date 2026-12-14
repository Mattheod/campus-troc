<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campus Troc – Erreur</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="entete">
    <div class="entete-contenu">
        <a class="logo" href="index.php"><span class="logo-icone" aria-hidden="true">CT</span>Campus Troc</a>

        <nav class="menu" aria-label="Menu principal">
            <a href="categorie.php">Catégories</a>
            <a href="recherche.php">Recherche</a>
        </nav>
    </div>
</header>

<main class="page">
    <section class="erreur-page">
        <p class="erreur-code">500</p>
        <h1>Une erreur est survenue</h1>
        <p>Le site rencontre un problème technique. Réessayez dans quelques instants.</p>
        <p><a class="bouton" href="index.php">Retour à l'accueil</a></p>
    </section>
<?php require __DIR__ . '/layout/footer.php' ?>
