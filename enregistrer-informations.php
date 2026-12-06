<?php
session_start();
require "inc/verif-connecte.php";
require "inc/bdd.php";

// 1. Récupérer ce que la personne a tapé
$prenom = $_POST["prenom"];
$nom = $_POST["nom"];
$mot_de_passe = $_POST["mot_de_passe"];

// 2. Modifier SA ligne, et seulement la sienne : l'id vient de la session, jamais du formulaire
$requete = $pdo->prepare("UPDATE utilisateurs SET prenom = ?, nom = ? WHERE id = ?");
$requete->execute([$prenom, $nom, $_SESSION["id"]]);

// 3. Un nouveau mot de passe ? On range son empreinte
if ($mot_de_passe != "") {
    $empreinte = password_hash($mot_de_passe, PASSWORD_DEFAULT);
    $requete = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?");
    $requete->execute([$empreinte, $_SESSION["id"]]);
}

// 4. La session doit afficher le nouveau prénom et le nouveau nom
$_SESSION["prenom"] = $prenom;
$_SESSION["nom"] = $nom;

header("Location: espace.php");
exit;
