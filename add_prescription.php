<?php
include('connexion.php');

$message = "";

if(isset($_POST['enregistrer'])){
    $posologie = mysqli_real_escape_string($connexion, $_POST['posologie']);
    $id_visite = $_POST['id_visite'];
    $id_medicament = $_POST['id_medicament'];

    $sql = "INSERT INTO prescription (posologie, id_visite, id_medicament) 
            VALUES ('$posologie', '$id_visite', '$id_medicament')";
    
    if(mysqli_query($connexion, $sql)){
        $message = "<div class='alert alert-success border-0 shadow-sm'><i class='bi bi-check-circle-fill me-2'></i>Prescription ajoutée !</div>";
    } else {
        $message = "<div class='alert alert-danger border-0 shadow-sm'>Erreur : " . mysqli_error($connexion) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle Prescription | Cabinet Pro</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8fbff; padding-top: 90px; }
        .card { border: none; border-radius: 15px; }
        .form-control, .form-select { border-radius: 8px; padding: 12px; }
    </style>
</head>
<body>
    <header class="fixed-top shadow-sm">
        <?php include('menu.php'); ?>
    </header>

    <main class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <?php echo $message; ?>

                <div class="card shadow-lg">
                    <div class="card-header bg-white border-0 pt-4 text-center">
                        <i class="bi bi-file-earmark-medical text-primary fs-1"></i>
                        <h3 class="fw-bold">Rédiger une Prescription</h3>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="">
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Sélectionner la Visite</label>
                                <select name="id_visite" class="form-select" required>
                                    <option value="" disabled selected>Choisir la visite...</option>
                                    <?php
                                    // Requête pour voir la date, le nom du patient et le nom du docteur
                                    $sqlV = "SELECT v.id_visite, v.datevisite, p.nom as p_nom, d.nom as d_nom 
                                             FROM visite v 
                                             JOIN patient p ON v.id_patient = p.id_patient 
                                             JOIN docteur d ON v.id_docteur = d.id_docteur 
                                             ORDER BY v.datevisite DESC";
                                    $resV = mysqli_query($connexion, $sqlV);
                                    while($v = mysqli_fetch_assoc($resV)) {
                                        echo "<option value='".$v['id_visite']."'>".$v['datevisite']." - Patient: ".$v['p_nom']." (Dr ".$v['d_nom'].")</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Médicament</label>
                                <select name="id_medicament" class="form-select" required>
                                    <option value="" disabled selected>Choisir un produit...</option>
                                    <?php
                                    $resM = mysqli_query($connexion, "SELECT * FROM medicament ORDER BY nom ASC");
                                    while($m = mysqli_fetch_assoc($resM)) {
                                        echo "<option value='".$m['id_medicament']."'>".$m['nom']." (".$m['forme'].")</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Posologie (Instructions)</label>
                                <textarea name="posologie" class="form-control" rows="3" placeholder="Ex: 1 comprimé matin et soir pendant 5 jours" required></textarea>
                            </div>

                            <button type="submit" name="enregistrer" class="btn btn-primary w-100 py-3 fw-bold">
                                <i class="bi bi-plus-circle me-2"></i>Enregistrer la prescription
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>