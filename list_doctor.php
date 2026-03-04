<?php
include('connexion.php');

// Traitement de la suppression (Optionnel mais recommandé)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($connexion, "DELETE FROM docteur WHERE id_docteur = $id");
    header("Location: list_doctor.php?msg=Docteur supprimé");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Docteurs | Cabinet Pro</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8fafc; padding-top: 90px; font-family: 'Inter', sans-serif; }
        .table-container { background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e2e8f0; }
        .table thead { background: #1e293b; color: white; }
        .table th { padding: 15px !important; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; border: none; }
        .table td { vertical-align: middle; padding: 15px !important; border-bottom: 1px solid #f1f5f9; }
        .doctor-avatar { width: 45px; height: 45px; background: #e0e7ff; color: #4338ca; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-weight: bold; }
        .specialty-badge { background: #f0fdf4; color: #166534; padding: 5px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; border: 1px solid #bbf7d0; }
        .btn-action { padding: 6px 12px; border-radius: 8px; font-size: 0.85rem; font-weight: 500; transition: 0.2s; }
    </style>
</head>
<body>

    <header class="fixed-top shadow-sm">
        <?php if(file_exists('menu.php')) include('menu.php'); ?>
    </header>

    <main class="container">
        <div class="row align-items-center mb-4">
            <div class="col-md-7">
                <h2 class="fw-bold mb-1">Corps Médical</h2>
                <p class="text-muted mb-0">Gestion et annuaire des praticiens du cabinet</p>
            </div>
            <div class="col-md-5 text-md-end">
                <a href="add_doctor.php" class="btn btn-primary shadow-sm rounded-pill px-4">
                    <i class="bi bi-person-plus-fill me-2"></i>Nouveau Docteur
                </a>
            </div>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Praticien</th>
                            <th>Spécialité</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM docteur ORDER BY nom ASC";
                        $resultat = mysqli_query($connexion, $sql);

                        if ($resultat && mysqli_num_rows($resultat) > 0) {
                            while($row = mysqli_fetch_assoc($resultat)) {
                                // On génère les initiales pour l'avatar
                                $initiales = strtoupper(substr($row['nom'], 0, 1) . substr($row['prenom'], 0, 1));
                        ?>
                            <tr>
                                <td class="text-muted fw-bold"><?php echo $row['id_docteur']; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="doctor-avatar me-3">
                                            <?php echo $initiales; ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">Dr. <?php echo htmlspecialchars($row['nom']); ?></div>
                                            <div class="small text-muted"><?php echo htmlspecialchars($row['prenom']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="specialty-badge">
                                        <i class="bi bi-stethoscope me-1"></i>
                                        <?php echo htmlspecialchars($row['specialite']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="edit_doctor.php?id=<?php echo $row['id_docteur']; ?>" class="btn btn-outline-warning btn-action">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="list_doctor.php?delete_id=<?php echo $row['id_docteur']; ?>" 
                                           class="btn btn-outline-danger btn-action" 
                                           onclick="return confirm('Voulez-vous vraiment retirer ce docteur ?')">
                                            <i class="bi bi-trash3"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="bi bi-person-exclamation fs-1 text-muted opacity-25"></i>
                                    <p class="mt-3 text-muted">Aucun docteur n'est enregistré pour le moment.</p>
                                    <a href="add_doctor.php" class="btn btn-sm btn-primary px-4 rounded-pill">Ajouter le premier</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>