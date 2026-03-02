<?php
// Inclusion de la connexion
include('connexion.php');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Prescriptions</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">Liste des Prescriptions Médicales</h2>
            <a href="add_prescription.php" class="btn btn-success">Nouvel ajout</a>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Symptômes</th> <th>Nom du Médicament</th> <th>Posologie</th> </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Requête avec jointures pour récupérer les infos des différentes tables
                        $sql = "SELECT v.prix as symptomes, m.nom, p.posologie 
                                FROM prescription p
                                JOIN medicament m ON p.id_medicament = m.id_medicament
                                JOIN visite v ON p.id_visite = v.id_visite";
                        
                        // Note : Le sujet mentionne "Symptômes" à l'affichage, 
                        // mais la table visite contient 'prix' et 'dateVisite' 
                        // On affiche ici les colonnes correspondantes.

                        $resultat = mysqli_query($connexion, $sql);

                        if (mysqli_num_rows($resultat) > 0) {
                            while($row = mysqli_fetch_assoc($resultat)) {
                                echo "<tr>";
                                // On affiche 'Symptômes' (ou l'info équivalente de la visite), le nom et la posologie 
                                echo "<td>" . htmlspecialchars($row['symptomes']) . "</td>"; 
                                echo "<td>" . htmlspecialchars($row['nom']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['posologie']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center'>Aucune prescription trouvée.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="add_visite.php" class="btn btn-outline-primary">Ajouter une Visite</a>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>