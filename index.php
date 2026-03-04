<?php
include('connexion.php');

// Statistiques Globales
$nb_patients = mysqli_fetch_row(mysqli_query($connexion, "SELECT COUNT(*) FROM patient"))[0] ?? 0;
$nb_visites = mysqli_fetch_row(mysqli_query($connexion, "SELECT COUNT(*) FROM visite"))[0] ?? 0;
$nb_prescriptions = mysqli_fetch_row(mysqli_query($connexion, "SELECT COUNT(*) FROM prescription"))[0] ?? 0;
$nb_docteurs = mysqli_fetch_row(mysqli_query($connexion, "SELECT COUNT(*) FROM docteur"))[0] ?? 0;

// Récupération des 5 dernières visites pour le tableau d'activité
$sql_recent = "SELECT v.datevisite, p.nom as p_nom, p.prenom as p_prenom, d.nom as d_nom 
               FROM visite v 
               JOIN patient p ON v.id_patient = p.id_patient 
               JOIN docteur d ON v.id_docteur = d.id_docteur 
               ORDER BY v.id_visite DESC LIMIT 5";
$res_recent = mysqli_query($connexion, $sql_recent);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord | Cabinet Médical Pro</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-blue: #0d6efd;
            --soft-bg: #f8fbff;
        }
        body { 
            background-color: var(--soft-bg); 
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            padding-top: 100px;
        }
        /* Style des Cartes Stat */
        .card-stat { 
            border: none; 
            border-radius: 20px; 
            transition: all 0.3s cubic-bezier(.25,.8,.25,1);
            background: white;
        }
        .card-stat:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 15px 30px rgba(0,0,0,0.05) !important; 
        }
        .icon-circle {
            width: 55px; height: 55px;
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        /* Couleurs douces pour les icônes */
        .bg-blue-soft { background: #e7f1ff; color: #0d6efd; }
        .bg-green-soft { background: #e1f7ed; color: #198754; }
        .bg-orange-soft { background: #fff4e6; color: #fd7e14; }
        .bg-purple-soft { background: #f3f0ff; color: #7950f2; }

        .cta-banner {
            background: linear-gradient(135deg, #0d6efd 0%, #004085 100%);
            border-radius: 24px;
            position: relative;
            overflow: hidden;
        }
        
        .recent-activity {
            background: white;
            border-radius: 20px;
            border: none;
        }
    </style>
</head>
<body>

    <header class="fixed-top">
        <?php include('menu.php'); ?>
    </header>

    <main class="container">
        <div class="row mb-4 align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold text-dark mb-1">Bonjour, Docteur 👋</h1>
                <p class="text-muted">Voici ce qu'il se passe dans votre cabinet aujourd'hui.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="bg-white d-inline-block p-2 px-3 rounded-pill shadow-sm border">
                    <i class="bi bi-calendar3 text-primary me-2"></i>
                    <span class="fw-semibold"><?php echo date('d F Y'); ?></span>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-6 col-lg-3">
                <div class="card card-stat shadow-sm p-3">
                    <div class="icon-circle bg-blue-soft mb-3"><i class="bi bi-people-fill"></i></div>
                    <h6 class="text-muted small fw-bold text-uppercase">Patients</h6>
                    <h2 class="fw-bold mb-0"><?php echo $nb_patients; ?></h2>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card card-stat shadow-sm p-3">
                    <div class="icon-circle bg-green-soft mb-3"><i class="bi bi-calendar-check"></i></div>
                    <h6 class="text-muted small fw-bold text-uppercase">Visites</h6>
                    <h2 class="fw-bold mb-0"><?php echo $nb_visites; ?></h2>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card card-stat shadow-sm p-3">
                    <div class="icon-circle bg-purple-soft mb-3"><i class="bi bi-person-badge"></i></div>
                    <h6 class="text-muted small fw-bold text-uppercase">Docteurs</h6>
                    <h2 class="fw-bold mb-0"><?php echo $nb_docteurs; ?></h2>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card card-stat shadow-sm p-3">
                    <div class="icon-circle bg-orange-soft mb-3"><i class="bi bi-capsule"></i></div>
                    <h6 class="text-muted small fw-bold text-uppercase">Ordonnances</h6>
                    <h2 class="fw-bold mb-0"><?php echo $nb_prescriptions; ?></h2>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cta-banner text-white p-5 shadow-lg mb-4">
                    <h2 class="fw-bold">Gérer une consultation</h2>
                    <p class="lead opacity-75">Enregistrez un nouveau patient ou créez une fiche de visite immédiatement.</p>
                    <div class="mt-4">
                        <a href="add_visite.php" class="btn btn-light btn-lg px-4 fw-bold text-primary me-2 rounded-pill">
                            <i class="bi bi-plus-lg me-2"></i>Nouvelle Visite
                        </a>
                        <a href="add_patient.php" class="btn btn-outline-light btn-lg px-4 rounded-pill">
                            <i class="bi bi-person-plus me-2"></i>Patient
                        </a>
                    </div>
                </div>

                <div class="card recent-activity shadow-sm">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Activités Récentes</h5>
                        <a href="list_prescription.php" class="btn btn-sm btn-light rounded-pill text-primary fw-bold">Voir tout</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Date</th>
                                        <th>Patient</th>
                                        <th>Médecin</th>
                                        <th class="text-end pe-4">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($res_recent)): ?>
                                    <tr>
                                        <td class="ps-4 small text-muted"><?php echo $row['datevisite']; ?></td>
                                        <td class="fw-bold"><?php echo $row['p_nom']." ".$row['p_prenom']; ?></td>
                                        <td><span class="badge bg-light text-dark border">Dr. <?php echo $row['d_nom']; ?></span></td>
                                        <td class="text-end pe-4">
                                            <span class="badge bg-success-soft text-success px-3">Terminé</span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
                    <h5 class="fw-bold mb-4 px-2">Accès Rapide</h5>
                    <div class="list-group list-group-flush">
                        <a href="list_doctor.php" class="list-group-item list-group-item-action border-0 d-flex align-items-center p-3 mb-2 rounded-3">
                            <div class="icon-circle bg-purple-soft me-3" style="width:40px; height:40px;"><i class="bi bi-person-vcard fs-5"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold">Annuaire Médecins</h6>
                                <small class="text-muted">Voir les spécialités</small>
                            </div>
                        </a>
                        <a href="list_medicament.php" class="list-group-item list-group-item-action border-0 d-flex align-items-center p-3 rounded-3">
                            <div class="icon-circle bg-orange-soft me-3" style="width:40px; height:40px;"><i class="bi bi-box-seam fs-5"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold">Pharmacie</h6>
                                <small class="text-muted">Catalogue produits</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <footer class="mt-5 text-center text-muted small pb-4">
            <hr class="mb-4 opacity-25">
            &copy; 2026 Cabinet Médical • Système de Gestion Intégré
        </footer>
    </main>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>