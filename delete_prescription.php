<?php
include('connexion.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM prescription WHERE id_prescription = $id";
    
    if(mysqli_query($connexion, $sql)){
        header("Location: list_prescription.php?msg=Suppression réussie");
    } else {
        echo "Erreur lors de la suppression : " . mysqli_error($connexion);
    }
}
?>