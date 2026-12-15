{{-- Shared product fields. Expects $product (model) and $categories (with subcategories). --}}
<div class="form-grid">
    <div class="form-field @error('category_id') has-error @enderror">
        <label for="category_id">Categoría *</label>
        <select id="category_id" name="category_id" required>
            <option value="">— Selecciona —</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-field @error('subcategory_id') has-error @enderror">
        <label for="subcategory_id">Subcategoría</label>
        <select id="subcategory_id" name="subcategory_id" data-subcategory-select>
            <option value="">— Sin subcategoría —</option>
            @foreach($categories as $c)
                @foreach($c->subcategories as $s)
                    <option value="{{ $s->id }}" data-category="{{ $c->id }}" @selected(old('subcategory_id', $product->subcategory_id) == $s->id)>{{ $s->name }} ({{ $c->name }})</option>
                @endforeach
            @endforeach
        </select>
        <span class="hint">Solo aparecen las subcategorías de la categoría elegida.</span>
        @error('subcategory_id')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-field col-span-2 @error('name') has-error @enderror">
        <label for="name">Nombre *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required maxlength="255">
        @error('name')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-field @error('price') has-error @enderror">
        <label for="price">Precio (MXN) *</label>
        <input id="price" type="number" name="price" value="{{ old('price', $product->price !== null ? (float) $product->price : '') }}" step="1" min="0" required>
        @error('price')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-field @error('availability') has-error @enderror">
        <label for="availability">Disponibilidad</label>
        <input id="availability" type="text" name="availability" value="{{ old('availability', $product->availability ?: 'Consultar') }}" maxlength="255">
    </div>

    <div class="form-field @error('material') has-error @enderror">
        <label for="material">Material / técnica</label>
        <input id="material" type="text" name="material" value="{{ old('material', $product->material) }}" maxlength="255">
    </div>

    <div class="form-field @error('size') has-error @enderror">
        <label for="size">Medidas</label>
        <input id="size" type="text" name="size" value="{{ old('size', $product->size) }}" maxlength="255" placeholder="40 × 50 cm">
    </div>

    <div class="form-field col-span-2 @error('description') has-error @enderror">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" maxlength="5000" placeholder="Opcional. Si se deja vacío, el sitio muestra un texto breve por defecto.">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="form-field @error('position') has-error @enderror">
        <label for="position">Orden dentro de la categoría</label>
        <input id="position" type="number" name="position" value="{{ old('position', $product->position) }}" min="0" step="1">
        <span class="hint">Menor número = aparece primero.</span>
    </div>

    <div class="form-field">
        <label>Visibilidad</label>
        <label class="check-row"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> <span>Visible en el sitio</span></label>
        <label class="check-row"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))> <span>Destacado</span></label>
    </div>
</div>

<script>
    // Show only the subcategories that belong to the selected category.
    (function () {
        var cat = document.getElementById('category_id');
        var sub = document.querySelector('[data-subcategory-select]');
        if (!cat || !sub) return;
        function sync() {
            var id = cat.value;
            [...sub.options].forEach(function (o) {
                if (!o.value) return;
                var match = o.dataset.category === id;
                o.hidden = !match;
                if (!match && o.selected) sub.value = '';
            });
        }
        cat.addEventListener('change', sync);
        sync();
    })();
</script>
