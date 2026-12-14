<?php
require __DIR__ . '/includes/init.php';

if (est_connecte()) {
    deconnecter();
    flash('succes', 'Déconnexion réussie. À bientôt sur Campus Troc !');
}

rediriger('index.php');
