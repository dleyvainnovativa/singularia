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
            ['slug' => 'otros',    'name' => 'Otros',    'description' => 'Canastas, libros y piezas singulares que no caben en una sola categoría.'],
        ];

        $catIds = [];
        foreach ($categories as $i => $c) {
            $cat = Category::updateOrCreate(
                ['slug' => $c['slug']],
                ['name' => $c['name'], 'description' => $c['description'], 'position' => $i + 1, 'is_active' => true]
            );
            $catIds[$c['slug']] = $cat->id;
        }

        // ---- Subcategories: Madera (thematic) + Textiles (by type) ----
        $subs = [
            ['category' => 'madera',   'slug' => 'florales',      'name' => 'Florales'],
            ['category' => 'madera',   'slug' => 'navidad',       'name' => 'Navidad'],
            ['category' => 'madera',   'slug' => 'clasicas',      'name' => 'Clásicas'],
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

        // ---- MADERA: 15 decorated boxes, real photos, grouped by subcategory ----
        // [name, price, seed file, subcategory slug]
        $madera = [
            ['Rosa de porcelana',  720, '1.webp',  'florales'],
            ['Esferas festivas',   680, '2.webp',  'navidad'],
            ['Cómoda miniatura',  1480, '3.webp',  'florales'],
            ['Retrato clásico',    980, '4.webp',  'clasicas'],
            ['Azul botánico',      690, '6.webp',  'florales'],
            ['Esferas doradas',    650, '7.webp',  'navidad'],
            ['Querubín',           640, '8.webp',  'clasicas'],
            ['Carmesí imperial',   760, '10.webp', 'clasicas'],
            ['Noche de Navidad',   700, '11.webp', 'navidad'],
            ['Cascanueces azul',   780, '12.webp', 'navidad'],
            ['Cascanueces rojo',   780, '13.webp', 'navidad'],
            ['Flor de Nochebuena', 670, '15.webp', 'navidad'],
            ['Jardín carmesí',     710, '16.webp', 'florales'],
            ['Bonjour París',      740, '17.webp', 'clasicas'],
            ['Moños de fiesta',    660, '18.webp', 'clasicas'],
        ];

        $pos = 0;
        foreach ($madera as [$name, $price, $file, $subSlug]) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id'    => $catIds['madera'],
                    'subcategory_id' => $subIds[$subSlug] ?? null,
                    'name'           => $name,
                    'price'          => $price,
                    'material'       => 'Madera decorada',
                    'size'           => 'Por confirmar',
                    'description'    => null,
                    'availability'   => 'Consultar',
                    'is_active'      => true,
                    'position'       => ++$pos,
                ]
            );
            $this->seedImage($product, 'products/' . $file);
        }

        // ---- OTROS: the non-box pieces (birdhouse, caddies, books), real photos ----
        // [name, price, seed file]
        $otros = [
            ['Casita de jardín', 560, '5.webp'],   // birdhouse
            ['Canasta girasol',  820, '9.webp'],   // caddy with handle
            ['Libro florido',    600, '14.webp'],  // book-shaped box
            ['Canasta turquesa', 830, '19.webp'],  // caddy with handle
            ['Travesía marina',  620, '20.webp'],  // sailboat book-box
        ];

        $pos = 0;
        foreach ($otros as [$name, $price, $file]) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id'    => $catIds['otros'],
                    'subcategory_id' => null,
                    'name'           => $name,
                    'price'          => $price,
                    'material'       => 'Madera decorada',
                    'size'           => 'Por confirmar',
                    'description'    => null,
                    'availability'   => 'Consultar',
                    'is_active'      => true,
                    'position'       => ++$pos,
                ]
            );
            $this->seedImage($product, 'products/' . $file);
        }

        // ---- OTHER CATEGORIES with no real photo yet -> brand emblem placeholder ----
        // [name, category, subcategory|null, price, material, size]
        $placeholder = [
            ['Jardín secreto', 'textiles', 'bolsas',        480, 'Lona de algodón intervenida', '35 × 40 cm'],
            ['Pequeño jardín', 'textiles', 'cosmetiqueras', 290, 'Textil pintado',              '22 × 14 cm'],
            ['Entre hojas',    'textiles', 'portavinos',    320, 'Algodón',                     '15 × 35 cm'],
            ['Botánica',       'textiles', 'bolsas',        520, 'Lona de algodón',             '38 × 42 cm'],
            ['Horizonte',      'cuadros',  null,           1850, 'Acrílico sobre lienzo',       '40 × 50 cm'],
            ['Territorio',     'cuadros',  null,           2400, 'Técnica mixta',               '60 × 60 cm'],
            ['Silencio verde', 'cuadros',  null,           1650, 'Acrílico sobre lienzo',       '35 × 45 cm'],
            ['Luz de tarde',   'joyeria',  null,            390, 'Cuentas y metal',             '45 cm'],
            ['Gotas de sol',   'joyeria',  null,            350, 'Metal y cuentas',             '5 cm'],
        ];

        $posByCat = [];
        foreach ($placeholder as [$name, $catSlug, $subSlug, $price, $material, $size]) {
            $cid = $catIds[$catSlug];
            $posByCat[$cid] = ($posByCat[$cid] ?? 0) + 1;

            $product = Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id'    => $cid,
                    'subcategory_id' => $subSlug ? ($subIds[$subSlug] ?? null) : null,
                    'name'           => $name,
                    'price'          => $price,
                    'material'       => $material,
                    'size'           => $size,
                    'description'    => null,
                    'availability'   => 'Consultar',
                    'is_active'      => true,
                    'position'       => $posByCat[$cid],
                ]
            );
            // Each product gets its own copy of the emblem so deleting one in the
            // admin never affects the others.
            $this->seedImage($product, 'products/placeholder.webp');
        }
    }

    /**
     * Copy a bundled seed image onto the public disk under a slug-based name
     * (so every product owns its file) and attach it as the primary image.
     */
    protected function seedImage(Product $product, string $seedImage): void
    {
        if ($product->images()->exists()) {
            return; // already has imagery; don't duplicate on re-seed
        }

        $source = database_path('seed-assets/' . $seedImage);
        if (! is_file($source)) {
            return;
        }

        $ext  = pathinfo($seedImage, PATHINFO_EXTENSION) ?: 'webp';
        $dest = 'products/' . $product->slug . '.' . $ext;

        Storage::disk('public')->put($dest, (string) file_get_contents($source));

        $product->images()->create([
            'path'       => $dest,
            'alt'        => $product->name,
            'is_primary' => true,
            'position'   => 0,
        ]);
    }
}
