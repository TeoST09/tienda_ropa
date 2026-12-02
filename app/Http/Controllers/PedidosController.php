<?php

namespace App\Http\Controllers;

use App\Models\LineaPedidos;
use App\Models\Pedidos;

class PedidosController extends Controller
{
    public function index()
    {
        $pedidos = Pedidos::where('usuario_id', auth()->id())->get();

        $lineasPedidos = LineaPedidos::query()
            ->join('productos', 'productos.id', '=', 'lineas_pedidos.producto_id')
            ->whereIn('lineas_pedidos.pedido_id', $pedidos->pluck('id'))
            ->select([
                'lineas_pedidos.id',
                'lineas_pedidos.pedido_id',
                'lineas_pedidos.producto_id',
                'lineas_pedidos.unidades',
                'productos.nombre',
                'productos.imagen',
            ])
            ->get();

        return inertia('pedidos/index', [
            'pedidos' => $pedidos,
            'lineasPedidos' => $lineasPedidos,
        ]);
    }

    public function show(Pedidos $pedido)
    {
        abort_unless((int) $pedido->usuario_id === (int) auth()->id(), 404);

        $lineasPedidos = LineaPedidos::query()
            ->join('productos', 'productos.id', '=', 'lineas_pedidos.producto_id')
            ->where('lineas_pedidos.pedido_id', $pedido->id)
            ->select([
                'lineas_pedidos.id',
                'lineas_pedidos.pedido_id',
                'lineas_pedidos.producto_id',
                'lineas_pedidos.unidades',
                'productos.nombre',
                'productos.imagen',
            ])
            ->get();

        return inertia('pedidos/show', [
            'pedido' => $pedido,
            'lineasPedidos' => $lineasPedidos,
        ]);
    }
}
