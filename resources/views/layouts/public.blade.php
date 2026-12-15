<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', setting('site_name', 'Singularia') . ' — Donde el arte toma forma')</title>

    {{-- Set the saved theme before paint to avoid a flash --}}
    <script>try{var t=localStorage.getItem('singularia-theme');if(t)document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>

    <link rel="icon" href="{{ asset('singularia-web-assets/icons/favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('singularia-web-assets/icons/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('singularia-web-assets/icons/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @vite(['resources/js/app.js'])
</head>
<body>
<a class="skip" href="#main">Saltar al contenido</a>
<div class="top">{{ setting('top_bar_text', 'ARTE Y OBJETOS DE AUTOR · HECHO EN MÉXICO') }}</div>

<header class="header" id="header">
    <div class="wrap nav">
        <button class="icon-btn menu" id="menu" aria-label="Abrir menú" aria-controls="drawer" aria-expanded="false">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
        <a class="logo" href="#inicio" aria-label="{{ setting('site_name', 'Singularia') }}, inicio">
            <img src="{{ asset('singularia-web-assets/brand/singularia-wordmark.png') }}" alt="{{ setting('site_name', 'Singularia') }}" width="1394" height="260" style="height:auto">
        </a>
        <nav class="links" aria-label="Categorías">
            <a data-section="inicio" href="#inicio">Inicio</a>
            @foreach($categories as $c)
                <a data-section="{{ $c->slug }}" href="#{{ $c->slug }}">{{ $c->name }}</a>
            @endforeach
        </nav>
        <div class="nav-actions">
            <button class="theme-toggle" type="button" data-theme-toggle aria-label="Cambiar tema claro/oscuro">
                <i class="fa-solid fa-moon" aria-hidden="true"></i><i class="fa-solid fa-sun" aria-hidden="true"></i>
            </button>
            <a class="contact-link" href="{{ wa_link('¡Hola, Singularia! Me gustaría conocer más sobre sus piezas.') }}" @if(setting('wa_number')) target="_blank" rel="noopener noreferrer" @endif aria-label="Contacto por WhatsApp">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span>Contacto</span>
            </a>
        </div>
    </div>
    <nav class="categorybar" aria-label="Categorías del catálogo">
        @foreach($categories as $c)
            <a data-section="{{ $c->slug }}" href="#{{ $c->slug }}">{{ $c->name }}</a>
        @endforeach
    </nav>
</header>

<aside class="drawer" id="drawer" role="dialog" aria-modal="true" aria-label="Menú móvil" inert>
    <div class="drawer-head">
        <img class="logo" src="{{ asset('singularia-web-assets/brand/singularia-wordmark.png') }}" alt="{{ setting('site_name', 'Singularia') }}">
        <div class="nav-actions">
            <button class="theme-toggle" type="button" data-theme-toggle aria-label="Cambiar tema claro/oscuro">
                <i class="fa-solid fa-moon" aria-hidden="true"></i><i class="fa-solid fa-sun" aria-hidden="true"></i>
            </button>
            <button class="icon-btn" id="close-menu" aria-label="Cerrar menú"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
    </div>
    <nav class="drawer-nav" aria-label="Navegación móvil">
        <a data-section="inicio" href="#inicio">Inicio<i class="fa-solid fa-arrow-right icon-diagonal" aria-hidden="true"></i></a>
        @foreach($categories as $c)
            <a data-section="{{ $c->slug }}" href="#{{ $c->slug }}">{{ $c->name }}<i class="fa-solid fa-arrow-right icon-diagonal" aria-hidden="true"></i></a>
        @endforeach
        <a data-section="taller" href="#taller">El taller<i class="fa-solid fa-arrow-right icon-diagonal" aria-hidden="true"></i></a>
        <a data-section="contacto" href="#contacto">Contacto<i class="fa-solid fa-arrow-right icon-diagonal" aria-hidden="true"></i></a>
    </nav>
    <div class="drawer-footer">
        <p class="drawer-slogan">{{ setting('footer_tagline', 'Donde el arte toma forma.') }}</p>
        <small>Pedidos y consultas</small>
        <a class="drawer-contact" href="{{ wa_link('¡Hola, Singularia! Me gustaría conocer más sobre sus piezas.') }}" @if(setting('wa_number')) target="_blank" rel="noopener noreferrer" @endif>
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Atención por WhatsApp
        </a>
        @include('public.partials.social')
    </div>
</aside>

@yield('main')

<footer class="footer" id="contacto">
    <div class="wrap">
        <div class="footgrid">
            <div>
                <img class="footlogo" src="{{ asset('singularia-web-assets/brand/singularia-full-logo.png') }}" alt="{{ setting('site_name', 'Singularia') }} — {{ setting('footer_tagline', 'Donde el arte toma forma.') }}" loading="lazy">
            </div>
            <div>
                <small>Explorar</small>
                @foreach($categories as $c)
                    <a href="#{{ $c->slug }}">{{ $c->name }}</a>
                @endforeach
            </div>
            <div>
                <small>Pedidos y consultas</small>
                <p>{{ setting('footer_orders_text') }}</p>
                <a href="{{ wa_link('¡Hola, Singularia! Me gustaría conocer más sobre sus piezas.') }}" @if(setting('wa_number')) target="_blank" rel="noopener noreferrer" @endif>
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Escríbenos <i class="fa-solid fa-arrow-right icon-diagonal" aria-hidden="true"></i>
                </a>
                @include('public.partials.social')
            </div>
        </div>
        <div class="copyright">© {{ date('Y') }} {{ setting('copyright_text', 'Singularia') }}</div>
    </div>
</footer>

{{-- Product detail dialog (body is built client-side from the data island) --}}
<dialog class="product-dialog" id="product-dialog" aria-labelledby="product-title">
    <div class="dialog-shell">
        <div class="dialog-head">
            <small id="product-category">Catálogo</small>
            <button class="icon-btn" id="close-product" aria-label="Cerrar detalles" autofocus><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <div class="dialog-body" id="dialog-body"></div>
        <div class="dialog-actions">
            <button class="btn" id="order"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span id="order-label">Pedir por WhatsApp</span></button>
            <p class="dialog-note">Consulta disponibilidad y entrega. No se realiza ningún cobro en el sitio.</p>
        </div>
    </div>
</dialog>

@php
    $waNumber = preg_replace('/\D+/', '', (string) setting('wa_number', ''));
@endphp

<script>
    window.__SINGULARIA__ = {
        waNumber: {{ \Illuminate\Support\Js::from($waNumber) }},
        products: {{ \Illuminate\Support\Js::from($productsForJs) }}
    };
</script>
</body>
</html>