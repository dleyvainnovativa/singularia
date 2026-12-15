@php $img = $product->cardImage(); @endphp
<button type="button" class="product" data-product="{{ $product->id }}" data-sub="{{ optional($product->subcategory)->name }}" aria-haspopup="dialog" aria-label="Ver detalles de {{ $product->name }}">
    @if($img)
        <span class="art"><img src="{{ $img->url }}" alt="{{ $img->alt ?: $product->name }}" loading="lazy" width="800" height="1000"></span>
    @else
        <span class="art art-empty" aria-hidden="true"><i class="fa-solid fa-image"></i></span>
    @endif
    <span class="product-caption">
        <span class="product-name">{{ $product->name }}</span>
        <i class="fa-solid fa-arrow-right icon-diagonal" aria-hidden="true"></i>
    </span>
    <span class="material">{{ optional($product->subcategory)->name ?: $product->material }}</span>
    <span class="price">{{ money($product->price) }}</span>
</button>
