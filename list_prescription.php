<?php
include('connexion.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registre des Prescriptions | Pro</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; padding-top: 90px; color: #1e293b; }
        .table-container { background: white; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); overflow: hidden; border: 1px solid #e2e8f0; }
        
        /* En-tête Pro : Fond sombre très élégant */
        .table thead { background: #0f172a; color: #f8fafc; }
        .table th { font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; padding: 1.25rem !important; border: none; }
        
        .table td { padding: 1rem 1.25rem !important; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
        .medicament-name { color: #2563eb; font-weight: 700; font-size: 0.95rem; }
        .price-tag { background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 9999px; font-size: 0.8rem; font-weight: 700; border: 1px solid #bbf7d0; }
        .posologie-text { color: #475569; font-size: 0.9rem; line-height: 1.5; }
        
        .btn-add { border-radius: 10px; padding: 12px 24px; font-weight: 600; transition: all 0.2s ease; border: none; }
        .btn-add:hover { background-color: #15803d !important; transform: translateY(-2px); }
        .btn-nav { border-radius: 8px; font-weight: 500; background: white; border: 1px solid #e2e8f0; transition: all 0.2s; }
        .btn-nav:hover { background: #f8fafc; border-color: #cbd5e1; }
    </style>
</head>
<body>

    <header class="fixed-top shadow-sm">
        <?php if(file_exists('menu.php')) include('menu.php'); ?>
    </header>

    <main class="container">
        <div class="row align-items-center mb-4">
            <div class="col-md-7">
                <h2 class="fw-bold mb-1">Prescriptions Médicales</h2>
                <div class="d-flex align-items-center text-muted">
                    <i class="bi bi-info-circle me-2"></i>
                    <span>Classement chronologique (Ancien vers Nouveau)</span>
                </div>
            </div>
            <div class="col-md-5 text-md-end mt-3 mt-md-0">
                <a href="add_prescription.php" class="btn btn-success btn-add shadow-sm">
                    <i class="bi bi-plus-circle me-2"></i>Nouveau traitement
                </a>
            </div>
        </div>

        <div class="table-container mt-2">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Ref. Visite / Prix</th>
                            <th>Médicament Prescrit</th>
                            <th>Posologie & Instructions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Requête ordonnée par ID de prescription CROISSANT (ASC)
                        $sql = "SELECT v.prix as info_visite, m.nom as medicament, p.posologie, p.id_prescription 
                                FROM prescription p
                                JOIN medicament m ON p.id_medicament = m.id_medicament
                                JOIN visite v ON p.id_visite = v.id_visite
                                ORDER BY p.id_prescription ASC";
                        
                        $resultat = mysqli_query($connexion, $sql);

                        if ($resultat && mysqli_num_rows($resultat) > 0) {
                            while($row = mysqli_fetch_assoc($resultat)) {
                        ?>
                            <tr>
                                <td style="width: 200px;">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-blue-subtle p-2 rounded-3 me-3 text-primary" style="background: #eff6ff;">
                                            <i class="bi bi-receipt-cutoff fs-5"></i>
                                        </div>
                                        <div>
                                            <span class="d-block small text-muted">ID<?php echo $row['id_prescription']; ?></span>
                                            <span class="price-tag"><?php echo number_format($row['info_visite'], 0, ',', ' '); ?> FCFA</span>
                                        </div>
                                    </div>
                                </td>
                                <td style="width: 250px;">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-capsule text-danger me-2"></i>
                                        <span class="medicament-name"><?php echo htmlspecialchars($row['medicament']); ?></span>
                                    </div>
                                </td>
                                <td class="posologie-text">
                                    <div class="p-2 rounded-3 bg-light border-start border-4 border-primary">
                                        <?php echo htmlspecialchars($row['posologie']); ?>
                                    </div>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <div class="text-muted opacity-50 mb-3">
                                        <i class="bi bi-folder2-open" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="text-muted">Aucune prescription enregistrée</h5>
                                    <p class="small text-muted mb-4">Commencez par ajouter un traitement pour vos patients.</p>
                                    <a href="add_prescription.php" class="btn btn-primary px-4 rounded-pill">Ajouter maintenant</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-5 mb-5 d-flex justify-content-center gap-3">
            <a href="add_visite.php" class="btn btn-nav px-4 py-2 shadow-sm text-dark">
                <i class="bi bi-calendar-plus me-2 text-primary"></i>Nouvelle Visite
            </a>
            <a href="index.php" class="btn btn-nav px-4 py-2 shadow-sm text-dark">
                <i class="bi bi-grid-1x2 me-2 text-secondary"></i>Tableau de bord
            </a>
        </div>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>