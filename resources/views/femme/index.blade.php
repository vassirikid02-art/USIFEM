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

    .content {
        background: rgba(255, 255, 255, 0.9);
        margin: 30px auto;
        padding: 20px;
        border-radius: 12px;
        width: 90%;
        max-width: 1200px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
</style>

<div class="content">
    <h3 class="text-center mb-4 text-uppercase">Liste des Femmes bénéficiaires</h3>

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
                <td> {{ $femme->prenoms}}</td>
                <td>{{ $femme->date_naissance }}</td>
                <td>{{ $femme->usine->nom }}</td>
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
            @else
                <tr>
                    <td colspan="5" class="text-center">Aucune bénéficiaire enregistrée pour le moment.</td>
                </tr>
            @endisset
        </tbody>
    </table>

    <a href="{{ url('/dashboard') }}" class="btn btn-secondary mt-3">⬅ Retour au Dashboard</a>
</div>
@endsection
