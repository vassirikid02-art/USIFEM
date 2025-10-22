<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - USIFEM-CI</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ff6600, #ff7f32);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            text-align: center;
        }

        .logo {
            font-size: 40px;
            color: #ff6600;
            margin-bottom: 10px;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .input-group {
            position: relative;
            margin: 15px 0;
        }

        .input-group input {
            width: 100%;
            /* padding: 12px 40px 12px 12px; */
            padding: 12px 10px 12px 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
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
            transition: background 0.3s;
        }

        button:hover {
            background-color: #ff7f32;
        }

        .link { 
            margin-top: 15px;
            display: block;
        }

        .link a {
            text-decoration: none;
            color: #ff6600;
            font-weight: bold;
        }

        .link a:hover {
            color: #333;
        }

        .alert {
            margin: 10px 0;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
        }

        .alert-error {
            background: #ffe6e6;
            color: #cc0000;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-user-circle"></i>
        </div>
        <h2>Connexion</h2>

        {{-- Formulaire de connexion --}} 
        <form method="POST" action="{{ route('login') }}"> 
        <!-- {{-- <form method="GET" action="{{ route('dashboard') }}">  --}} --> 
             @csrf
    
            <div class="input-group">
                <input type="email" name="email" placeholder="Adresse email" required>
                <i class="fas fa-envelope"></i>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Mot de passe" required>
                <i class="fas fa-lock"></i>
            </div>
            <button type="submit">Se connecter</button>
        </form>

        {{-- Lien vers le dashboard--}}
        <!-- 
        <div class="link">
            <a href="">← Retour à dashboard</a>
        </div>  --> 
    </div>
</body>
</html>

