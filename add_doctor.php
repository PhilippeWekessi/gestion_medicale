<?php include('connexion.php'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Docteur | Cabinet Pro</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f1f5f9; padding-top: 80px; font-family: 'Inter', sans-serif; }
        .form-card { background: white; border-radius: 15px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .btn-submit { border-radius: 10px; padding: 12px; font-weight: 600; }
        .input-group-text { background-color: #f8fafc; border-right: none; color: #64748b; }
        .form-control { border-left: none; }
    </style>
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-card p-4">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-person-badge text-primary fs-3"></i>
                        </div>
                        <h2 class="fw-bold">Nouveau Docteur</h2>
                        <p class="text-muted">Enregistrez un nouveau praticien</p>
                    </div>

                    <form action="save_doctor.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-600">Nom Complet</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="nom_docteur" class="form-control" placeholder="Ex: Dr.Dupont" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-600">Prenom</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="prenom_docteur" class="form-control" placeholder="Ex: Dr. Jean" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-600">Spécialité</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-stethoscope"></i></span>
                                <select name="specialite" class="form-select" required>
                                    <option value="">Choisir...</option>
                                    <option value="Généraliste">Généraliste</option>
                                    <option value="Cardiologue">Cardiologue</option>
                                    <option value="Pédiatre">Pédiatre</option>
                                    <option value="Gynécologue">Gynécologue</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-600">Téléphone</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="tel" name="tel_docteur" class="form-control" placeholder="+229 ...">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-submit shadow-sm">
                            Enregistrer le docteur
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>