{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion — FSO</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">

<div class="login-card">
    <div class="login-header">
        <div class="login-tag">FSO — Oujda</div>
        <div class="login-title">Gestion de Stage</div>
        <div class="login-sub">Faculté des Sciences d'Oujda</div>
    </div>

    <div class="login-body">
        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="field">
                <label class="field-label">Email</label>
                <input type="email" name="email" class="field-input {{ $errors->has('email') ? 'error' : '' }}"
                       value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="field-error">⚠ {{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label class="field-label">Mot de passe</label>
                <input type="password" name="password" class="field-input" placeholder="••••••••" required>
                
            </div>

            <div class="field-check">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Se souvenir de moi</label>
            </div>

            <button type="submit" class="btn btn-primary btn-full">🔑 Se connecter</button>
        </form>


    </div>
</div>

</body>
</html>
