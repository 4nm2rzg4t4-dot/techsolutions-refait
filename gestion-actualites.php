<?php
session_start();
require "inc/verif-admin.php";

include "inc/infos.php";
require "inc/bdd.php";

$requete = $pdo->query("SELECT id, titre, date_publication FROM actualites ORDER BY id DESC");
$actualites = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : gestion des actualités</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Gestion des actualités</h1>
    <p class="slogan">Publier, modifier ou retirer une actualité</p>

    <h2>Publier une actualité</h2>
    <form class="formulaire" action="creer-actualite.php" method="post">
      <p>
        <label for="titre">Titre</label><br>
        <input type="text" id="titre" name="titre" required>
      </p>
      <p>
        <label for="contenu">Texte</label><br>
        <textarea id="contenu" name="contenu" rows="6" cols="40" required></textarea>
      </p>
      <p>
        <button type="submit">Publier</button>
      </p>
    </form>

    <h2>Actualités en ligne : <?php echo count($actualites); ?></h2>
    <table>
      <tr>
        <th>Date</th>
        <th>Titre</th>
        <th>Modifier</th>
        <th>Supprimer</th>
      </tr>
      <?php foreach ($actualites as $a) { ?>
      <tr>
        <td><?php echo $a["date_publication"]; ?></td>
        <td><?php echo $a["titre"]; ?></td>
        <td>
          <form action="modifier-actualite.php" method="post">
            <input type="hidden" name="id" value="<?php echo $a["id"]; ?>">
            <button type="submit">Modifier</button>
          </form>
        </td>
        <td>
          <form action="supprimer-actualite.php" method="post">
            <input type="hidden" name="id" value="<?php echo $a["id"]; ?>">
            <button type="submit" class="bouton-supprimer">Supprimer</button>
          </form>
        </td>
      </tr>
      <?php } ?>
    </table>

    <p><a href="espace.php">Retour à mon espace</a></p>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
