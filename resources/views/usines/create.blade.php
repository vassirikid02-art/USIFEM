@extends('layouts.master')

@section('css')
<style>
  body{
    
    /* Nouveau dégradé pour le fond */
    background: linear-gradient(90deg, #ff8c42 0%, #ffcc80 50%, #3a9d23 100%);
  }
  
</style>

@endsection

@section('contenu')

<style>
  /*
    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #2E8B57 0%, #3CB371 100%);
        font-family: "Poppins", Arial, sans-serif;
    }

    .form-container {
        background: rgba(255, 255, 255, 0.96);
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        width: 100%;
        max-width: 480px;
        text-align: center;
        animation: fadeIn 0.8s ease-in-out;
    }

    h2 {
        color: #2E8B57;
        margin-bottom: 25px;
        font-weight: 600;
    }

    .form-label {
        font-weight: 500;
        color: #333;
        display: block;
        text-align: left;
        margin-left: 10%;
    }

    .form-control, .form-select, textarea {
        width: 80%;
        margin: 0 auto 15px auto;
        border-radius: 10px;
        border: 1px solid #ccc;
        transition: 0.3s ease;
    }

    .form-control:focus, .form-select:focus, textarea:focus {
        border-color: #2E8B57;
        box-shadow: 0 0 6px rgba(46, 139, 87, 0.5);
    }

    .btn-success {
        background-color: #2E8B57;
        border: none;
        width: 50%;
        margin-top: 10px;
        border-radius: 8px;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .btn-success:hover {
        background-color: #256d47;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
  
    */

    
        /* Nouveau dégradé pour le fond */
        background: linear-gradient(90deg, #ff8c42 0%, #ffcc80 50%, #3a9d23 100%);
</style>

<!-- <div class="form-container"> --> 
<!--
<div class="row"> 
    <div class="col-md-8"> 
      
    </div>
</div> --> 

<div class="row">
  <div class="col-md-2"> </div>  
  <div  class="col-md-8"> 
    
    <h2>Ajouter une Usine</h2>

    @if ($errors->any())
        <div class="alert alert-danger text-start">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('usines.store') }}">
        @csrf

        <div class="mb-3">
            <label for="nom" class="form-label">Nom de l’usine <span style="color:red;">*</span></label>
            <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom') }}" required>
            @error('nom')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="localite" class="form-label">Localité <span style="color:red;">*</span></label>
            <input type="text" class="form-control @error('localite') is-invalid @enderror" id="localite" name="localite" value="{{ old('localite') }}" required>
            @error('localite')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="situation" class="form-label">Situation géographique</label>
            <input type="text" class="form-control" id="situation" name="situation" value="{{ old('situation') }}" placeholder="Ex: ABOBO PK18">
        </div>

        <div class="mb-3">
            <label for="superficie" class="form-label">Superficie</label>
            <input type="text" class="form-control" id="superficie" name="superficie" value="{{ old('superficie') }}" placeholder="Ex: 22 Hectares">
        </div>

        <div class="mb-3">
            <label for="statut_id" class="form-label">Statut <span style="color:red;">*</span></label>
            <select class="form-select" id="statut_id" name="statut_id" required>
                @foreach($statuts as $statut)
                    <option value="{{ $statut->id }}">{{ $statut->libelle }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="region_id" class="form-label">Région <span style="color:red;">*</span></label>
            <select class="form-select" id="region_id" name="region_id" required>
                @foreach($regions as $region)
                    <option value="{{ $region->id }}">{{ $region->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>

    </div>
</div>

@endsection
