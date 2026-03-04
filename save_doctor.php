<?php
include('connexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // On récupère les noms exacts définis dans les attributs 'name' de add_doctor.php
    // Utilisation de l'opérateur de fusion null (??) pour éviter les warnings
    $nom = mysqli_real_escape_string($connexion, $_POST['nom_docteur'] ?? '');
    $prenom = mysqli_real_escape_string($connexion, $_POST['prenom_docteur'] ?? '');
    $specialite = mysqli_real_escape_string($connexion, $_POST['specialite'] ?? '');

    // On vérifie que les champs obligatoires ne sont pas vides
    if (!empty($nom) && !empty($specialite)) {
        
        // Requête SQL basée sur la structure de votre table 'docteur' (nom, prenom, specialite)
        $sql = "INSERT INTO docteur (nom, prenom, specialite) VALUES ('$nom', '$prenom', '$specialite')";

        if (mysqli_query($connexion, $sql)) {
            // Redirection vers l'index avec un message de succès
            header("Location: index.php?msg=Docteur ajouté à l'équipe !");
            exit(); 
        } else {
            echo "Erreur lors de l'insertion : " . mysqli_error($connexion);
        }
    } else {
        echo "Erreur : Veuillez remplir au moins le nom et la spécialité.";
    }
}
?>