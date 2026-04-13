<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechVente - Mot de passe oublié</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #0b1a30; /* 1xbet dark blue */
            font-family: 'Roboto', 'Arial', sans-serif;
            color: #ffffff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .auth-container {
            width: 100%;
            max-width: 400px;
            padding: 15px;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h1 {
            font-weight: 900;
            font-size: 2.2rem;
            letter-spacing: 1px;
            margin: 0;
        }
        .logo .tech { color: #ffffff; }
        .logo .vente { color: #fbbc05; } /* Yellow accent for warning/recovery */

        .auth-card {
            background-color: #152744;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }
        .auth-card h4 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 15px;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 1.1rem;
        }
        .auth-card p {
            color: #8da1bc;
            font-size: 0.85rem;
            text-align: center;
            margin-bottom: 25px;
        }
        .form-label {
            color: #8da1bc;
            font-size: 0.85rem;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .form-control {
            background-color: #051426;
            border: 1px solid #1e3557;
            color: #fff;
            padding: 12px;
            border-radius: 4px;
        }
        .form-control:focus {
            background-color: #051426;
            border-color: #fbbc05;
            color: #fff;
            box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 8px rgba(251, 188, 5, 0.6);
        }
        .btn-betting {
            background-color: #fbbc05; /* Recovery yellow */
            border: none;
            color: #000; /* Contrast text */
            font-weight: 700;
            text-transform: uppercase;
            padding: 12px;
            border-radius: 4px;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .btn-betting:hover {
            background-color: #ffc933;
            color: #000;
        }
        .auth-links {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
        }
        .auth-links a {
            color: #8da1bc;
            text-decoration: none;
            transition: 0.2s;
        }
        .auth-links a:hover {
            color: #fbbc05;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="logo">
        <h1><span class="tech">TECH</span><span class="vente">VENTE</span></h1>
    </div>

    <div class="auth-card">
        <h4>Récupération</h4>
        <p>Recevez un lien pour changer votre de passe.</p>

        @if (session('status'))
            <div class="alert alert-success p-2 small text-center" style="background-color: rgba(90, 164, 6, 0.1); color: #5aa406; border-color: #5aa406;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            
            <div class="mb-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Entrez le courriel de votre compte" required autofocus>
            </div>

            <button type="submit" class="btn btn-betting w-100">Envoyer le lien <i class="bi bi-envelope"></i></button>
        </form>
    </div>

    <div class="auth-links mt-4">
        <a href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> Retour à la connexion</a>
    </div>
</div>

</body>
</html>