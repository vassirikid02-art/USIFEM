<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>USIFEM-CI - Accueil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .hero {
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                  url("https://via.placeholder.com/1200x400") center/cover no-repeat;
      color: black;
      padding: 100px 20px;
      text-align: center;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
    }
    .hero p {
      font-size: 1.2rem;
    }
    .card {
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    footer {
      background: #222;
      color: #fff;
      padding: 15px 0;
      text-align: center;
      margin-top: 50px;
    }
  </style>
</head>
<body>

 <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">USIFEM-CI Usine des femmes de cote d'ivoire</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Ajouter Femme</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Liste Femmes</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Ajouter une Usine </a></li>
          <li class="nav-item"><a class="nav-link" href="#">Liste des Usines</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <marquee behavior="" direction=""><em>Usine des Femmes de cote d'ivoire</em></marquee>
  <section class="hero">
    <h1>Bienvenue sur la plateforme USIFEM-CI</h1>
    <p>USIFEM-CI : La force des femmes ivoiriennes au coeur du développement.</p>

  <!-- Services -->
  <div class="container my-5">
    <div class="row text-center">
      <div class="col-md-3 mb-4">
        <div class="card shadow border-0">
          <div class="card-body">
            <h5 class="card-title text-primary">Ajouter Femme</h5>
            <p class="card-text">Enregistrez les informations des femmes bénéficiaires.</p>
            <a href="#" class="btn btn-outline-primary">Ajouter</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-4">
        <div class="card shadow border-0">
          <div class="card-body">
            <h5 class="card-title text-success">Liste des Femmes</h5>
            <p class="card-text">Consultez toutes les femmes enregistrées dans la base.</p>
            <a href="#" class="btn btn-outline-success">Voir Liste</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-4">
        <div class="card shadow border-0">
          <div class="card-body">
            <h5 class="card-title text-warning">Ajouter une Usine </h5>
            <p class="card-text">Ajouter des Usines fonctionnelle.</p>
            <a href="#" class="btn btn-outline-warning">Ajouter</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-4">
        <div class="card shadow border-0">
          <div class="card-body">
            <h5 class="card-title text-info">Liste des Usines</h5>
            <p class="card-text">Consultez toutes les Usines enrégistrées dans la base.</p>
            <a href="#" class="btn btn-outline-info">Voir Usine</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Image -->
  <div class="container text-center mb-5">
   
  </div>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 USIFEM-CI - Tous droits réservés</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>