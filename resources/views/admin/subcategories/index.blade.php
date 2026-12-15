@extends('layouts.admin')
@section('title', 'Subcategorías')
@section('page-title', 'Subcategorías')

@section('content')
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center" style="margin-bottom:16px">
            <p class="card-sub" style="margin:0">Las subcategorías crean los filtros dentro de una colección (p. ej. Bolsas, Cosmetiqueras).</p>
            <a href="{{ route('admin.subcategories.create') }}" class="btn btn-sm"><i class="fa-solid fa-plus"></i> Nueva subcategoría</a>
        </div>

        @if($subcategories->isEmpty())
            <div class="empty"><i class="fa-solid fa-tags"></i>No hay subcategorías todavía.</div>
        @else
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Nombre</th><th>Categoría</th><th>Productos</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                        @foreach($subcategories as $subcategory)
                            <tr>
                                <td><strong>{{ $subcategory->name }}</strong></td>
                                <td>{{ $subcategory->category?->name }}</td>
                                <td>{{ $subcategory->products_count }}</td>
                                <td><span class="badge-pill {{ $subcategory->is_active ? 'badge-on' : 'badge-off' }}">{{ $subcategory->is_active ? 'Visible' : 'Oculta' }}</span></td>
                                <td class="row-actions">
                                    <a class="btn-icon" href="{{ route('admin.subcategories.edit', $subcategory) }}" aria-label="Editar"><i class="fa-solid fa-pen"></i></a>
                                    <form method="POST" action="{{ route('admin.subcategories.destroy', $subcategory) }}" data-confirm="¿Eliminar la subcategoría «{{ $subcategory->name }}»? Los productos quedarán sin subcategoría.">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-icon danger" aria-label="Eliminar"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
