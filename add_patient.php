<?php include('connexion.php'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Patient | Cabinet Pro</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f1f5f9; padding-top: 80px; }
        .form-card { background: white; border-radius: 15px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="form-card p-5">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-people text-success fs-3"></i>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-0">Admission Patient</h2>
                            <p class="text-muted mb-0">Création d'un nouveau dossier médical</p>
                        </div>
                    </div>

                    <hr class="mb-4 opacity-50">

                    <form action="save_patient.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Nom</label>
                                <input type="text" name="nom" class="form-control form-control-lg border-2" placeholder="AZON" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Prénom</label>
                                <input type="text" name="prenom" class="form-control form-control-lg border-2" placeholder="Marc" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-muted">Ville de résidence</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-2 border-end-0"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="ville" class="form-control form-control-lg border-2 border-start-0" placeholder="Cotonou" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-dark btn-lg fw-bold rounded-3 py-3">
                                Valider l'enregistrement
                            </button>
                            <a href="list_partient.php" class="btn btn-link text-muted mt-2">Annuler et retourner à la liste</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>