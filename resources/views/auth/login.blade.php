<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechVente - Connexion</title>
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
        .logo .vente { color: #5aa406; } /* 1xbet green */

        .auth-card {
            background-color: #152744;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }
        .auth-card h4 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 1.1rem;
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
            border-color: #5aa406;
            color: #fff;
            box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 8px rgba(90, 164, 6, 0.6);
        }
        .btn-betting {
            background-color: #5aa406;
            border: none;
            color: #fff;
            font-weight: 700;
            text-transform: uppercase;
            padding: 12px;
            border-radius: 4px;
            font-size: 1rem;
            transition: all 0.2s;
        }
        .btn-betting:hover {
            background-color: #6aca07;
            color: #fff;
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
            color: #5aa406;
        }
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            border-color: #dc3545;
            color: #ff6b7e;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="logo">
        <h1><span class="tech">TECH</span><span class="vente">VENTE</span></h1>
    </div>

    <div class="auth-card">
        <h4>Connexion</h4>

        @if ($errors->any())
            <div class="alert alert-danger p-2 mb-3 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Entrez votre email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('password.request') }}" style="color: #8da1bc; font-size: 0.85rem; text-decoration: none;">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="btn btn-betting w-100">Se Connecter <i class="bi bi-box-arrow-in-right"></i></button>
        </form>
    </div>

    <div class="auth-links mt-4">
        <a href="{{ route('register') }}">Pas encore de compte ? <strong>S'inscrire</strong></a>
    </div>
</div>

</body>
</html>