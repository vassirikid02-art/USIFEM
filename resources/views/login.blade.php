<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion USIFEM-CI</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: linear-gradient(to right, #ff6600, #ff7f32);
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}
.container {
  width: 100%;
  max-width: 400px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 0 20px rgba(0,0,0,0.15);
  text-align: center;
  padding: 40px 30px;
  box-sizing: border-box;
}
.input-group {
  position: relative;
  margin: 15px 0;
}
.input-group input {
  width: 100%;
  /*padding: 12px 40px 12px 15px; */
  padding: 12px 10px 12px 1px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 14px;
  box-sizing: border-box;
}
.input-group i {
  position: absolute;
  right: 12px;
  top: 12px;
  color: #ff6600;
}
button {
  background-color: #ff6600;
  color: #fff;
  border: none;
  padding: 12px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
  width: 100%;
  margin-top: 15px;
}
</style>
</head>
<body>
  <div class="container">
    <h2>Connexion 1111</h2>
    <div class="input-group">
      <input type="email" placeholder="Adresse email">
      <i>📧</i>
    </div>
    <div class="input-group">
      <input type="password" placeholder="Mot de passe">
      <i>🔒</i>
    </div>
    <button>Se connecter</button>
  </div>
</body>
</html>
