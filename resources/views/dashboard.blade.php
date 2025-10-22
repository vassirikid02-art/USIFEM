@extends('layouts.master')

@section('contenu')

 <!-- Main content -->
     <div class="col-md-10 p-4">
        
        

      <h3>Tableau de bord – USIFEM-CI</h3>

      <div class="row mt-4">
        <div class="col-md-4">
          <div class="card p-3">
            <h5><i class="bi bi-buildings"></i> Total Usines</h5>
            <p class="fs-4">10</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card p-3">
            <h5><i class="bi bi-people"></i> Femmes formées</h5>
            <p class="fs-4">3 200</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card p-3">
            <h5><i class="bi bi-box-seam"></i> Produits transformés</h5>
            <p class="fs-4">Riz, Manioc, Mangue</p>
          </div>
        </div>
      </div>

      <div class="mt-5">
        <h5>Liste des usines pilotes</h5>
        <table class="table table-striped mt-3">
          <thead class="table-orange">
            <tr>
              <th>Localité</th>
              <th>Statut</th>
              <th>Production</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Abengourou</td>
              <td><span class="badge bg-success">Active</span></td>
              <td>Riz</td>
            </tr>
            <tr>
              <td>Diabo</td>
              <td><span class="badge bg-success">Active</span></td>
              <td>Riz local</td>
            </tr>
            <tr>
              <td>Odienné</td>
              <td><span class="badge bg-warning text-dark">En construction</span></td>
              <td>Riz</td>
            </tr>
            <tr>
              <td>Kouassi Kouassikro</td>
              <td><span class="badge bg-secondary">En attente</span></td>
              <td>Manioc</td>
            </tr>
          </tbody>
        </table>
      </div>

    
    </div> 

    

  </div>
</div>

<a href="{{ route('usines.create') }}" class="nav-link text-white"><i class="bi bi-building"></i> Ajouter une Usine</a>

<a href="{{ route('femmes.create') }}" class="nav-link text-white"><i class="bi bi-person-plus"></i> Ajouter une Femme</a>


</body>

@endsection
