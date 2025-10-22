<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire d'ajout de Femme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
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
<body>
    <div class="content">
        @yield('content')
    </div>
</body>

<body class="p-5">

<div class="container">
    <h2 class="mb-4">Ajouter une Femme</h2>

    <form>
        <div class="mb-3">
            <label for="nom" class="form-label">Nom :</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom :</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required>
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Âge :</label>
            <input type="number" class="form-control" id="age" name="age" required>
        </div>


        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone :</label>
            <input type="text" class="form-control" id="telephone" name="telephone">
        </div>

        <div class="mb-3">
            <label for="adresse" class="form-label">Adresse :</label>
            <input type="text" class="form-control" id="adresse" name="adresse">
        </div>

        <button type="submit" class="btn btn-primary">Valider</button>
    </form>
</div>

</body>
</html>



    
    