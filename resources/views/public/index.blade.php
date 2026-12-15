@extends('layouts.public')

@section('main')
<main id="main" tabindex="-1">
    {{-- Hero --}}
    <section class="wrap hero" id="inicio" aria-labelledby="hero-title">
        <div class="hero-copy">
            <span class="eyebrow">{{ setting('hero_eyebrow', 'Arte y objetos de autor') }}</span>
            <h1 id="hero-title">{{ setting('hero_title', 'Lo cotidiano,') }}<br><em>{{ setting('hero_title_em', 'hecho singular.') }}</em></h1>
            <p>{{ setting('hero_text') }}</p>
            @if($categories->isNotEmpty())
                <a class="under" href="#{{ $categories->first()->slug }}">Explorar colección <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
            @endif
        </div>
        <div class="hero-visual">
            <picture>
                <source media="(max-width:760px)" srcset="{{ asset('singularia-web-assets/photos/hero-mobile.webp') }}">
                <img src="{{ asset('singularia-web-assets/photos/hero-desktop.webp') }}" alt="Composición artística de marca en tonos naturales y verdes" fetchpriority="high">
            </picture>
            <span class="hero-note">{{ setting('hero_note', 'Imagen conceptual de marca') }}</span>
        </div>
    </section>

    {{-- Catalog: one collection per active category --}}
    <div class="wrap catalog" id="catalog">
        @foreach($categories as $i => $category)
            @php $items = $category->activeProducts; @endphp
            <section class="collection" id="{{ $category->slug }}" aria-labelledby="title-{{ $category->slug }}">
                <div class="collection-head">
                    <div class="collection-title">
                        <span class="eyebrow">Colección {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2 id="title-{{ $category->slug }}">{{ $category->name }}</h2>
                    </div>
                    <span class="count" aria-live="polite">{{ $items->count() }} {{ $items->count() === 1 ? 'pieza' : 'piezas' }}</span>
                </div>
                @if($category->description)
                    <p class="collection-desc" style="color:var(--muted);margin:-9px 0 22px;font-size:15px">{{ $category->description }}</p>
                @endif

                @if($category->activeSubcategories->isNotEmpty())
                    <div class="subfilters" role="group" aria-label="Filtrar {{ $category->name }}">
                        <button type="button" data-filter="" aria-pressed="true">Todos</button>
                        @foreach($category->activeSubcategories as $sub)
                            <button type="button" data-filter="{{ $sub->name }}" aria-pressed="false">{{ $sub->name }}</button>
                        @endforeach
                    </div>
                @endif

                <div class="products">
                    @forelse($items as $product)
                        @include('public.partials.card', ['product' => $product])
                    @empty
                        <p style="color:var(--muted)">Próximamente nuevas piezas.</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>

    {{-- Studio / process --}}
    <section class="studio" id="taller">
        <picture>
            <source media="(max-width:760px)" srcset="{{ asset('singularia-web-assets/photos/studio-mobile.webp') }}">
            <img src="{{ asset('singularia-web-assets/photos/studio-desktop.webp') }}" alt="Imagen conceptual de un taller de creación artística" loading="lazy">
        </picture>
        <div class="studio-copy">
            <span class="eyebrow">{{ setting('studio_eyebrow', 'El proceso creativo') }}</span>
            <h2>{{ setting('studio_title', 'La belleza de lo hecho a mano.') }}</h2>
            <p>{{ setting('studio_p1') }}</p>
            <p>{{ setting('studio_p2') }}</p>
            <a href="#contacto" class="under">Conversemos <i class="fa-solid fa-arrow-right icon-diagonal" aria-hidden="true"></i></a>
        </div>
    </section>
</main>
@endsection
