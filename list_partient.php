<?php
include('connexion.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Patients | Cabinet Médical</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root { --primary-color: #0d6efd; --dark-bg: #1e293b; }
        body { padding-top: 90px; background-color: #f1f5f9; font-family: 'Inter', sans-serif; color: #334155; }
        .main-card { border: none; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); background: white; overflow: hidden; }
        .table thead th { background-color: var(--dark-bg); color: #ffffff; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.025em; padding: 1rem; border: none; }
        .table td { padding: 1rem; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        .status-badge { padding: 0.35em 0.65em; font-size: 0.75em; font-weight: 700; border-radius: 50rem; }
        .avatar { width: 35px; height: 35px; background-color: #e2e8f0; color: #64748b; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; margin-right: 10px; }
        .btn-action { padding: 0.4rem 0.8rem; border-radius: 8px; transition: transform 0.1s; }
        .btn-action:hover { transform: translateY(-2px); }
    </style>
</head>
<body>

    <div class="fixed-top shadow-sm">
        <?php if(file_exists('menu.php')) include('menu.php'); ?>
    </div>

    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Liste des Patients</h2>
                <p class="text-muted mb-0">Liste classée par ordre d'enregistrement (croissant)</p>
            </div>
            <a href="add_patient.php" class="btn btn-primary fw-600 px-4 py-2 rounded-3 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Nouveau patient
            </a>
        </div>

        <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div><?php echo htmlspecialchars($_GET['msg']); ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="main-card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Identité du Patient</th>
                            <th>État</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // MODIFICATION ICI : ASC pour ordre croissant (1, 2, 3...)
                        $sql = "SELECT * FROM patient ORDER BY id_patient ASC"; 
                        $resultat = mysqli_query($connexion, $sql);

                        if ($resultat && mysqli_num_rows($resultat) > 0) {
                            while($row = mysqli_fetch_assoc($resultat)) {
                                $id = $row['id_patient'];
                                $initiale = strtoupper(substr($row['nom'], 0, 1));
                                // Simulation de statut pour le rendu
                                $estActif = (isset($row['statut']) && $row['statut'] == 1) || ($id % 2 != 0);
                                ?>
                                <tr>
                                    <td class="ps-4 text-muted fw-bold"><?php echo $id; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar"><?php echo $initiale; ?></div>
                                            <div>
                                                <div class="fw-bold text-dark text-uppercase"><?php echo htmlspecialchars($row['nom']); ?></div>
                                                <div class="small text-muted"><?php echo htmlspecialchars($row['prenom']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if($estActif): ?>
                                            <span class="badge bg-success-subtle text-success status-badge border border-success-subtle">Actif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary status-badge border border-secondary-subtle">Inactif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="edit_patient.php?id=<?php echo $id; ?>" class="btn btn-warning btn-action text-dark shadow-sm" title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="delete_patient.php?id=<?php echo $id; ?>" class="btn btn-danger btn-action shadow-sm" onclick="return confirm('Supprimer ?')" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Aucun patient trouvé</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>