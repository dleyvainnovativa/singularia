<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Acceder · {{ setting('site_name', 'Singularia') }}</title>

    <script>try{var t=localStorage.getItem('singularia-theme');if(t)document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>

    <link rel="icon" href="{{ asset('singularia-web-assets/icons/favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @vite(['resources/js/app.js'])
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <img class="auth-logo" src="{{ asset('singularia-web-assets/brand/singularia-emblem.png') }}" alt="{{ setting('site_name', 'Singularia') }}">
        <h1>Panel de gestión</h1>
        <p class="auth-sub">Accede para administrar el catálogo.</p>

        @if(session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" data-loading>
            @csrf

            <div class="form-field @error('email') has-error @enderror">
                <label for="email">Correo</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-field @error('password') has-error @enderror">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <label class="check-row" style="margin:4px 0 2px">
                <input type="checkbox" name="remember" value="1"> <span>Mantener la sesión iniciada</span>
            </label>

            <button type="submit" class="btn"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Acceder</button>
        </form>
    </div>
</div>
</body>
</html>
