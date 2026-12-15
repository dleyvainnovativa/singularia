<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') · {{ setting('site_name', 'Singularia') }}</title>

    <script>try{var t=localStorage.getItem('singularia-theme');if(t)document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>

    <link rel="icon" href="{{ asset('singularia-web-assets/icons/favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    {{-- Bootstrap 5 (admin only; the public catalog stays bespoke to match the mockup) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    @vite(['resources/js/app.js'])
</head>
<body data-admin>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <img src="{{ asset('singularia-web-assets/brand/singularia-wordmark.png') }}" alt="{{ setting('site_name', 'Singularia') }}">
        </div>
        <nav class="admin-nav" aria-label="Navegación del panel">
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>
                <i class="fa-solid fa-gauge-high" aria-hidden="true"></i><span>Panel</span>
            </a>
            <a href="{{ route('admin.products.index') }}" @class(['active' => request()->routeIs('admin.products.*')])>
                <i class="fa-solid fa-palette" aria-hidden="true"></i><span>Productos</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" @class(['active' => request()->routeIs('admin.categories.*')])>
                <i class="fa-solid fa-layer-group" aria-hidden="true"></i><span>Categorías</span>
            </a>
            <a href="{{ route('admin.subcategories.index') }}" @class(['active' => request()->routeIs('admin.subcategories.*')])>
                <i class="fa-solid fa-tags" aria-hidden="true"></i><span>Subcategorías</span>
            </a>
            <a href="{{ route('admin.settings.edit') }}" @class(['active' => request()->routeIs('admin.settings.*')])>
                <i class="fa-solid fa-sliders" aria-hidden="true"></i><span>Contenido y ajustes</span>
            </a>
            <a href="{{ route('admin.account.edit') }}" @class(['active' => request()->routeIs('admin.account.*')])>
                <i class="fa-solid fa-user" aria-hidden="true"></i><span>Mi cuenta</span>
            </a>
        </nav>
        <div class="admin-sidebar-foot">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Ver sitio</a>
        </div>
    </aside>

    <div class="admin-main">
        <div class="admin-topbar">
            <h1>@yield('page-title', 'Panel')</h1>
            <div class="admin-user">
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Cambiar tema claro/oscuro">
                    <i class="fa-solid fa-moon" aria-hidden="true"></i><i class="fa-solid fa-sun" aria-hidden="true"></i>
                </button>
                <span class="d-none d-sm-inline">{{ auth()->user()?->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline btn btn-sm"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Salir</button>
                </form>
            </div>
        </div>

        <div class="admin-content">
            @if(session('status'))
                <span data-flash="{{ session('status') }}" data-flash-type="{{ session('status_type', 'success') }}" hidden></span>
                <div class="alert {{ session('status_type') === 'error' ? 'alert-danger' : '' }}">{{ session('status') }}</div>
            @endif

            @if($errors->any() && ! $errors->hasBag('updatePassword'))
                <div class="alert alert-danger">
                    <strong>Revisa los campos marcados.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
