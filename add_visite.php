<?php
// Inclusion de la connexion [cite: 49]
include('connexion.php');

// Traitement du formulaire après clic sur le bouton "Enregistrer"
if(isset($_POST['enregistrer'])){
    $id_visite = $_POST['id_visite'];
    $date = $_POST['dateVisite'];
    $prix = $_POST['prix'];
    $id_doc = $_POST['id_docteur'];
    $id_pat = $_POST['id_patient'];

    $sql = "INSERT INTO visite (id_visite, dateVisite, prix, id_docteur, id_patient) 
            VALUES ('$id_visite', '$date', '$prix', '$id_doc', '$id_pat')";
    
    if(mysqli_query($connexion, $sql)){
        echo "<div class='alert alert-success'>Visite enregistrée avec succès !</div>";
    } else {
        echo "<div class='alert alert-danger'>Erreur : " . mysqli_error($connexion) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Visite</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3>Enregistrer une nouvelle visite</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="mb-3">
                    <label>ID Visite</label>
                    <input type="number" name="id_visite" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Date de la visite</label>
                    <input type="date" name="dateVisite" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Prix</label>
                    <input type="number" name="prix" class="form-control" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label>Médecin</label>
                    <select name="id_docteur" class="form-control">
                        <?php
                        $res = mysqli_query($connexion, "SELECT id_docteur, nom FROM docteur");
                        while($row = mysqli_fetch_assoc($res)){
                            echo "<option value='".$row['id_docteur']."'>Dr ".$row['nom']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Patient</label>
                    <select name="id_patient" class="form-control">
                        <?php
                        $res = mysqli_query($connexion, "SELECT id_patient, nom FROM patient");
                        while($row = mysqli_fetch_assoc($res)){
                            echo "<option value='".$row['id_patient']."'>".$row['nom']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" name="enregistrer" class="btn btn-success">Enregistrer la visite</button>
                <a href="list_prescription.php" class="btn btn-secondary">Voir les prescriptions</a>
            </form>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>