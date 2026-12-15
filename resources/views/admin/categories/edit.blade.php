@extends('layouts.admin')
@section('title', 'Editar categoría')
@section('page-title', 'Editar: ' . $category->name)

@section('content')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline" style="margin-bottom:16px"><i class="fa-solid fa-arrow-left"></i> Volver</a>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" data-loading>
        @csrf @method('PUT')
        <div class="admin-card">
            @include('admin.categories._form')
        </div>
        <div class="form-actions">
            <button type="submit" class="btn"><i class="fa-solid fa-check"></i> Guardar cambios</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
@endsection
