@extends('layouts.master')

@section('contenu')



<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12">
        <img src="{{ asset('img/img-usifem-2.jpg') }}" alt="" height='150px' class="img-fluid" >
    </div>
</div>

<div class="row">
            <div class="col-xl-5 col-lg-6 col-md-6">
                <!-- About Usine -->
                <div class="card mb-6">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-action-title mb-0">
                            <i class="bx bx-error text-body text-body me-2"></i> Informations générales
                        </h5>
                    </div>
                    <div class="card-body">

                    @isset($usine)
                        <!-- <small class="card-text text-uppercase text-muted small">Informations générales</small> -->
                        <ul class="list-unstyled my-3 py-1">
                            <li class="d-flex align-items-center mb-4">
                                <span class="fw-medium mx-2"><i class="bx bxs-circle me-2" style="font-size:0.5rem; color:#5A595D;"></i>Nom usine :</span> <span>  <b> {{ $usine->nom }}</b> (Usine {{ $usine->nom }} ) </span>
                            </li>
                            <li class="d-flex align-items-center mb-4">
                                <span class="fw-medium mx-2"><i class="bx bxs-circle me-2" style="font-size:0.5rem; color:#5A595D;"></i>Statut actuel :</span>
                                        <span class="text-success"><b> {{ $usine->statut->libelle }} </b></span>
                                                                                                                                                            </li>
                                                                                                                                        </ul>
                        <small class="card-text text-uppercase text-muted small">Localisation</small>
                        <ul class="list-unstyled my-3 py-1">
                            <li class="d-flex align-items-center mb-4">
                                <span class="fw-medium mx-2"><i class="bx bxs-circle me-2" style="font-size:0.5rem; color:#5A595D;">

                                </i>Localité :</span> <span><b> {{ $usine->localite }} </b></span>
                            </li>
                            <li class="d-flex align-items-center mb-4">
                                <span class="fw-medium mx-2"><i class="bx bxs-circle me-2" style="font-size:0.5rem; color:#5A595D;">

                                </i>Région :</span> <span><b> {{ $usine->region->nom }} </b></span>
                            </li>
                        </ul>

                    @endisset
                             
                    </div>
                </div>
                <!--/ About Usine -->
            </div>

            <!-- Detail List-->
            <div class="col-xl-7 col-lg-6 col-md-6">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-action-title mb-0">
                        <i class="bx bx-wrench text-body text-body me-2"></i> Femmes
                    </h5>
                </div>

                <!-- Equipements -->
                <div class="card mb-6">
                    <div class="table-responsive mb-4">
                        <table class="table datatable-project">
                            <thead class="border-top">
                                                
                            <th>ID</th>
                            <th>Nom </th>
                            <th>Prenoms</th>
                            <th>Âge</th>
                            <th>Action</th>
                            </thead>
                            <tbody>
                                
                        @isset($femmes)
                            @foreach( $femmes as $femme)
                            <tr>
                                <td> {{ $femme->id }}</td>
                                <td> {{ $femme->nom }}</td>
                                <td> {{ $femme->prenoms}}</td>
                                <td>{{ $femme->date_naissance }}</td>
                                        <td>
                                            <!-- Bouton Voir -->
                                            <a href="{{ route('femmes.show', $femme->id) }}" 
                                            class="btn btn-sm btn-primary" 
                                            title="Afficher les détails de la bénéficiaire">
                                                Voir
                                            </a>

                                            <!-- Bouton Modifier -->
                                            <a href="{{ route('femmes.edit', $femme->id) }}" 
                                            class="btn btn-sm btn-success" 
                                            title="Modifier les informations">
                                                Modifier
                                            </a>

                                            <!-- Bouton Supprimer -->

                                            <form action="{{ route('femmes.destroy', $femme->id) }}" method="POST" style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                                <input type="submit" class="btn btn-sm btn-danger" value="Supprimer"
                                                    onclick="return confirm('Voulez-vous vraiment supprimer cette bénéficiaire ?')">
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                        
                            @endisset
                            </tbody>
                                                                                                                          </tbody>
                        </table>
                    </div>
                </div>
                <!--/ Equipements -->


                <!-- Difficultes rencontrees -->
                <div class="card mb-6" style="margin-top: 15px;">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-action-title mb-0">
                            <i class="bx bx-error text-body text-body me-2"></i> Difficultés rencontrées
                        </h5>
                    </div>
                    <div class="table-responsive mb-4">
                        <table class="table datatable-project">
                            <thead class="border-top">
                                <tr>
                                    <th>N°</th>
                                    <th>Désignation</th>
                                </tr>
                            </thead>
                            <tbody>
                                                                                                                                                            </tbody>
                        </table>
                    </div>
                </div>
                <!--/ Difficultes rencontrees -->

            </div>
            <!-- /. Detail List -->

        </div>

@endsection