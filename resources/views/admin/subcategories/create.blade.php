@extends('layouts.admin')
@section('title', 'Nueva subcategoría')
@section('page-title', 'Nueva subcategoría')

@section('content')
    <a href="{{ route('admin.subcategories.index') }}" class="btn btn-sm btn-outline" style="margin-bottom:16px"><i class="fa-solid fa-arrow-left"></i> Volver</a>

    <form method="POST" action="{{ route('admin.subcategories.store') }}" data-loading>
        @csrf
        <div class="admin-card">
            @include('admin.subcategories._form')
        </div>
        <div class="form-actions">
            <button type="submit" class="btn"><i class="fa-solid fa-check"></i> Crear subcategoría</button>
            <a href="{{ route('admin.subcategories.index') }}" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
@endsection
