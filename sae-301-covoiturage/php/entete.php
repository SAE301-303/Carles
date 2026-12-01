<?php
$utilisateur = utilisateur_connecte();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= e($titre ?? 'cArles') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<nav>
    <a href="index.php">Accueil</a> |
    <?php if ($utilisateur): ?>
        <a href="publier.php">Proposer un trajet</a> |
        <a href="mes-annonces.php">Mes annonces</a> |
        <a href="profil.php">Mon profil</a> |
        <a href="php/deconnexion.php">Déconnexion (<?= e($utilisateur['prenom']) ?>)</a>
    <?php else: ?>
        <a href="connexion.php">Connexion</a>
    <?php endif; ?>
</nav>
<hr>
