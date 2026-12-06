<?php include "inc/infos.php"; ?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : accueil</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>TechSolutions</h1>
    <p class="slogan">Votre informatique entre de bonnes mains</p>

    <h2>Qui sommes-nous ?</h2>
    <p>Depuis <?php echo $creation; ?>, <?php echo $entreprise; ?> accompagne les entreprises de <?php echo $ville; ?> et de sa région : dépannage, maintenance du parc informatique, réseaux et conseil.</p>

    <h2>Pourquoi nous choisir ?</h2>
    <ul>
      <li>Une équipe de techniciens qualifiés</li>
      <li>Des interventions rapides sur site ou à distance</li>
      <li>Des formules adaptées à chaque entreprise</li>
    </ul>

    <p><a href="contact.php">Contactez-nous</a></p>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
