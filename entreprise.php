<?php
include "inc/infos.php";
require "inc/bdd.php";

$requete = $pdo->query("SELECT prenom, nom, service FROM utilisateurs ORDER BY nom");
$equipe = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : l'entreprise</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>L'entreprise</h1>
    <p class="slogan">Une équipe à votre service depuis <?php echo $creation; ?></p>
    <p>Soit <?php echo date("Y") - $creation; ?> ans d'expérience au service des entreprises de la région.</p>

    <h2>Notre équipe</h2>
    <ul>
      <?php foreach ($equipe as $e) { ?>
      <li><?php echo $e["prenom"] . " " . $e["nom"] . ", " . $e["service"]; ?></li>
      <?php } ?>
    </ul>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
