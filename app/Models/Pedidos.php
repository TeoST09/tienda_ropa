<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedidos extends Model
{
    protected $table = 'pedidos';

    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'provincia',
        'localidad',
        'direccion',
        'coste',
        'estado',
        'fecha',
        'hora',
    ];
}
