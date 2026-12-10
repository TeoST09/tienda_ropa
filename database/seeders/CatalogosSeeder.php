<?php

namespace Database\Seeders;

use App\Models\Categorias;
use App\Models\Colores;
use App\Models\Talla;
use Illuminate\Database\Seeder;

class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Manga corta',
            'Tirantes',
            'Manga larga',
            'Sudaderas',
            'Pantalones',
            'Chaquetas',
            'Accesorios',
            'Calzado',
        ] as $nombre) {
            Categorias::query()->firstOrCreate(['nombre' => $nombre]);
        }

        foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', '38', '40'] as $nombre) {
            Talla::query()->firstOrCreate(['nombre' => $nombre]);
        }

        foreach (['Negro', 'Blanco', 'Azul', 'Rojo', 'Verde', 'Gris', 'Amarillo', 'Rosa'] as $nombre) {
            Colores::query()->firstOrCreate(['nombre' => $nombre]);
        }
    }
}
