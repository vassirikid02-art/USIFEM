<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Menu Femmes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3 class="mb-4">Gestion des Femmes (Bénéficiaires)</h3>

  <div class="d-flex gap-3">
    <a href="{{ url('/femmes/create') }}" class="btn btn-success">➕ Ajouter une Femme</a>
    <a href="{{ url('/femmes/list') }}" class="btn btn-primary">📋 Lister les Femmes</a>
    <a href="{{ url('/femmes/edit') }}" class="btn btn-warning">✏ Modifier une Femme</a>
    <a href="{{ url('/femmes/delete') }}" class="btn btn-danger">🗑 Supprimer une Femme</a>
  </div>
</div>

</body>
</html>
  