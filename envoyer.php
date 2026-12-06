<?php
include "inc/infos.php";
require "inc/bdd.php";

// 1. Récupérer ce que le visiteur a tapé dans le formulaire de contact
$nom = $_POST["nom"];
$email = $_POST["email"];
$sujet = $_POST["sujet"];
$message = $_POST["message"];
$date_envoi = date("d/m/Y");

// 2. Ranger le message dans la base (requête préparée : les valeurs viennent d'un visiteur)
$requete = $pdo->prepare("INSERT INTO messages (nom, email, sujet, message, date_envoi) VALUES (?, ?, ?, ?, ?)");
$requete->execute([$nom, $email, $sujet, $message, $date_envoi]);
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : message envoyé</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Contact</h1>
    <p class="slogan">Merci <?php echo htmlspecialchars($nom); ?> !</p>
    <p>Votre message a bien été envoyé. Nous vous répondrons à l'adresse <?php echo htmlspecialchars($email); ?>.</p>
    <p><a href="index.php">Retour à l'accueil</a></p>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
