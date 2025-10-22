<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard USIFEM-CI</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 100vh;
      background-color: #f97316; /* orange USIFEM */
    }
    .sidebar a {
      color: white;
      text-decoration: none;
    }
    .card {
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
  </style>
  @yield('css')
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar p-3">
      <h4 class="text-white mb-4">USIFEM-CI</h4>
      <ul class="nav flex-column">
        <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link text-white"><i class="bi bi-speedometer2"></i> Tableau de bord</a></li>
        <li class="nav-item"><a href="{{ route('usines.index') }}" class="nav-link text-white"> <i class="bi bi-building"></i> Usines </a></li>
<li class="nav-item"><a href="{{ route('femmes.index') }}" class="nav-link text-white"><i class="bi bi-person-lines-fill"></i> Bénéficiaires</a></li>
      
        <li class="nav-item">
          <a href="{{ route('usines.create') }}" class="nav-link text-white"><i class="bi bi-building"></i> Ajouter une Usine</a>
           <a href="{{ route('femmes.create') }}" class="nav-link text-white"><i class="bi bi-person-plus"></i> Ajouter une Femme</a>
        
        
          <form method="POST" action="{{ route('logout') }}" >
              @csrf
            <button type="submit" class="btn btn-success">Se deconnecter</button>

          </form>
        
        </li>
      </ul>
    </div>

    <!-- Main content   -->
     <div class="col-md-10 p-4">
        
        @yield('contenu')
    </div> 

    

  </div>
</div>

@yield('js')

</body>
</html>
