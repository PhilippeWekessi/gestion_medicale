<?php
include('connexion.php');

if(isset($_POST['ajouter_presc'])){
    $id_presc = $_POST['id_prescription'];
    $posologie = $_POST['posologie'];
    $id_visite = $_POST['id_visite'];
    $id_medoc = $_POST['id_medicament'];

    $sql = "INSERT INTO prescription (id_prescription, posologie, id_visite, id_medicament) 
            VALUES ('$id_presc', '$posologie', '$id_visite', '$id_medoc')";
    
    if(mysqli_query($connexion, $sql)){
        echo "<div class='alert alert-success m-2'>Prescription ajoutée !</div>";
    } else {
        echo "<div class='alert alert-danger m-2'>Erreur : " . mysqli_error($connexion) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Prescription</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">Nouvelle Prescription</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">ID Prescription</label>
                                <input type="number" name="id_prescription" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Sélectionner la Visite (ID - Date)</label>
                                <select name="id_visite" class="form-select" required>
                                    <?php
                                    // On récupère les visites pour les lier 
                                    $res = mysqli_query($connexion, "SELECT id_visite, dateVisite FROM visite");
                                    while($row = mysqli_fetch_assoc($res)){
                                        echo "<option value='".$row['id_visite']."'>Visite n°".$row['id_visite']." du ".$row['dateVisite']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Médicament</label>
                                <select name="id_medicament" class="form-select" required>
                                    <?php
                                    // On récupère les médicaments
                                    $res = mysqli_query($connexion, "SELECT id_medicament, nom FROM medicament");
                                    while($row = mysqli_fetch_assoc($res)){
                                        echo "<option value='".$row['id_medicament']."'>".$row['nom']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Posologie</label>
                                <textarea name="posologie" class="form-control" rows="3" placeholder="Ex: 1 comprimé matin et soir" required></textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="submit" name="ajouter_presc" class="btn btn-info text-white">Ajouter la prescription</button>
                                <a href="list_prescription.php" class="btn btn-outline-secondary">Retour à la liste</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>