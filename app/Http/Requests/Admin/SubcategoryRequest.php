<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubcategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $subcategoryId = $this->route('subcategory')?->id;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => [
                'required', 'string', 'max:255',
                Rule::unique('subcategories', 'name')
                    ->where(fn ($q) => $q->where('category_id', $this->input('category_id')))
                    ->ignore($subcategoryId),
            ],
            'position'    => ['nullable', 'integer', 'min:0'],
            'is_active'   => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Ya existe una subcategoría con ese nombre en la categoría seleccionada.',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'categoría',
            'name'        => 'nombre',
            'position'    => 'orden',
        ];
    }
}
