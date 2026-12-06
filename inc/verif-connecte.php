<?php
// Page réservée aux personnes connectées (TP 13, défi 2)
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}
