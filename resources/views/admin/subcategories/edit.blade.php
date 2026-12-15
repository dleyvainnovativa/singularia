@extends('layouts.admin')
@section('title', 'Editar subcategoría')
@section('page-title', 'Editar: ' . $subcategory->name)

@section('content')
    <a href="{{ route('admin.subcategories.index') }}" class="btn btn-sm btn-outline" style="margin-bottom:16px"><i class="fa-solid fa-arrow-left"></i> Volver</a>

    <form method="POST" action="{{ route('admin.subcategories.update', $subcategory) }}" data-loading>
        @csrf @method('PUT')
        <div class="admin-card">
            @include('admin.subcategories._form')
        </div>
        <div class="form-actions">
            <button type="submit" class="btn"><i class="fa-solid fa-check"></i> Guardar cambios</button>
            <a href="{{ route('admin.subcategories.index') }}" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
@endsection
