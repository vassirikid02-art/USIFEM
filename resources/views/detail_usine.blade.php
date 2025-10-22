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

                        <!-- <small class="card-text text-uppercase text-muted small">Informations générales</small> -->
                        <ul class="list-unstyled my-3 py-1">
                            <li class="d-flex align-items-center mb-4">
                                <span class="fw-medium mx-2"><i class="bx bxs-circle me-2" style="font-size:0.5rem; color:#5A595D;"></i>Désignation :</span> <span>  <b> Abengourou</b> (Usine Abengourou) </span>
                            </li>
                            <li class="d-flex align-items-center mb-4">
                                <span class="fw-medium mx-2"><i class="bx bxs-circle me-2" style="font-size:0.5rem; color:#5A595D;"></i>Statut actuel :</span>
                                                                                                <span class="text-success"><b>
                                                                                Opérationnelle
                                                                            </b></span>
                                                                                                                                                            </li>
                                                                                                                                        </ul>
                        <small class="card-text text-uppercase text-muted small">Localisation</small>
                        <ul class="list-unstyled my-3 py-1">
                            <li class="d-flex align-items-center mb-4">
                                <span class="fw-medium mx-2"><i class="bx bxs-circle me-2" style="font-size:0.5rem; color:#5A595D;"></i>Localité :</span>
                                <span><b> Abengourou </b></span>
                            </li>
                            <li class="d-flex align-items-center mb-4">
                                <span class="fw-medium mx-2"><i class="bx bxs-circle me-2" style="font-size:0.5rem; color:#5A595D;"></i>Région :</span> <span><b>Indénié-Djuablin</b></span>
                            </li>
                        </ul>
                                                <ul class="list-unstyled mb-0 mt-3 pt-1">
                                                                                                                                        </ul>
                    </div>
                </div>
                <!--/ About Usine -->
            </div>

            <!-- Detail List-->
            <div class="col-xl-7 col-lg-6 col-md-6">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-action-title mb-0">
                        <i class="bx bx-wrench text-body text-body me-2"></i> Équipements
                    </h5>
                </div>

                <!-- Equipements -->
                <div class="card mb-6">
                    <div class="table-responsive mb-4">
                        <table class="table datatable-project">
                            <thead class="border-top">
                                <tr>
                                    <th>N°</th>
                                    <th>Désignation</th>
                                    <th>Quantité</th>
                                    <!-- <th>Éditer</th>
                                    <th>Supprimer</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                                                                                                                <tr>
                                    <!-- N° -->
                                    <td>
                                                                                #1
                                                                            </td>
                                    <!-- Designation -->
                                    <td>
                                                                                Décortiqueuse
                                                                            </td>
                                    <!-- Quantite -->
                                    <td>
                                                                            </td>
                                </tr>
                                                                                                <tr>
                                    <!-- N° -->
                                    <td>
                                                                                #2
                                                                            </td>
                                    <!-- Designation -->
                                    <td>
                                                                                Presse à huile
                                                                            </td>
                                    <!-- Quantite -->
                                    <td>
                                                                            </td>
                                </tr>
                                                                                                <tr>
                                    <!-- N° -->
                                    <td>
                                                                                #3
                                                                            </td>
                                    <!-- Designation -->
                                    <td>
                                                                                Broyeuse
                                                                            </td>
                                    <!-- Quantite -->
                                    <td>
                                                                            </td>
                                </tr>
                                                                                                <tr>
                                    <!-- N° -->
                                    <td>
                                                                                #4
                                                                            </td>
                                    <!-- Designation -->
                                    <td>
                                                                                Tricycle 
                                                                            </td>
                                    <!-- Quantite -->
                                    <td>
                                                                            </td>
                                </tr>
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