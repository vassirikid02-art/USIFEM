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

  <h3>Liste des Usines</h3>
  <table class="table table-striped mt-3">
    <thead class="table-dark">
      <tr>
        <th>Nom</th>
        <th>Localité</th>
        <th>Production</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Usine d’Abengourou</td>
        <td>Abengourou</td>
        <td>Riz</td>
        <td><a href="" class="btn btn-sm btn-primary" title="Afficher le profil de l'usine">
                            Voir
              </a>
          </td>
      </tr>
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
      </tr>
    </tbody>
  </table>

  <a href="/localhost/usifem/public/dashboard" class="btn btn-secondary mt-3">⬅ Retour au Dashboard</a>

@endsection