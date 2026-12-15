<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            // Contact / social
            'wa_number'          => ['nullable', 'string', 'regex:/^[0-9+\s\-()]{6,20}$/'],
            'instagram_url'      => ['nullable', 'url', 'max:255'],
            'facebook_url'       => ['nullable', 'url', 'max:255'],

            // Chrome
            'site_name'          => ['required', 'string', 'max:120'],
            'top_bar_text'       => ['nullable', 'string', 'max:255'],

            // Hero
            'hero_eyebrow'       => ['nullable', 'string', 'max:120'],
            'hero_title'         => ['nullable', 'string', 'max:160'],
            'hero_title_em'      => ['nullable', 'string', 'max:160'],
            'hero_text'          => ['nullable', 'string', 'max:500'],
            'hero_note'          => ['nullable', 'string', 'max:160'],

            // Studio
            'studio_eyebrow'     => ['nullable', 'string', 'max:120'],
            'studio_title'       => ['nullable', 'string', 'max:200'],
            'studio_p1'          => ['nullable', 'string', 'max:600'],
            'studio_p2'          => ['nullable', 'string', 'max:600'],

            // Footer
            'footer_tagline'     => ['nullable', 'string', 'max:160'],
            'footer_orders_text' => ['nullable', 'string', 'max:400'],
            'copyright_text'     => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'wa_number.regex' => 'El número de WhatsApp solo puede contener dígitos y los símbolos + - ( ).',
        ];
    }
}
