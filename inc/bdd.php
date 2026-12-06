<?php
// Connexion à la base de données techsolutions (MAMP sur Mac : port 8889, root / root)
$pdo = new PDO("mysql:host=127.0.0.1;port=8889;dbname=techsolutions;charset=utf8mb4", "root", "root");

// Les lignes lues dans la base seront rangées avec le nom des colonnes
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
