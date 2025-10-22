@extends('layouts.master')
  
@section('contenu')
<style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;

            /* Dégradé drapeau ivoirien */
            background: linear-gradient(90deg, #f77f00 0%, #ffffff 50%, #009739 100%);
        }

        /* Pour rendre le contenu lisible avec fond blanc semi-transparent */
        .content {
            background: rgba(255, 255, 255, 0.85);
            margin: 30px auto;
            padding: 20px;
            border-radius: 12px;
            width: 90%;
            max-width: 1200px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        } 
    </style>
</head>
<body>
    <div class="content">
        @yield('content')
    </div>
</body>
<h3>Liste des Femmes bénéficiaires</h3>
  <table class="table table-striped mt-3">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nom </th>
        <th>Prenoms</th>
        <th>Âge</th>
        <th>usine</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

    @isset($femmes)
        @foreach( $femmes as $femme)
          <tr>
            <td> {{ $femme->id }}</td>
            <td> {{ $femme->nom }}</td>
            <td> {{ $femme->prenom}}</td>
            <td>{{ $femme->date_naissance }}</td>
            <td>{{ $femme->usine->nom }}</td>
            <td>
              <a href="{{ route('femmes.show', ['id' => $femme->id]) }}" class="btn btn-sm btn-primary" title="Afficher le profil de la femme">
                                Voir
              </a>
              <!-- Modifier -->
              <a href="{{ route('femmes.edit', ['id' => $femme->id]) }}" class="btn btn-sm btn-success" title="Modifier l'usine">
                                Modifier
              </a>

              <!-- Suppression -->
              <form method="POST" action="{{ route('femmes.destroy', ['id' => $femme->id]) }}"  style="display:inline">
                @csrf
                @method('DELETE')
                <input type="submit" class="btn btn-sm btn-danger" value="Supprimer" onclick="return confirm('voulez-vous vraiment supprimer cette femme ?')">
              </form>
      <tr>

       <!-- <td>Awa Koné</td>
        <td>32</td>
        <td>Transformation du Manioc</td>
      </tr>
      <tr>
        <td>Mariame Traoré</td>
        <td>28</td>
        <td>Production de Riz</td>
      </tr>
      <tr>
        <td>Fanta Coulibaly</td>
        <td>40</td>
        <td>Transformation de Mangue</td>
      </tr>
      <tr>
        <td>Kouamé Emmanuella </td>
        <td>25</td>
        <td>Transformation du Manioc</td>
      </tr>
      <tr>
        <td>Diomande Kamissa</td>
        <td>30</td>
        <td>Transformation de Riz</td>
      </tr>
      <tr>
        <td>
          
        </td>
    </tr-->

    </tbody>
  </table>

  <a href="localhost/usifem/public/dashboard" class="btn btn-secondary mt-3">⬅ Retour au Dashboard</a>


@endsection
  
 