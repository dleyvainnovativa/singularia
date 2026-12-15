@extends('layouts.admin')
@section('title', 'Panel')
@section('page-title', 'Panel')

@section('content')
    <div class="stat-grid">
        <div class="stat"><div class="stat-num">{{ $stats['products'] }}</div><div class="stat-label">Productos</div></div>
        <div class="stat"><div class="stat-num">{{ $stats['active'] }}</div><div class="stat-label">Activos / visibles</div></div>
        <div class="stat"><div class="stat-num">{{ $stats['categories'] }}</div><div class="stat-label">Categorías</div></div>
        <div class="stat"><div class="stat-num">{{ $stats['subcategories'] }}</div><div class="stat-label">Subcategorías</div></div>
    </div>

    @if($withoutImages > 0)
        <div class="alert" style="margin-top:20px">
            <i class="fa-solid fa-image" aria-hidden="true"></i>
            {{ $withoutImages }} {{ $withoutImages === 1 ? 'producto no tiene foto' : 'productos no tienen foto' }}.
            <a href="{{ route('admin.products.index') }}">Revisar</a>
        </div>
    @endif

    <div class="admin-card" style="margin-top:20px">
        <div class="d-flex justify-content-between align-items-center" style="margin-bottom:14px">
            <h2 style="margin:0">Productos recientes</h2>
            <a href="{{ route('admin.products.create') }}" class="btn btn-sm"><i class="fa-solid fa-plus" aria-hidden="true"></i> Nuevo producto</a>
        </div>

        @if($recent->isEmpty())
            <div class="empty"><i class="fa-solid fa-palette" aria-hidden="true"></i>Aún no hay productos. Crea el primero.</div>
        @else
            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr><th></th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Estado</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach($recent as $product)
                            <tr>
                                <td>
                                    @if($product->primaryImage)
                                        <img class="thumb" src="{{ $product->primaryImage->url }}" alt="">
                                    @else
                                        <span class="thumb d-inline-grid" style="place-items:center;color:var(--line)"><i class="fa-solid fa-image"></i></span>
                                    @endif
                                </td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category?->name }}</td>
                                <td>{{ money($product->price) }}</td>
                                <td>
                                    <span class="badge-pill {{ $product->is_active ? 'badge-on' : 'badge-off' }}">
                                        {{ $product->is_active ? 'Visible' : 'Oculto' }}
                                    </span>
                                </td>
                                <td class="row-actions">
                                    <a class="btn-icon" href="{{ route('admin.products.edit', $product) }}" aria-label="Editar"><i class="fa-solid fa-pen"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
