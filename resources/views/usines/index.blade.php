@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Liste des Usines</h3>
    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>Localité</th>
                <th>Statut</th>
                <th>Production</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usines as $usine)
            <tr>
                <td>{{ $usine['localite'] }}</td>
                <td>
                    @if($usine['statut'] === 'Active')
                        <span class="badge bg-success">Active</span>
                    @elseif($usine['statut'] === 'En construction')
                        <span class="badge bg-warning text-dark">En construction</span>
                    @else
                        <span class="badge bg-secondary">En attente</span>
                    @endif
                </td>
                <td>{{ $usine['production'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
