<?php
session_start();
require "inc/verif-admin.php";
require "inc/bdd.php";

$id = $_POST["id"];

$requete = $pdo->prepare("DELETE FROM actualites WHERE id = ?");
$requete->execute([$id]);

header("Location: gestion-actualites.php");
exit;
