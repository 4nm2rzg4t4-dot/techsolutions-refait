<?php
session_start();
require "inc/verif-admin.php";
require "inc/bdd.php";

$titre = $_POST["titre"];
$contenu = $_POST["contenu"];
$date_publication = date("d/m/Y");

$requete = $pdo->prepare("INSERT INTO actualites (titre, contenu, date_publication) VALUES (?, ?, ?)");
$requete->execute([$titre, $contenu, $date_publication]);

header("Location: gestion-actualites.php");
exit;
