@extends('layouts.admin')
@section('title', 'Nuevo producto')
@section('page-title', 'Nuevo producto')

@section('content')
    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline" style="margin-bottom:16px"><i class="fa-solid fa-arrow-left"></i> Volver</a>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" data-loading>
        @csrf
        <div class="admin-card">
            @include('admin.products._form')
        </div>

        <div class="admin-card">
            <h2>Fotos</h2>
            <p class="card-sub">Puedes subir varias. La primera será la foto principal (podrás cambiarla después).</p>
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
            <button type="submit" class="btn"><i class="fa-solid fa-check"></i> Crear producto</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
@endsection
