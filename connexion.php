<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "medical";

// Tentative de connexion
$connexion = mysqli_connect($host, $username, $password, $database);

// Vérification de la connexion
if (!$connexion) {
    // Si la connexion échoue, on arrête tout et on affiche l'erreur
    die("Échec de la connexion : " . mysqli_connect_error());
}

// Optionnel : Forcer l'encodage en UTF-8 pour éviter les problèmes d'accents
mysqli_set_charset($connexion, "utf8");
?>