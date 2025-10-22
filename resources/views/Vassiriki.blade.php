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

<div class="content">
    <h3>Liste des Femmes bénéficiaires</h3>
    <table class="table table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>Nom et Prénoms</th>
                <th>Âge</th>
                <th>Activité</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($femmes as $femme)
                <tr>
                    <td>{{ $femme->nom_complet }}</td>
                    <td>{{ $femme->age }}</td>
                    <td>{{ $femme->activite }}</td>
                    <td>
                        <!-- Voir -->
                        <a href="{{ route('femmes.show', $femme->id) }}" class="btn btn-sm btn-primary" title="Afficher le profil">
                            <i class="bi bi-eye"></i> Voir
                        </a>

                        <!-- Modifier -->
                        <a href="{{ route('femmes.edit', $femme->id) }}" class="btn btn-sm btn-success" title="Modifier">
                            <i class="bi bi-pencil"></i> Modifier
                        </a>

                        <!-- Supprimer -->
                        <form method="POST" action="{{ route('femmes.destroy', $femme->id) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette femme ?')">
                                <i class="bi bi-trash"></i> Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Aucune bénéficiaire enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">
        ⬅ Retour au Dashboard
    </a>
</div>
@endsection



//@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Liste des Bénéficiaires</h3>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Contact</th>
                <th>Activité</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Kouadio</td>
                <td>Awa</td>
                <td>0707070707</td>
                <td>Transformation de riz</td>
            </tr>
            <tr>
                <td>Koné</td>
                <td>Mariam</td>
                <td>0505050505</td>
                <td>Transformation de manioc</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection


















































































































