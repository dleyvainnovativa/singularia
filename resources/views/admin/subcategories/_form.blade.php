{{-- Shared subcategory fields. Expects $subcategory and $categories. --}}
<div class="form-grid">
    <div class="form-field @error('category_id') has-error @enderror">
        <label for="category_id">Categoría *</label>
        <select id="category_id" name="category_id" required>
            <option value="">— Selecciona —</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $subcategory->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-field @error('name') has-error @enderror">
        <label for="name">Nombre *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $subcategory->name) }}" required maxlength="255">
        @error('name')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-field @error('position') has-error @enderror">
        <label for="position">Orden</label>
        <input id="position" type="number" name="position" value="{{ old('position', $subcategory->position) }}" min="0" step="1">
        <span class="hint">Menor número = aparece primero en los filtros.</span>
    </div>

    <div class="form-field">
        <label>Visibilidad</label>
        <label class="check-row"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $subcategory->is_active ?? true))> <span>Visible en el sitio</span></label>
    </div>
</div>
