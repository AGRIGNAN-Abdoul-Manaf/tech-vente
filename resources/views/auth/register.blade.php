<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechVente - Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #0b1a30; /* 1xbet dark blue */
            font-family: 'Roboto', 'Arial', sans-serif;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px 0;
        }
        .auth-container {
            width: 100%;
            max-width: 450px;
            padding: 15px;
        }
        .logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .logo h1 {
            font-weight: 900;
            font-size: 2.2rem;
            letter-spacing: 1px;
            margin: 0;
        }
        .logo .tech { color: #ffffff; }
        .logo .vente { color: #5aa406; }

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
        .form-control, .form-select {
            background-color: #051426;
            border: 1px solid #1e3557;
            color: #fff;
            padding: 12px;
            border-radius: 4px;
        }
        .form-control:focus, .form-select:focus {
            background-color: #051426;
            border-color: #5aa406;
            color: #fff;
            box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 8px rgba(90, 164, 6, 0.6);
        }
        .btn-betting {
            background-color: #1e88e5; /* 1xbet registration blue */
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
            background-color: #2b9eff;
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
            color: #1e88e5;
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
        <h4>Créer un compte</h4>

        @if ($errors->any())
            <div class="alert alert-danger p-2 mb-3 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Nom complet</label>
                <input type="text" name="name" class="form-control" placeholder="Entrez votre nom" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Entrez votre courriel" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Rôle</label>
                <select name="role" class="form-select" required>
                    <option value="vendeur" {{ old('role') == 'vendeur' ? 'selected' : '' }}>Vendeur (Caissier)</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Gérant)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="mb-4 form-check d-flex align-items-center">
                <input type="checkbox" class="form-check-input mt-0 me-2" id="terms" name="terms" required style="width: 18px; height: 18px; cursor: pointer;">
                <label class="form-check-label text-white small" for="terms" style="cursor: pointer;">
                    J'accepte les <a href="{{ route('terms') }}" target="_blank" style="color: #1e88e5; text-decoration: underline;">termes et conditions d'utilisation</a>.
                </label>
            </div>

            <button type="submit" class="btn btn-betting w-100">S'inscrire <i class="bi bi-person-plus"></i></button>
        </form>
    </div>

    <div class="auth-links mt-4">
        <a href="{{ route('login') }}">Déjà inscrit ? <strong>Se Connecter</strong></a>
    </div>
</div>

</body>
</html>