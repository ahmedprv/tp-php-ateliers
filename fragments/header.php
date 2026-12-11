<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ateliers</title>
</head>

<body>
    <nav>
        <?php //? BASE_URL rend le lien valable depuis n'importe quel dossier (même ateliers/) ?>
        <a href="<?php echo BASE_URL; ?>/index.php">Programme</a>
        <?php //? Sans paramètre jour, l'accueil affiche tous les ateliers ?>
        <a href="<?php echo BASE_URL; ?>/index.php">Tous les jours</a>
        <?php //? Boucle for : on génère les liens Jour 1 et Jour 2 au lieu de les écrire à la main ?>
        <?php for($numeroJour = 1; $numeroJour <= 2; $numeroJour++){ ?>
        <a href="<?php echo BASE_URL; ?>/index.php?jour=<?php echo $numeroJour; ?>"><?php echo "Jour " . $numeroJour; ?></a>
        <?php } ?>
    </nav>
    <h1>Programme des ateliers</h1>
