@extends('layouts.master')

@section('css')
<style>
  body {
    /* Dégradé ivoirien doux */
    background: linear-gradient(90deg, #ff8c42 0%, #ffcc80 50%, #3a9d23 100%);
  }

  .form-container {
    background: rgba(255, 255, 255, 0.96);
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    width: 100%;
    max-width: 600px;
    margin: 60px auto;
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
  }

  .form-control, .form-select, textarea {
    width: 100%;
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

  .alert-danger {
    background-color: rgba(255, 0, 0, 0.1);
    color: #b30000;
    border: 1px solid #f00;
    padding: 10px;
    border-radius: 6px;
    text-align: left;
  }
</style>
@endsection

@section('contenu')
<div class="form-container">
  <h2>Ajouter une Femme</h2>

  @if ($errors->any())
      <div class="alert alert-danger">
          <ul class="mb-0">
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
  @endif

  <form method="POST" action="{{ route('femmes.store') }}">
      @csrf

      <div class="mb-3">
          <label for="nom" class="form-label">Nom <span style="color:red;">*</span></label>
          <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom') }}" required>
      </div>

      <div class="mb-3">
          <label for="prenoms" class="form-label">Prénom <span style="color:red;">*</span></label>
          <input type="text" class="form-control" id="prenoms" name="prenoms" value="{{ old('prenoms') }}" required>
      </div>

      <div class="mb-3">
          <label for="date_naissance" class="form-label">Date de naissance <span style="color:red;">*</span></label>
          <input type="date" class="form-control" id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}" required>
      </div>

      <div class="mb-3">
          <label for="contact" class="form-label">Téléphone <span style="color:red;">*</span></label>
          <input type="text" class="form-control" id="contact" name="contact" value="{{ old('contact') }}">
      </div>

      <div class="mb-3">
          <label for="fonction" class="form-label">Lieu d'habitation</label>
          <input type="text" class="form-control" id="fonction" name="fonction" value="{{ old('fonction') }}">
      </div>

      <div class="mb-3">
          <label for="situation_matrimoniale" class="form-label">Situation matrimoniale</label>
          <select name="situation_matrimoniale" id="situation_matrimoniale" class="form-select">
              <option value="">Choisir</option>
              <option value="CELIBATAIRE">CÉLIBATAIRE</option>
              <option value="MARIE">MARIÉE</option>
          </select>
      </div>

      <div class="mb-3">
          <label for="usine_id" class="form-label">Usine</label>
          <select name="usine_id" id="usine_id" class="form-select">
              <option value="">Choisir une usine</option>
              @isset($usines)
                  @foreach($usines as $usine)
                      <option value="{{ $usine->id }}">{{ $usine->nom }}</option>
                  @endforeach
              @endisset
          </select>
      </div>

      <button type="submit" class="btn btn-success">Valider</button>
  </form>
</div>
@endsection
