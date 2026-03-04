<?php include('connexion.php'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Médicament | Cabinet Pro</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f1f5f9; padding-top: 80px; font-family: 'Inter', sans-serif; }
        .form-card { background: white; border-radius: 15px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .btn-submit { border-radius: 10px; padding: 12px; font-weight: 600; }
    </style>
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-card p-4">
                    <div class="text-center mb-4">
                        <div class="bg-success bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-capsule text-success fs-3"></i>
                        </div>
                        <h2 class="fw-bold">Nouveau Médicament</h2>
                        <p class="text-muted">Enregistrez un produit dans la base pharmaceutique</p>
                    </div>

                    <form action="save_medicament.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nom du médicament</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                <input type="text" name="nom" class="form-control" placeholder="Ex: Paracétamol" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Forme galénique</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                                <select name="forme" class="form-select" required>
                                    <option value="">Choisir la forme...</option>
                                    <option value="Comprimé">Comprimé</option>
                                    <option value="Sirop">Sirop</option>
                                    <option value="Gélule">Gélule</option>
                                    <option value="Injection">Injection</option>
                                    <option value="Pommade">Pommade</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Description / Indications</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Usage, contre-indications..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100 btn-submit shadow-sm">
                            <i class="bi bi-plus-circle me-2"></i>Ajouter au catalogue
                        </button>
                    
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>