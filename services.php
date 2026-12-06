<?php
include "inc/infos.php";

// Les tarifs hors taxes et le taux de TVA, écrits une seule fois
$essentiel = 60;
$serenite = 150;
$premium = 290;
$tva = 20;
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : nos services</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <h1>Nos services</h1>
    <p class="slogan">Des solutions pour chaque entreprise</p>

    <h2>Ce que nous faisons</h2>
    <ul>
      <li>Dépannage et maintenance des postes</li>
      <li>Installation et sécurisation des réseaux</li>
      <li>Sauvegarde des données</li>
      <li>Conseil et achat de matériel</li>
    </ul>

    <h2>Nos formules</h2>
    <table>
      <tr>
        <th>Formule</th>
        <th>Contenu</th>
        <th>Tarif HT</th>
        <th>Tarif TTC</th>
      </tr>
      <tr>
        <td>Essentiel</td>
        <td>Intervention à la demande, prix de l'heure</td>
        <td><?php echo $essentiel; ?> euros</td>
        <td><?php echo $essentiel * (100 + $tva) / 100; ?> euros</td>
      </tr>
      <tr>
        <td>Sérénité</td>
        <td>Maintenance mensuelle du parc</td>
        <td><?php echo $serenite; ?> euros</td>
        <td><?php echo $serenite * (100 + $tva) / 100; ?> euros</td>
      </tr>
      <tr>
        <td>Premium</td>
        <td>Maintenance, sauvegardes et assistance prioritaire</td>
        <td><?php echo $premium; ?> euros</td>
        <td><?php echo $premium * (100 + $tva) / 100; ?> euros</td>
      </tr>
    </table>
    <p>TVA au taux de <?php echo $tva; ?> %.</p>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
