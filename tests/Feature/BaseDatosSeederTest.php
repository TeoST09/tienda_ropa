<?php

use App\Models\Pedidos;
use App\Models\Productos;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

it('creates reusable catalogs and linked demo data with an administrator', function () {
    Artisan::call('db:seed');
    Artisan::call('db:seed');

    $this->assertDatabaseCount('categorias', 8);
    $this->assertDatabaseCount('tallas', 8);
    $this->assertDatabaseCount('colores', 8);
    $this->assertDatabaseCount('productos', 60);
    $this->assertDatabaseCount('users', 61);
    $this->assertDatabaseCount('pedidos', 60);
    $this->assertDatabaseCount('lineas_pedidos', 60);
    $this->assertDatabaseHas('productos', ['imagen' => 'productos/default.png']);

    $administrador = User::query()->where('email', 'admin@admin.com')->firstOrFail();

    expect($administrador->rol)->toBe(2);
    expect(Hash::check('12345678', $administrador->password))->toBeTrue();
    expect($administrador->email_verified_at)->not->toBeNull();
    expect(Pedidos::query()->whereHas('usuario')->count())->toBe(60);
    expect(Productos::query()->whereHas('categoria')->whereHas('color')->whereHas('talla')->count())->toBe(60);
});
