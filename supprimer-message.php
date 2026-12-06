<?php
session_start();
require "inc/verif-admin.php";
require "inc/bdd.php";

$id = $_POST["id"];

$requete = $pdo->prepare("DELETE FROM messages WHERE id = ?");
$requete->execute([$id]);

header("Location: messages.php");
exit;
