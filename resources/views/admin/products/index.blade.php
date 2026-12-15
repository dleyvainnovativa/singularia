@extends('layouts.admin')
@section('title', 'Productos')
@section('page-title', 'Productos')

@section('content')
    <div class="admin-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2" style="margin-bottom:16px">
            <form method="GET" class="d-flex flex-wrap gap-2" style="flex:1;max-width:560px">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por nombre…" class="form-control" style="max-width:260px">
                <select name="category" class="form-control" style="max-width:200px" onchange="this.form.submit()">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-outline"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <a href="{{ route('admin.products.create') }}" class="btn btn-sm"><i class="fa-solid fa-plus" aria-hidden="true"></i> Nuevo producto</a>
        </div>

        @if($products->isEmpty())
            <div class="empty"><i class="fa-solid fa-palette" aria-hidden="true"></i>No hay productos que coincidan.</div>
        @else
            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr><th></th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Fotos</th><th>Estado</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    @if($product->primaryImage)
                                        <img class="thumb" src="{{ $product->primaryImage->url }}" alt="">
                                    @else
                                        <span class="thumb d-inline-grid" style="place-items:center;color:var(--line)"><i class="fa-solid fa-image"></i></span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                    <div style="color:var(--muted);font-size:12px">{{ $product->ref }}</div>
                                </td>
                                <td>
                                    {{ $product->category?->name }}
                                    @if($product->subcategory)<div style="color:var(--muted);font-size:12px">{{ $product->subcategory->name }}</div>@endif
                                </td>
                                <td>{{ money($product->price) }}</td>
                                <td>{{ $product->images_count }}</td>
                                <td>
                                    <span class="badge-pill {{ $product->is_active ? 'badge-on' : 'badge-off' }}">
                                        {{ $product->is_active ? 'Visible' : 'Oculto' }}
                                    </span>
                                </td>
                                <td class="row-actions">
                                    <a class="btn-icon" href="{{ route('admin.products.edit', $product) }}" aria-label="Editar"><i class="fa-solid fa-pen"></i></a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="¿Eliminar «{{ $product->name }}» y sus fotos? Esta acción no se puede deshacer.">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-icon danger" aria-label="Eliminar"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:16px">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
