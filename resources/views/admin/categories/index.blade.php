@extends('layouts.admin')
@section('title', 'Categorías')
@section('page-title', 'Categorías')

@section('content')
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center" style="margin-bottom:16px">
            <p class="card-sub" style="margin:0">Cada categoría es una “colección” en el sitio. El orden define cómo aparecen.</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-sm"><i class="fa-solid fa-plus"></i> Nueva categoría</a>
        </div>

        @if($categories->isEmpty())
            <div class="empty"><i class="fa-solid fa-layer-group"></i>No hay categorías todavía.</div>
        @else
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Orden</th><th>Nombre</th><th>Productos</th><th>Subcategorías</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>{{ $category->position }}</td>
                                <td>
                                    <strong>{{ $category->name }}</strong>
                                    @if($category->description)<div style="color:var(--muted);font-size:12px;max-width:380px">{{ \Illuminate\Support\Str::limit($category->description, 70) }}</div>@endif
                                </td>
                                <td>{{ $category->products_count }}</td>
                                <td>{{ $category->subcategories_count }}</td>
                                <td><span class="badge-pill {{ $category->is_active ? 'badge-on' : 'badge-off' }}">{{ $category->is_active ? 'Visible' : 'Oculta' }}</span></td>
                                <td class="row-actions">
                                    <a class="btn-icon" href="{{ route('admin.categories.edit', $category) }}" aria-label="Editar"><i class="fa-solid fa-pen"></i></a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="¿Eliminar la categoría «{{ $category->name }}»?">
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
