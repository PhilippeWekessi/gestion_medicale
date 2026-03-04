<?php
include('connexion.php');

// Traitement de la suppression
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    mysqli_query($connexion, "DELETE FROM medicament WHERE id_medicament = $id");
    header("Location: list_medicament.php?msg=Médicament retiré du catalogue");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue Médicaments | Cabinet Pro</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8fafc; padding-top: 90px; font-family: 'Inter', sans-serif; }
        .table-container { background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e2e8f0; }
        .table thead { background: #059669; color: white; } /* Vert pharmacie */
        .table th { padding: 15px !important; font-size: 0.85rem; text-transform: uppercase; border: none; }
        .table td { vertical-align: middle; padding: 15px !important; border-bottom: 1px solid #f1f5f9; }
        
        .forme-pill { 
            padding: 4px 12px; 
            border-radius: 50px; 
            font-size: 0.75rem; 
            font-weight: 700; 
            text-transform: uppercase;
        }
        .bg-comprime { background: #e0f2fe; color: #0369a1; } /* Bleu */
        .bg-sirop { background: #fef3c7; color: #92400e; }    /* Orange/Jaune */
        .bg-gelule { background: #fae8ff; color: #86198f; }   /* Violet */
        .bg-defaut { background: #f1f5f9; color: #475569; }
        
        .btn-action { padding: 6px 12px; border-radius: 8px; font-size: 0.85rem; }
    </style>
</head>
<body>

    <header class="fixed-top shadow-sm">
        <?php if(file_exists('menu.php')) include('menu.php'); ?>
    </header>

    <main class="container">
        <div class="row align-items-center mb-4">
            <div class="col-md-7">
                <h2 class="fw-bold mb-1">Catalogue Pharmaceutique</h2>
                <p class="text-muted mb-0">Gestion des produits et formes galéniques</p>
            </div>
            <div class="col-md-5 text-md-end">
                <a href="add_medicament.php" class="btn btn-success shadow-sm rounded-pill px-4">
                    <i class="bi bi-plus-lg me-2"></i>Nouveau Médicament
                </a>
            </div>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-info border-0 shadow-sm mb-4">
                <i class="bi bi-info-circle-fill me-2"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Nom du Médicament</th>
                            <th>Description</th>
                            <th>Forme</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM medicament ORDER BY nom ASC";
                        $res = mysqli_query($connexion, $sql);

                        if (mysqli_num_rows($res) > 0) {
                            while($row = mysqli_fetch_assoc($res)) {
                                // Choix de la couleur du badge selon la forme
                                $forme = $row['forme'];
                                $classe_forme = "bg-defaut";
                                if(stripos($forme, 'Comprimé') !== false) $classe_forme = "bg-comprime";
                                elseif(stripos($forme, 'Sirop') !== false) $classe_forme = "bg-sirop";
                                elseif(stripos($forme, 'Gélule') !== false) $classe_forme = "bg-gelule";
                        ?>
                            <tr>
                                <td class="text-muted fw-bold"><?php echo $row['id_medicament']; ?></td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        <i class="bi bi-capsule-pill me-2 text-success"></i>
                                        <?php echo htmlspecialchars($row['nom']); ?>
                                    </div>
                                </td>
                                <td class="text-muted small">
                                    <?php echo !empty($row['description']) ? htmlspecialchars($row['description']) : "<em>Aucune description</em>"; ?>
                                </td>
                                <td>
                                    <span class="forme-pill <?php echo $classe_forme; ?>">
                                        <?php echo htmlspecialchars($row['forme']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="edit_medicament.php?id=<?php echo $row['id_medicament']; ?>" class="btn btn-outline-warning btn-action">
                                            <i class="bi bi-pencil"></i> Éditer
                                        </a>
                                        <a href="list_medicament.php?delete_id=<?php echo $row['id_medicament']; ?>" 
                                           class="btn btn-outline-danger btn-action" 
                                           onclick="return confirm('Supprimer ce médicament ?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Aucun médicament trouvé</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>