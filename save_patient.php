<?php
include('connexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Nettoyage des données pour la sécurité
    $nom = mysqli_real_escape_string($connexion, $_POST['nom']);
    $prenom = mysqli_real_escape_string($connexion, $_POST['prenom']);
    $ville = mysqli_real_escape_string($connexion, $_POST['ville']);

    $sql = "INSERT INTO patient (nom, prenom, ville, statut) VALUES ('$nom', '$prenom', '$ville', 1)";

    if (mysqli_query($connexion, $sql)) {
        header("Location: list_partient.php?msg=Patient enregistré avec succès !");
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
}
?>