<?php
session_start();
require "inc/verif-admin.php";

include "inc/infos.php";
require "inc/bdd.php";

// Le numéro de l'actualité arrive par le champ caché de gestion-actualites.php
$id = $_POST["id"];

$requete = $pdo->prepare("SELECT id, titre, contenu FROM actualites WHERE id = ?");
$requete->execute([$id]);
$actualite = $requete->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : modifier une actualité</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Modifier une actualité</h1>

    <?php if ($actualite) { ?>
    <form class="formulaire" action="enregistrer-actualite.php" method="post">
      <input type="hidden" name="id" value="<?php echo $actualite["id"]; ?>">
      <p>
        <label for="titre">Titre</label><br>
        <input type="text" id="titre" name="titre" value="<?php echo htmlspecialchars($actualite["titre"]); ?>" required>
      </p>
      <p>
        <label for="contenu">Texte</label><br>
        <textarea id="contenu" name="contenu" rows="6" cols="40" required><?php echo htmlspecialchars($actualite["contenu"]); ?></textarea>
      </p>
      <p>
        <button type="submit">Enregistrer</button>
      </p>
    </form>
    <?php } else { ?>
      <p class="erreur">Cette actualité n'existe pas.</p>
    <?php } ?>

    <p><a href="gestion-actualites.php">Retour à la gestion des actualités</a></p>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
