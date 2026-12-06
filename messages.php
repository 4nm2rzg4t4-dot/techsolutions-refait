<?php
session_start();
require "inc/verif-admin.php";

include "inc/infos.php";
require "inc/bdd.php";

$requete = $pdo->query("SELECT id, nom, email, sujet, message, date_envoi FROM messages ORDER BY id DESC");
$messages = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : messages reçus</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Messages reçus</h1>
    <p class="slogan">Les demandes envoyées par le formulaire de contact</p>

    <p>Nombre de messages : <?php echo count($messages); ?></p>

    <table>
      <tr>
        <th>Date</th>
        <th>Nom</th>
        <th>E-mail</th>
        <th>Sujet</th>
        <th>Message</th>
        <th>Action</th>
      </tr>
      <?php foreach ($messages as $m) { ?>
      <tr>
        <td><?php echo $m["date_envoi"]; ?></td>
        <td><?php echo htmlspecialchars($m["nom"]); ?></td>
        <td><?php echo htmlspecialchars($m["email"]); ?></td>
        <td><?php echo htmlspecialchars($m["sujet"]); ?></td>
        <td><?php echo htmlspecialchars($m["message"]); ?></td>
        <td>
          <form action="supprimer-message.php" method="post">
            <input type="hidden" name="id" value="<?php echo $m["id"]; ?>">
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
