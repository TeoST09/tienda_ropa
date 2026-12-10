<?php

namespace Database\Seeders;

use App\Models\Categorias;
use App\Models\Colores;
use App\Models\LineaPedidos;
use App\Models\Pedidos;
use App\Models\Productos;
use App\Models\Talla;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatosPruebaSeeder extends Seeder
{
    public function run(): void
    {
        $administrador = User::query()->updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrador',
                'password' => '12345678',
                'rol' => 2,
            ],
        );
        $administrador->email_verified_at = now();
        $administrador->save();

        $usuarios = [];

        for ($numero = 1; $numero <= 60; $numero++) {
            $usuarios[] = User::query()->firstOrCreate(
                ['email' => sprintf('cliente%02d@example.test', $numero)],
                [
                    'name' => fake()->name(),
                    'password' => 'password',
                    'rol' => 1,
                ],
            );
        }

        $categoriaIds = Categorias::query()->orderBy('id')->pluck('id')->all();
        $colorIds = Colores::query()->orderBy('id')->pluck('id')->all();
        $tallaIds = Talla::query()->orderBy('id')->pluck('id')->all();
        $productos = [];

        for ($numero = 1; $numero <= 60; $numero++) {
            $productos[] = Productos::query()->firstOrCreate(
                ['nombre' => sprintf('Producto de prueba %02d', $numero)],
                [
                    'descripcion' => sprintf('Prenda de prueba número %02d.', $numero),
                    'precio' => number_format(19.99 + ($numero % 20), 2, '.', ''),
                    'oferta' => null,
                    'stock' => 5 + ($numero % 26),
                    'categoria_id' => $categoriaIds[($numero - 1) % count($categoriaIds)],
                    'color_id' => $colorIds[($numero - 1) % count($colorIds)],
                    'talla_id' => $tallaIds[($numero - 1) % count($tallaIds)],
                    'imagen' => 'productos/default.png',
                ],
            );
        }

        $provincias = ['Madrid', 'Barcelona', 'Valencia', 'Sevilla', 'Málaga'];
        $estados = ['pendiente', 'confirmada', 'rechazada'];

        foreach ($usuarios as $indice => $usuario) {
            $numero = $indice + 1;
            $producto = $productos[$indice];
            $unidades = ($numero % 3) + 1;
            $pedido = Pedidos::query()->firstOrCreate(
                [
                    'usuario_id' => $usuario->id,
                    'direccion' => sprintf('Calle de prueba %02d', $numero),
                ],
                [
                    'provincia' => $provincias[($numero - 1) % count($provincias)],
                    'localidad' => sprintf('Localidad de prueba %02d', $numero),
                    'coste' => number_format((float) $producto->precio * $unidades, 2, '.', ''),
                    'estado' => $estados[($numero - 1) % count($estados)],
                    'fecha' => now()->subDays($numero)->toDateString(),
                    'hora' => sprintf('%02d:%02d:00', 8 + ($numero % 10), ($numero * 7) % 60),
                ],
            );

            LineaPedidos::query()->firstOrCreate(
                [
                    'pedido_id' => $pedido->id,
                    'producto_id' => $producto->id,
                ],
                ['unidades' => $unidades],
            );
        }
    }
}
