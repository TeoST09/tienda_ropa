<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LineaPedidos extends Model
{
    protected $table = 'lineas_pedidos';

    public $timestamps = false;

    protected $fillable = [
        'pedido_id',
        'producto_id',
        'unidades',
    ];
}
