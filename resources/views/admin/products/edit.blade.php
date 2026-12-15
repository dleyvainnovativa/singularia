@extends('layouts.admin')
@section('title', 'Editar producto')
@section('page-title', 'Editar: ' . $product->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center" style="margin-bottom:16px">
        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline"><i class="fa-solid fa-arrow-left"></i> Volver</a>
        <span style="color:var(--muted);font-size:13px">{{ $product->ref }}</span>
    </div>

    {{-- Main fields + add-new-photos --}}
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" data-loading>
        @csrf @method('PUT')
        <div class="admin-card">
            @include('admin.products._form')
        </div>

        <div class="admin-card">
            <h2>Agregar fotos</h2>
            <p class="card-sub">Se añaden a las existentes.</p>
            <label class="dropzone" data-dropzone>
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-image-input="#new-preview" hidden>
                <span class="dropzone-inner">
                    <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
                    <span class="dropzone-text">Arrastra imágenes aquí o <strong>haz clic para elegir</strong></span>
                    <span class="dropzone-sub">JPG, PNG o WebP · máx. 4 MB c/u</span>
                </span>
            </label>
            <div id="new-preview" class="img-preview-stack"></div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn"><i class="fa-solid fa-check"></i> Guardar cambios</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Cancelar</a>
        </div>
    </form>

    {{-- Existing photos: each action is its own form (can't nest forms) --}}
    <div class="admin-card">
        <h2>Fotos actuales</h2>
        @if($product->images->isEmpty())
            <p class="card-sub" style="margin:0">Todavía no hay fotos. Súbelas con el campo de arriba.</p>
        @else
            <p class="card-sub">La foto con borde dorado es la principal (se muestra en la tarjeta del catálogo).</p>
            <div class="img-grid">
                @foreach($product->images->sortBy([['is_primary','desc'],['position','asc'],['id','asc']]) as $image)
                    <div class="img-cell {{ $image->is_primary ? 'is-primary' : '' }}">
                        <img src="{{ $image->url }}" alt="{{ $image->alt }}">
                        <div class="img-bar">
                            @if($image->is_primary)
                                <span class="badge-pill badge-on"><i class="fa-solid fa-star"></i> Principal</span>
                            @else
                                <form method="POST" action="{{ route('admin.products.images.primary', [$product, $image]) }}">
                                    @csrf @method('PUT')
                                    <button type="submit" class="btn-icon" aria-label="Hacer principal" title="Hacer principal"><i class="fa-regular fa-star"></i></button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" data-confirm="¿Eliminar esta foto?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon danger" aria-label="Eliminar foto"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
