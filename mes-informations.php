<?php
session_start();
require "inc/verif-connecte.php";

include "inc/infos.php";
require "inc/bdd.php";

// Les informations de la personne connectée (droit d'accès du RGPD)
$requete = $pdo->prepare("SELECT identifiant, prenom, nom, service FROM utilisateurs WHERE id = ?");
$requete->execute([$_SESSION["id"]]);
$moi = $requete->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : mes informations</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Mes informations</h1>
    <p class="slogan">Consultez et corrigez vos données personnelles</p>

    <p>Identifiant : <?php echo $moi["identifiant"]; ?></p>
    <p>Service : <?php echo $moi["service"]; ?></p>

    <form class="formulaire" action="enregistrer-informations.php" method="post">
      <p>
        <label for="prenom">Prénom</label><br>
        <input type="text" id="prenom" name="prenom" value="<?php echo $moi["prenom"]; ?>" required>
      </p>
      <p>
        <label for="nom">Nom</label><br>
        <input type="text" id="nom" name="nom" value="<?php echo $moi["nom"]; ?>" required>
      </p>
      <p>
        <label for="mot_de_passe">Nouveau mot de passe (laisser vide pour le garder)</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe">
      </p>
      <p>
        <button type="submit">Enregistrer</button>
      </p>
    </form>

    <p class="rgpd">Conformément au RGPD, vous pouvez consulter et corriger vos données. Pour une suppression de votre compte, adressez-vous à l'administrateur.</p>
    <p><a href="espace.php">Retour à mon espace</a></p>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
