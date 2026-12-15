<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'category_id'    => ['required', 'exists:categories,id'],
            'subcategory_id' => [
                'nullable',
                Rule::exists('subcategories', 'id')->where(
                    fn ($q) => $q->where('category_id', $this->input('category_id'))
                ),
            ],
            'name'         => ['required', 'string', 'max:255'],
            'price'        => ['required', 'numeric', 'min:0', 'max:99999999'],
            'material'     => ['nullable', 'string', 'max:255'],
            'size'         => ['nullable', 'string', 'max:255'],
            'description'  => ['nullable', 'string', 'max:5000'],
            'availability' => ['nullable', 'string', 'max:255'],
            'position'     => ['nullable', 'integer', 'min:0'],
            'is_active'    => ['sometimes', 'boolean'],
            'is_featured'  => ['sometimes', 'boolean'],
            'images'       => ['nullable', 'array', 'max:10'],
            'images.*'     => ['file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'subcategory_id.exists' => 'La subcategoría seleccionada no pertenece a esa categoría.',
            'images.*.mimes'        => 'Cada imagen debe ser JPG, PNG o WebP.',
            'images.*.max'          => 'Cada imagen no debe superar 4 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id'    => 'categoría',
            'subcategory_id' => 'subcategoría',
            'name'           => 'nombre',
            'price'          => 'precio',
            'material'       => 'material / técnica',
            'size'           => 'medidas',
            'description'    => 'descripción',
            'availability'   => 'disponibilidad',
        ];
    }
}
