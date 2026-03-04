<?php
include('connexion.php');

$message = "";

// 1. Récupération des données actuelles du médicament
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($connexion, "SELECT * FROM medicament WHERE id_medicament = $id");
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        header("Location: list_medicament.php?msg=Médicament introuvable");
        exit();
    }
} else {
    header("Location: list_medicament.php");
    exit();
}

// 2. Traitement de la mise à jour (quand on clique sur Enregistrer)
if (isset($_POST['modifier'])) {
    $nom = mysqli_real_escape_string($connexion, $_POST['nom']);
    $forme = mysqli_real_escape_string($connexion, $_POST['forme']);
    $description = mysqli_real_escape_string($connexion, $_POST['description']);

    $sql = "UPDATE medicament SET 
            nom = '$nom', 
            forme = '$forme', 
            description = '$description' 
            WHERE id_medicament = $id";

    if (mysqli_query($connexion, $sql)) {
        header("Location: list_medicament.php?msg=Médicament mis à jour avec succès");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Erreur lors de la modification : " . mysqli_error($connexion) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Médicament | Cabinet Pro</title>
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
            <div class="col-md-6">
                <div class="form-card p-4">
                    <div class="text-center mb-4">
                        <div class="bg-warning bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-pencil-square text-warning fs-3"></i>
                        </div>
                        <h2 class="fw-bold">Modifier le Médicament</h2>
                        <p class="text-muted">ID du produit : #<?php echo $data['id_medicament']; ?></p>
                    </div>

                    <?php echo $message; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nom du médicament</label>
                            <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($data['nom']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Forme galénique</label>
                            <select name="forme" class="form-select" required>
                                <option value="Comprimé" <?php if($data['forme'] == 'Comprimé') echo 'selected'; ?>>Comprimé</option>
                                <option value="Sirop" <?php if($data['forme'] == 'Sirop') echo 'selected'; ?>>Sirop</option>
                                <option value="Gélule" <?php if($data['forme'] == 'Gélule') echo 'selected'; ?>>Gélule</option>
                                <option value="Injection" <?php if($data['forme'] == 'Injection') echo 'selected'; ?>>Injection</option>
                                <option value="Pommade" <?php if($data['forme'] == 'Pommade') echo 'selected'; ?>>Pommade</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Description / Indications</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($data['description']); ?></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="modifier" class="btn btn-warning fw-bold py-2">
                                <i class="bi bi-check-circle me-2"></i>Enregistrer les modifications
                            </button>
                            <a href="list_medicament.php" class="btn btn-light">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>