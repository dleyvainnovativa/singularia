<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // --- Contact / social (fill these in from the admin panel) ---
            'wa_number'         => '',   // country code + number, digits only (e.g. 52...)
            'instagram_url'     => '',
            'facebook_url'      => '',

            // --- Global chrome ---
            'site_name'         => 'Singularia',
            'top_bar_text'      => 'ARTE Y OBJETOS DE AUTOR · HECHO EN MÉXICO',

            // --- Hero ---
            'hero_eyebrow'      => 'Arte y objetos de autor',
            'hero_title'        => 'Lo cotidiano,',
            'hero_title_em'     => 'hecho singular.',
            'hero_text'         => 'Pinturas, textiles y objetos intervenidos a mano. Descubre las piezas que encuentran su lugar en tu historia.',
            'hero_note'         => 'Imagen conceptual de marca',

            // --- Studio / process section ---
            'studio_eyebrow'    => 'El proceso creativo',
            'studio_title'      => 'La belleza de lo hecho a mano.',
            'studio_p1'         => 'Piezas únicas, intervenidas con color, textura y oficio para convertir lo cotidiano en algo extraordinario.',
            'studio_p2'         => 'Cada pieza refleja una manera de mirar el mundo y descubrir nuevas posibilidades en los materiales.',

            // --- Footer ---
            'footer_tagline'    => 'Donde el arte toma forma.',
            'footer_orders_text'=> 'Atención personalizada. Consulta disponibilidad, pago y entrega directamente con Singularia.',
            'copyright_text'    => 'Singularia · Catálogo de muestra. Precios e imágenes ilustrativos.',
        ];

        foreach ($defaults as $key => $value) {
            // updateOrCreate keeps any value the manager has already edited.
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        Setting::flushCache();
    }
}
