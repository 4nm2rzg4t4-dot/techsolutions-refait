<?php
include "inc/infos.php";
require "inc/bdd.php";

// Les actualités, de la plus récente à la plus ancienne
$requete = $pdo->query("SELECT titre, contenu, date_publication FROM actualites ORDER BY id DESC");
$actualites = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : actualités</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Actualités</h1>
    <p class="slogan">Nos projets et les nouvelles du secteur</p>

    <?php foreach ($actualites as $a) { ?>
    <h2><?php echo $a["titre"]; ?></h2>
    <p class="date">Publié le <?php echo $a["date_publication"]; ?></p>
    <p><?php echo $a["contenu"]; ?></p>
    <?php } ?>

    <?php if (count($actualites) == 0) { ?>
      <p>Aucune actualité pour le moment.</p>
    <?php } ?>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
