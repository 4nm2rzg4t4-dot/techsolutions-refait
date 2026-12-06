<?php include "inc/infos.php"; ?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : contact</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Contact</h1>
    <p class="slogan">Une question ? Un devis ? Écrivez-nous</p>

    <h2>Nos coordonnées</h2>
    <p><strong>Téléphone :</strong> <?php echo $telephone; ?></p>
    <p><strong>Adresse :</strong> <?php echo $adresse; ?></p>

    <h2>Nous écrire</h2>
    <form class="formulaire" action="envoyer.php" method="post">
      <p>
        <label for="nom">Nom</label><br>
        <input type="text" id="nom" name="nom" required>
      </p>
      <p>
        <label for="email">Adresse e-mail</label><br>
        <input type="email" id="email" name="email" required>
      </p>
      <p>
        <label for="sujet">Sujet</label><br>
        <select id="sujet" name="sujet">
          <option value="Question">Une question</option>
          <option value="Devis">Une demande de devis</option>
        </select>
      </p>
      <p>
        <label for="message">Message</label><br>
        <textarea id="message" name="message" rows="6" cols="40" required></textarea>
      </p>
      <p class="rgpd">Vos informations servent uniquement à vous répondre. Elles ne sont jamais transmises à un tiers, et vous pouvez demander leur suppression à tout moment.</p>
      <p>
        <button type="submit">Envoyer</button>
      </p>
    </form>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
