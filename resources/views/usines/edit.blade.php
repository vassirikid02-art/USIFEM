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
<div class="container">
  <h2 class="mb-4">Ajouter une Usine</h2>

  
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@isset($usine)
  <form method="POST" action="{{ route('usines.update', ['id' => $usine->id]) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label for="nom" class="form-label">Nom de l’usine <span style="color:red;">*</span>:</label>
      <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ $usine->nom }}" required>
      
      @error('nom')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label for="localite" class="form-label">Localité <span style="color:red;">*</span> :</label>
      <input type="text" class="form-control @error('localite') is-invalid @enderror" id="localite" name="localite"  value="{{ $usine->localite }}" required>
    
      @error('localite')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
    </div> 

    <div class="mb-3">
      <label for="situation" class="form-label">Situation geographique:</label>
      <input type="text" class="form-control @error('situation') is-invalid @enderror" id="situation" name="situation" value="{{ $usine->situation }}" placeholder="Ex: ABOBO PK18" >
    
      @error('situation')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label for="superficie" class="form-label">superficie :</label>
      <input type="text" class="form-control @error('title') is-invalid @enderror" id="superficie" name="superficie" value="{{ $usine->superficie }}" placeholder="Ex: 22 HECTAR" >
    
      @error('superficie')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label for="statut_id" class="form-label">Statut <span style="color:red;">*</span> :</label>
      <select class="form-select @error('statut_id') is-invalid @enderror" id="statut_id" name="statut_id" required>
        @isset($statuts)
          @foreach($statuts as $statut)
            @if( $statut->id == $usine->statut_id )
                <option value="{{ $statut->id }}" selected> {{ $statut->libelle }}</option>
            @else
                <option value="{{ $statut->id }}"> {{ $statut->libelle }}</option>
            @endif
          @endforeach
        @endisset
      </select>
      
      @error('statut_id')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label for="region_id" class="form-label">Region <span style="color:red;">*</span> :</label>
      <select class="form-select @error('region_id') is-invalid @enderror" id="region_id" name="region_id" required>
        @isset($regions)
          @foreach($regions as $region)
            @if( $region->id == $usine->region_id)
                <option value="{{ $region->id }}" selected> {{ $region->nom }}</option>
            @else
                <option value="{{ $region->id }}"> {{ $region->nom }}</option>
            @endif
          @endforeach
        @endisset
      </select>
      
      @error('region_id')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Description :</label>
      <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description">  {{ $usine->description }}  </textarea>
      
      @error('description')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
    </div>

    <button type="submit" class="btn btn-success">Ajouter</button>
  </form>

@endisset
</div>

@endsection