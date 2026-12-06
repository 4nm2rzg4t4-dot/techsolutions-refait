<?php
session_start();
require "inc/verif-admin.php";
require "inc/bdd.php";

$id = $_POST["id"];
$titre = $_POST["titre"];
$contenu = $_POST["contenu"];

$requete = $pdo->prepare("UPDATE actualites SET titre = ?, contenu = ? WHERE id = ?");
$requete->execute([$titre, $contenu, $id]);

header("Location: gestion-actualites.php");
exit;
