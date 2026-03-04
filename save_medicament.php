<?php
include('connexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupération et protection des données
    $nom = mysqli_real_escape_string($connexion, $_POST['nom']);
    $forme = mysqli_real_escape_string($connexion, $_POST['forme']);
    $description = mysqli_real_escape_string($connexion, $_POST['description'] ?? '');

    // Requête SQL basée sur votre structure : id_medicament, nom, description, forme
    $sql = "INSERT INTO medicament (nom, description, forme) VALUES ('$nom', '$description', '$forme')";

    if (mysqli_query($connexion, $sql)) {
        // Redirection vers une page de liste (que nous pouvons créer après)
        header("Location: index.php?msg=Médicament ajouté avec succès !");
        exit();
    } else {
        echo "Erreur lors de l'ajout : " . mysqli_error($connexion);
    }
}
?>