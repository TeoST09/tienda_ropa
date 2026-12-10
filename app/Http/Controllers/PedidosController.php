<?php

namespace App\Http\Controllers;

use App\Models\LineaPedidos;
use App\Models\Pedidos;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PedidosController extends Controller
{
    public function index()
    {
        $pedidos = Pedidos::where('usuario_id', auth()->id())
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $lineasPedidos = LineaPedidos::query()
            ->join('productos', 'productos.id', '=', 'lineas_pedidos.producto_id')
            ->whereIn(
                'lineas_pedidos.pedido_id',
                $pedidos->getCollection()->pluck('id'),
            )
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

    // Admin

    public function indexAdmin(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $search = trim($filters['search'] ?? '');
        $query = Pedidos::with('usuario')->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($pedidoQuery) use ($search) {
                $pedidoQuery
                    ->where('id', 'like', "%{$search}%")
                    ->orWhere('estado', 'like', "%{$search}%")
                    ->orWhereHas(
                        'usuario',
                        function ($usuarioQuery) use ($search) {
                            $usuarioQuery->where('name', 'like', "%{$search}%");
                        },
                    );
            });
        }

        return inertia('pedidos/admin/index', [
            'pedidos' => $query->paginate(10)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function createAdmin()
    {
        return inertia('pedidos/admin/create', [
            'usuarios' => User::orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'usuario_id' => 'required|exists:users,id',
            'provincia' => 'required|string|max:100',
            'localidad' => 'required|string|max:100',
            'direccion' => 'required|string|max:255',
            'coste' => 'required|numeric|min:0',
            'estado' => 'required|in:pendiente,confirmada,rechazada',
            'fecha' => 'nullable|date',
            'hora' => 'nullable|date_format:H:i',
        ]);

        Pedidos::create($validated);

        Inertia::flash('alert', [
            'type' => 'success',
            'message' => 'El pedido se creó correctamente.',
        ]);

        return to_route('pedidos.admin.index');
    }

    public function showAdmin(Pedidos $pedido)
    {
        $pedido->load('usuario');

        $lineasPedidos = LineaPedidos::query()
            ->join('productos', 'productos.id', '=', 'lineas_pedidos.producto_id')
            ->where('lineas_pedidos.pedido_id', $pedido->id)
            ->select([
                'lineas_pedidos.id',
                'lineas_pedidos.producto_id',
                'lineas_pedidos.unidades',
                'productos.nombre',
                'productos.imagen',
            ])
            ->get();

        return inertia('pedidos/admin/show', [
            'pedido' => $pedido,
            'lineasPedidos' => $lineasPedidos,
        ]);
    }

    public function editAdmin(Pedidos $pedido)
    {
        return inertia('pedidos/admin/edit', [
            'pedido' => $pedido,
            'usuarios' => User::orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function updateAdmin(Request $request, Pedidos $pedido)
    {
        $validated = $request->validate([
            'usuario_id' => 'required|exists:users,id',
            'provincia' => 'required|string|max:100',
            'localidad' => 'required|string|max:100',
            'direccion' => 'required|string|max:255',
            'coste' => 'required|numeric|min:0',
            'estado' => 'required|in:pendiente,confirmada,rechazada',
            'fecha' => 'nullable|date',
            'hora' => 'nullable|date_format:H:i',
        ]);

        $pedido->update($validated);

        Inertia::flash('alert', [
            'type' => 'success',
            'message' => 'El pedido se actualizó correctamente.',
        ]);

        return to_route('pedidos.admin.index');
    }

    public function destroyAdmin(Pedidos $pedido)
    {
        DB::transaction(function () use ($pedido): void {
            LineaPedidos::where('pedido_id', $pedido->id)->delete();
            $pedido->delete();
        });

        Inertia::flash('alert', [
            'type' => 'success',
            'message' => 'El pedido se eliminó correctamente.',
        ]);

        return to_route('pedidos.admin.index');
    }
}
