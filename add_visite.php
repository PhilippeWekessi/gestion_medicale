<?php
include('connexion.php');

$message = "";

if(isset($_POST['enregistrer'])){
    // Sécurisation contre les injections SQL
    $date = mysqli_real_escape_string($connexion, $_POST['dateVisite']);
    $prix = mysqli_real_escape_string($connexion, $_POST['prix']);
    $id_doc = $_POST['id_docteur'];
    $id_pat = $_POST['id_patient'];

    // Insertion dans la table visite
    $sql = "INSERT INTO visite (datevisite, prix, id_docteur, id_patient) 
            VALUES ('$date', '$prix', '$id_doc', '$id_pat')";
    
    if(mysqli_query($connexion, $sql)){
        $message = "<div class='alert alert-success border-0 shadow-sm'><i class='bi bi-check-circle-fill me-2'></i>Visite enregistrée avec succès !</div>";
    } else {
        $message = "<div class='alert alert-danger border-0 shadow-sm'><i class='bi bi-exclamation-triangle-fill me-2'></i>Erreur : " . mysqli_error($connexion) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrer une Visite | Cabinet Pro</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8fbff; padding-top: 90px; }
        .card { border: none; border-radius: 15px; }
        .form-label { font-weight: 600; color: #495057; font-size: 0.9rem; }
        .form-control, .form-select { border-radius: 8px; padding: 12px; border: 1px solid #dee2e6; }
        .form-control:focus, .form-select:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1); }
        .btn-success { padding: 12px 30px; border-radius: 8px; font-weight: bold; transition: all 0.3s; }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3); }
        .icon-circle { width: 60px; height: 60px; border-radius: 50%; }
    </style>
</head>
<body>

    <header class="fixed-top shadow-sm">
        <?php if(file_exists('menu.php')) include('menu.php'); ?>
    </header>

    <main class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                
                <?php echo $message; ?>

                <div class="card shadow-lg">
                    <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                        <div class="icon-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="bi bi-calendar-plus fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Nouvelle Visite</h3>
                        <p class="text-muted">Liez un patient à son médecin traitant</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Date de la visite</label>
                                    <input type="date" name="dateVisite" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Prix (FCFA)</label>
                                    <input type="number" name="prix" class="form-control" placeholder="Ex: 5000" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Médecin traitant</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person-badge"></i></span>
                                    <select name="id_docteur" class="form-select" required>
                                        <option value="" disabled selected>Choisir un médecin...</option>
                                        <?php
                                        // On récupère nom, prénom et spécialité depuis la table docteur
                                        $resD = mysqli_query($connexion, "SELECT id_docteur, nom, prenom, specialite FROM docteur");
                                        while($d = mysqli_fetch_assoc($resD)) {
                                            echo "<option value='".$d['id_docteur']."'>Dr. ".htmlspecialchars($d['nom'])." ".htmlspecialchars($d['prenom'])." (".htmlspecialchars($d['specialite']).")</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Patient concerné</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                    <select name="id_patient" class="form-select" required>
                                        <option value="" disabled selected>Rechercher un patient...</option>
                                        <?php
                                        // On affiche le nom et prénom du patient
                                        $resP = mysqli_query($connexion, "SELECT id_patient, nom, prenom FROM patient");
                                        while($p = mysqli_fetch_assoc($resP)) {
                                            echo "<option value='".$p['id_patient']."'>".htmlspecialchars($p['nom'])." ".htmlspecialchars($p['prenom'])."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                <a href="index.php" class="btn btn-light px-4 text-muted">Annuler</a>
                                <button type="submit" name="enregistrer" class="btn btn-success px-5">
                                    <i class="bi bi-save me-2"></i>Valider la visite
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>