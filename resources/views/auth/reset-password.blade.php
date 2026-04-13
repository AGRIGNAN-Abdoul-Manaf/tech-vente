<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialiser le mot de passe</title>
</head>
<body>
    <h2>Réinitialiser le mot de passe</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label>Email :</label>
            <input type="email" name="email" value="{{ $email ?? old('email') }}" required>
        </div>
        <div>
            <label>Nouveau mot de passe :</label>
            <input type="password" name="password" required>
        </div>
        <div>
            <label>Confirmer le mot de passe :</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <button type="submit">Réinitialiser le mot de passe</button>
    </form>
</body>
</html>