<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">
        <i class="bi bi-heart-pulse-fill text-danger me-2"></i>Cabinet Médical
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-people me-1"></i> Patients
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="add_patient.php">Nouveau Patient</a></li>
            <li><a class="dropdown-item" href="list_partient.php">Liste des Patients</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-badge me-1"></i> Docteurs
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="add_doctor.php">Ajouter un Docteur</a></li>
            <li><a class="dropdown-item" href="list_doctor.php">Liste des Docteurs</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-clipboard2-pulse me-1"></i> Visites & Soins
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="add_visite.php">Ajouter une Visite</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="add_prescription.php">Ajouter une Prescription</a></li>
            <li><a class="dropdown-item" href="list_prescription.php">Registre des Prescriptions</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-capsule me-1"></i> Pharmacie
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="add_medicament.php">Nouveau Médicament</a></li>
            <li><a class="dropdown-item" href="list_medicament.php">Catalogue des Produits</a></li>
        </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>