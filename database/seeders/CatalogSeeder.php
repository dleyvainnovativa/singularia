<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Categories (order matches the public "Colección 01..05") ----
        $categories = [
            ['slug' => 'madera',   'name' => 'Madera',   'description' => 'Objetos que cobran vida entre vetas, colores y texturas.'],
            ['slug' => 'textiles', 'name' => 'Textiles', 'description' => 'Piezas para llevar contigo, intervenidas con una mirada propia.'],
            ['slug' => 'cuadros',  'name' => 'Cuadros',  'description' => 'Color y materia para transformar tus espacios.'],
            ['slug' => 'joyeria',  'name' => 'Joyería',  'description' => 'Pequeños objetos de expresión personal.'],
            ['slug' => 'otros',    'name' => 'Otros',    'description' => 'Hallazgos singulares que no caben en una sola categoría.'],
        ];

        $catIds = [];
        foreach ($categories as $i => $c) {
            $cat = Category::updateOrCreate(
                ['slug' => $c['slug']],
                ['name' => $c['name'], 'description' => $c['description'], 'position' => $i + 1, 'is_active' => true]
            );
            $catIds[$c['slug']] = $cat->id;
        }

        // ---- Subcategories (Textiles only in the sample data) ----
        $subs = [
            ['category' => 'textiles', 'slug' => 'bolsas',        'name' => 'Bolsas'],
            ['category' => 'textiles', 'slug' => 'cosmetiqueras', 'name' => 'Cosmetiqueras'],
            ['category' => 'textiles', 'slug' => 'portavinos',    'name' => 'Portavinos'],
        ];

        $subIds = [];
        foreach ($subs as $i => $s) {
            $sub = Subcategory::updateOrCreate(
                ['category_id' => $catIds[$s['category']], 'slug' => $s['slug']],
                ['name' => $s['name'], 'position' => $i + 1, 'is_active' => true]
            );
            $subIds[$s['slug']] = $sub->id;
        }

        // ---- Products: [name, category, subcategory|null, price, material, size, seed image] ----
        $products = [
            ['Horizonte',           'cuadros',  null,            1850, 'Acrílico sobre lienzo',       '40 × 50 cm', 'illustrations/painting.svg'],
            ['Organizador turquesa', 'madera',   null,             690, 'Madera decorada',             'Por confirmar', 'products/caddy.webp'],
            ['Jardín secreto',      'textiles', 'bolsas',         480, 'Lona de algodón intervenida', '35 × 40 cm', 'illustrations/bag.svg'],
            ['Luz de tarde',        'joyeria',  null,             390, 'Cuentas y metal',             '45 cm',      'illustrations/jewel.svg'],
            ['Pequeño jardín',      'textiles', 'cosmetiqueras',  290, 'Textil pintado',              '22 × 14 cm', 'illustrations/pouch.svg'],
            ['Entre hojas',         'textiles', 'portavinos',     320, 'Algodón',                     '15 × 35 cm', 'illustrations/wine.svg'],
            ['Territorio',          'cuadros',  null,            2400, 'Técnica mixta',               '60 × 60 cm', 'illustrations/painting2.svg'],
            ['Caja floral',         'madera',   null,             850, 'Madera decorada',             'Por confirmar', 'products/floral-box.webp'],
            ['Objeto de luz',       'otros',    null,             540, 'Técnica mixta',               '18 × 20 cm', 'illustrations/other.svg'],
            ['Botánica',            'textiles', 'bolsas',         520, 'Lona de algodón',             '38 × 42 cm', 'illustrations/bag2.svg'],
            ['Gotas de sol',        'joyeria',  null,             350, 'Metal y cuentas',             '5 cm',       'illustrations/jewel2.svg'],
            ['Silencio verde',      'cuadros',  null,            1650, 'Acrílico sobre lienzo',       '35 × 45 cm', 'illustrations/painting3.svg'],
            ['Caja roja',           'madera',   null,             650, 'Madera decorada',             'Por confirmar', 'products/red-box.webp'],
            ['Portavinos decorado', 'madera',   null,             580, 'Madera decorada',             'Por confirmar', 'products/test.png'],
        ];

        foreach ($products as $i => $p) {
            [$name, $catSlug, $subSlug, $price, $material, $size, $seedImage] = $p;

            $product = Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id'    => $catIds[$catSlug],
                    'subcategory_id' => $subSlug ? ($subIds[$subSlug] ?? null) : null,
                    'name'           => $name,
                    'price'          => $price,
                    'material'       => $material,
                    'size'           => $size,
                    'description'    => null,
                    'availability'   => 'Consultar',
                    'is_active'      => true,
                    'position'       => $i + 1,
                ]
            );

            $this->seedImage($product, $seedImage);
        }
    }

    /** Copy a bundled seed image onto the public disk and attach it as the primary image. */
    protected function seedImage(Product $product, string $seedImage): void
    {
        if ($product->images()->exists()) {
            return; // already has imagery; don't duplicate on re-seed
        }

        $source = database_path('seed-assets/' . $seedImage);
        if (! is_file($source)) {
            return;
        }

        $dest = 'products/' . basename($seedImage);
        if (! Storage::disk('public')->exists($dest)) {
            Storage::disk('public')->put($dest, (string) file_get_contents($source));
        }

        $product->images()->create([
            'path'       => $dest,
            'alt'        => $product->name,
            'is_primary' => true,
            'position'   => 0,
        ]);
    }
}
