@extends('layouts.admin')
@section('title', 'Contenido y ajustes')
@section('page-title', 'Contenido y ajustes')

@php $val = fn ($k, $d = '') => old($k, $settings[$k] ?? $d); @endphp

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" data-loading>
        @csrf @method('PUT')

        {{-- Contact & social --}}
        <div class="admin-card">
            <h2>Contacto y redes</h2>
            <p class="card-sub">El número de WhatsApp es el que recibe los pedidos del sitio.</p>
            <div class="form-grid">
                <div class="form-field @error('wa_number') has-error @enderror">
                    <label for="wa_number">WhatsApp (con lada de país)</label>
                    <input id="wa_number" type="text" name="wa_number" value="{{ $val('wa_number') }}" placeholder="521234567890" inputmode="numeric">
                    <span class="hint">Lada de país + número. México: 52 seguido de 10 dígitos. Se guardan solo los dígitos.</span>
                    @error('wa_number')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-field @error('instagram_url') has-error @enderror">
                    <label for="instagram_url">Instagram (URL)</label>
                    <input id="instagram_url" type="url" name="instagram_url" value="{{ $val('instagram_url') }}" placeholder="https://instagram.com/…">
                    @error('instagram_url')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-field @error('facebook_url') has-error @enderror">
                    <label for="facebook_url">Facebook (URL)</label>
                    <input id="facebook_url" type="url" name="facebook_url" value="{{ $val('facebook_url') }}" placeholder="https://facebook.com/…">
                    @error('facebook_url')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- General --}}
        <div class="admin-card">
            <h2>General</h2>
            <div class="form-grid">
                <div class="form-field @error('site_name') has-error @enderror">
                    <label for="site_name">Nombre del sitio *</label>
                    <input id="site_name" type="text" name="site_name" value="{{ $val('site_name', 'Singularia') }}" required maxlength="120">
                    @error('site_name')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-field @error('top_bar_text') has-error @enderror">
                    <label for="top_bar_text">Barra superior</label>
                    <input id="top_bar_text" type="text" name="top_bar_text" value="{{ $val('top_bar_text') }}" maxlength="255">
                </div>
            </div>
        </div>

        {{-- Hero --}}
        <div class="admin-card">
            <h2>Portada (hero)</h2>
            <div class="form-grid">
                <div class="form-field">
                    <label for="hero_eyebrow">Etiqueta superior</label>
                    <input id="hero_eyebrow" type="text" name="hero_eyebrow" value="{{ $val('hero_eyebrow') }}" maxlength="120">
                </div>
                <div class="form-field">
                    <label for="hero_note">Nota sobre la imagen</label>
                    <input id="hero_note" type="text" name="hero_note" value="{{ $val('hero_note') }}" maxlength="160">
                </div>
                <div class="form-field">
                    <label for="hero_title">Título (línea 1)</label>
                    <input id="hero_title" type="text" name="hero_title" value="{{ $val('hero_title') }}" maxlength="160">
                </div>
                <div class="form-field">
                    <label for="hero_title_em">Título (línea 2, en cursiva)</label>
                    <input id="hero_title_em" type="text" name="hero_title_em" value="{{ $val('hero_title_em') }}" maxlength="160">
                </div>
                <div class="form-field col-span-2">
                    <label for="hero_text">Párrafo</label>
                    <textarea id="hero_text" name="hero_text" maxlength="500">{{ $val('hero_text') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Studio --}}
        <div class="admin-card">
            <h2>Sección “El taller”</h2>
            <div class="form-grid">
                <div class="form-field">
                    <label for="studio_eyebrow">Etiqueta superior</label>
                    <input id="studio_eyebrow" type="text" name="studio_eyebrow" value="{{ $val('studio_eyebrow') }}" maxlength="120">
                </div>
                <div class="form-field">
                    <label for="studio_title">Título</label>
                    <input id="studio_title" type="text" name="studio_title" value="{{ $val('studio_title') }}" maxlength="200">
                </div>
                <div class="form-field col-span-2">
                    <label for="studio_p1">Párrafo 1</label>
                    <textarea id="studio_p1" name="studio_p1" maxlength="600">{{ $val('studio_p1') }}</textarea>
                </div>
                <div class="form-field col-span-2">
                    <label for="studio_p2">Párrafo 2</label>
                    <textarea id="studio_p2" name="studio_p2" maxlength="600">{{ $val('studio_p2') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="admin-card">
            <h2>Pie de página</h2>
            <div class="form-grid">
                <div class="form-field">
                    <label for="footer_tagline">Lema</label>
                    <input id="footer_tagline" type="text" name="footer_tagline" value="{{ $val('footer_tagline') }}" maxlength="160">
                </div>
                <div class="form-field">
                    <label for="copyright_text">Texto de copyright (sin el año)</label>
                    <input id="copyright_text" type="text" name="copyright_text" value="{{ $val('copyright_text') }}" maxlength="255">
                    <span class="hint">El año actual se agrega automáticamente al inicio.</span>
                </div>
                <div class="form-field col-span-2">
                    <label for="footer_orders_text">Texto “Pedidos y consultas”</label>
                    <textarea id="footer_orders_text" name="footer_orders_text" maxlength="400">{{ $val('footer_orders_text') }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn"><i class="fa-solid fa-check"></i> Guardar</button>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-outline"><i class="fa-solid fa-arrow-up-right-from-square"></i> Ver sitio</a>
        </div>
    </form>
@endsection
