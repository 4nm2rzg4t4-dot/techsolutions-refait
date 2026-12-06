<?php
// Page réservée à l'administrateur (TP 13, défi 2)
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}
if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}
