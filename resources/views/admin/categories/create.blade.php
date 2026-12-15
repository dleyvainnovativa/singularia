@extends('layouts.admin')
@section('title', 'Nueva categoría')
@section('page-title', 'Nueva categoría')

@section('content')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline" style="margin-bottom:16px"><i class="fa-solid fa-arrow-left"></i> Volver</a>

    <form method="POST" action="{{ route('admin.categories.store') }}" data-loading>
        @csrf
        <div class="admin-card">
            @include('admin.categories._form')
        </div>
        <div class="form-actions">
            <button type="submit" class="btn"><i class="fa-solid fa-check"></i> Crear categoría</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
@endsection
