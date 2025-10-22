<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter une Usine</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

 <style>
  /* 🌿 Corps de page */
  body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    font-family: 'Segoe UI', 'Roboto', sans-serif;
    background: linear-gradient(135deg, #d9f2e5, #bce3cc); /* Vert très doux */
    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* 🧾 Conteneur principal */
  .content {
    background-color: #ffffff;
    padding: 40px 35px;
    border-radius: 16px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
  }

  /* 🏷️ Titre */
  h2 {
    color: #2b7a5c;
    font-weight: 700;
    margin-bottom: 28px;
    font-size: 1.6rem;
    text-align: left;
  }

  /* 📄 Formulaire */
  form {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  label {
    font-weight: 600;
    color: #225c44;
    margin-bottom: 6px;
    font-size: 0.95rem;
  }

  /* 🧩 Champs */
  .form-control,
  .form-select {
    border-radius: 10px;
    padding: 10px 14px;
    border: 1px solid #c9e6d8;
    font-size: 0.95rem;
    transition: border-color 0.3s, box-shadow 0.3s;
    background-color: #f9fdfb;
  }

  .form-control:focus,
  .form-select:focus {
    border-color: #79c6a0;
    box-shadow: 0 0 8px rgba(121, 198, 160, 0.4);
    outline: none;
  }

  /* ✅ Bouton */
  .btn-success {
    background-color: #4caf8d;
    border: none;
    border-radius: 10px;
    padding: 12px;
    font-size: 1rem;
    font-weight: 600;
    transition: background-color 0.3s, transform 0.2s;
  }

  .btn-success:hover {
    background-color: #3f8f74;
    transform: translateY(-2px);
  }

  .btn-success:focus {
    box-shadow: 0 0 0 3px rgba(79, 185, 135, 0.4);
  }
</style>

</head>

<body>

  <div class="content">
    <h2>Ajouter une Usine</h2>

    <form>
      <div>
        <label for="nom" class="form-label">Nom de l’usine</label>
        <input type="text" class="form-control" id="nom" name="nom" required>
      </div>

      <div>
        <label for="localite" class="form-label">Localité</label>
        <input type="text" class="form-control" id="localite" name="localite" required>
      </div>

      <div>
        <label for="production" class="form-label">Type de production</label>
        <input type="text" class="form-control" id="production" name="production" placeholder="Ex: Riz, Manioc, Mangue" required>
      </div>

      <div>
        <label for="statut" class="form-label">Statut</label>
        <select class="form-select" id="statut" name="statut" required>
          <option value="">-- Sélectionnez un statut --</option>
          <option value="active">Active</option>
          <option value="en_construction">En construction</option>
          <option value="en_attente">En attente</option>
        </select>
      </div>

      <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
  </div>

</body>
</html>
