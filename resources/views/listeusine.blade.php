@extends('layouts.master')

@section('contenu')
  <h3>Liste des Usines</h3>
  <table class="table table-striped mt-3">
    <thead class="table-dark">
      <tr>
        <th>Id </th>
        <th>Nom </th>
        <th>Localité</th>
        <th>Region</th>
        <th>Statut</th>
        <th>Action</th>
       <!-- <th>Modifier</th>
        <th>Suprimer</th> -->
      </tr>
    </thead>
    <tbody>
      @isset($usines)
        @foreach( $usines as $usine)
          <tr>
            <td> {{ $usine->id }}</td>
            <td> {{ $usine->nom }}</td>
            <td> {{ $usine->localite }}</td>
            <td>{{ $usine->region->nom }}</td>
            <td>{{ $usine->statut->libelle }}</td>
            <td>
              <a href="{{ route('usines.show', ['id' => $usine->id]) }}" class="btn btn-sm btn-primary" title="Afficher le profil de l'usine">
                                Voir
              </a>

              <!-- Modifier -->
              <a href="{{ route('usines.edit', ['id' => $usine->id]) }}" class="btn btn-sm btn-success" title="Modifier l'usine">
                                Modifier
              </a>

              <!-- Suppression -->
              <form method="POST" action="{{ route('usines.destroy', ['id' => $usine->id]) }}"  style="display:inline">
                @csrf
                @method('DELETE')
                <input type="submit" class="btn btn-sm btn-danger" value="Supprimer" onclick="return confirm('voulez-vous vraiment supprimer cette usine ?')">
              </form>
            </td>
          </tr>
        @endforeach
      @endisset

      
      <!--
      <tr>
        <td>Usine de Diabo</td>
        <td>Diabo</td>
        <td>Riz local</td>
        <td><a href="" class="btn btn-sm btn-primary" title="Afficher le profil de l'usine">
                            Voir
              </a>
          </td>
      </tr>
      <tr>
        <td>Usine d’Odienné</td>
        <td>Odienné</td>
        <td>Riz</td>
        <td><a href="" class="btn btn-sm btn-primary" title="Afficher le profil de l'usine">
                            Voir
              </a>
          </td>
      </tr>
      <tr>
        <td>Usine de Sinematiali</td>
        <td>Sinématiali</td>
        <td>Mangue</td>
        <td><a href="" class="btn btn-sm btn-primary" title="Afficher le profil de l'usine">
                            Voir
              </a>
          </td> 
      </tr>
      <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
      <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
      <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
      <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>  -->  
    </tbody>
  </table>

  <a href="/localhost/usifem/public/dashboard" class="btn btn-secondary mt-3">⬅ Retour au Dashboard</a>

@endsection




