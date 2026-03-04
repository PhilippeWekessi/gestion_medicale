<?php
include('connexion.php');

// 1. Récupérer les données actuelles
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($connexion, "SELECT * FROM prescription WHERE id_prescription = $id");
    $data = mysqli_fetch_assoc($result);
    
    if (!$data) {
        header("Location: list_prescription.php?msg=Prescription introuvable");
        exit();
    }
}

// 2. Traiter la mise à jour
if (isset($_POST['modifier'])) {
    $posologie = mysqli_real_escape_string($connexion, $_POST['posologie']);
    $id_medoc = $_POST['id_medicament'];

    $sql = "UPDATE prescription SET 
            posologie = '$posologie', 
            id_medicament = '$id_medoc' 
            WHERE id_prescription = $id";

    if (mysqli_query($connexion, $sql)) {
        header("Location: list_prescription.php?msg=Prescription modifiée avec succès");
        exit();
    } else {
        $erreur = "Erreur : " . mysqli_error($connexion);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la Prescription</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="fixed-top shadow-sm">
        <?php include('menu.php'); ?>
    </div>

    <div class="container" style="margin-top: 100px;">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-dark fw-bold">
                        Modifier la Prescription n°<?php echo $id; ?>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Médicament</label>
                                <select name="id_medicament" class="form-select" required>
                                    <?php
                                    $meds = mysqli_query($connexion, "SELECT * FROM medicament");
                                    while($m = mysqli_fetch_assoc($meds)) {
                                        $selected = ($m['id_medicament'] == $data['id_medicament']) ? "selected" : "";
                                        echo "<option value='".$m['id_medicament']."' $selected>".$m['nom']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Posologie</label>
                                <textarea name="posologie" class="form-control" rows="4" required><?php echo htmlspecialchars($data['posologie']); ?></textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="submit" name="modifier" class="btn btn-warning fw-bold">Enregistrer les modifications</button>
                                <a href="list_prescription.php" class="btn btn-secondary">Annuler</a>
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