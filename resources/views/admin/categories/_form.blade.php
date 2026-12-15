{{-- Shared category fields. Expects $category. --}}
<div class="form-grid">
    <div class="form-field col-span-2 @error('name') has-error @enderror">
        <label for="name">Nombre *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required maxlength="255">
        @error('name')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-field col-span-2 @error('description') has-error @enderror">
        <label for="description">Descripción (texto bajo el título de la colección)</label>
        <textarea id="description" name="description" maxlength="2000">{{ old('description', $category->description) }}</textarea>
        @error('description')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-field @error('position') has-error @enderror">
        <label for="position">Orden</label>
        <input id="position" type="number" name="position" value="{{ old('position', $category->position) }}" min="0" step="1">
        <span class="hint">Menor número = aparece primero.</span>
    </div>

    <div class="form-field">
        <label>Visibilidad</label>
        <label class="check-row"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> <span>Visible en el sitio</span></label>
    </div>
</div>
