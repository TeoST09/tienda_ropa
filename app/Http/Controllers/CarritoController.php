<?php

namespace App\Http\Controllers;

use App\Models\LineaPedidos;
use App\Models\Pedidos;
use App\Models\Productos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session()->get('carrito', []);

        $idsProductos = array_keys($carrito);
        $totalCentavos = Productos::whereIn('id', $idsProductos)
            ->get()
            ->sum(function ($producto) use ($carrito) {
                $precio = (float) $producto->oferta > 0
                    ? $producto->oferta
                    : $producto->precio;

                return (int) round((float) $precio * 100) * $carrito[$producto->id];
            });

        $productos = Productos::whereIn('id', $idsProductos)
            ->paginate(10)
            ->withQueryString()
            ->through(function ($producto) use ($carrito) {
                $producto->cantidad = $carrito[$producto->id];

                return $producto;
            });

        return inertia('carrito/index', [
            'carrito' => $carrito,
            'productos' => $productos,
            'totalCentavos' => $totalCentavos,
        ]);
    }

    public function agregarCarrito(Request $request)
    {

        $request->validate([
            'producto_id' => 'required|exists:productos,id',
        ]);

        $productoId = $request->input('producto_id');

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$productoId])) {
            $carrito[$productoId]++;
        } else {
            $carrito[$productoId] = 1;
        }

        session()->put('carrito', $carrito);

        Inertia::flash('alert', [
            'type' => 'success',
            'message' => 'El producto se agregó correctamente al carrito.',
        ]);

        return redirect()->back();
    }

    public function disminuirCarrito(Request $request)
    {

        $request->validate([
            'producto_id' => 'required|exists:productos,id',
        ]);

        $productoId = $request->input('producto_id');

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$productoId])) {
            if ($carrito[$productoId] > 1) {
                $carrito[$productoId]--;
            } else {
                unset($carrito[$productoId]);
            }
        }

        session()->put('carrito', $carrito);

        Inertia::flash('alert', [
            'type' => 'success',
            'message' => 'El producto se disminuyó correctamente del carrito.',
        ]);

        return redirect()->back();
    }

    public function comprar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'provincia' => ['required', 'string', 'max:100'],
            'localidad' => ['required', 'string', 'max:100'],
            'direccion' => ['required', 'string', 'max:255'],
        ]);

        $carrito = session()->get('carrito', []);

        if (! is_array($carrito) || $carrito === []) {
            throw ValidationException::withMessages([
                'carrito' => 'Tu carrito está vacío.',
            ]);
        }

        $usuario = $request->user();

        if ($usuario === null) {
            abort(401);
        }

        $pedido = DB::transaction(function () use ($carrito, $datos, $usuario): Pedidos {
            $productos = Productos::query()
                ->whereKey(array_keys($carrito))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($productos->count() !== count($carrito)) {
                throw ValidationException::withMessages([
                    'carrito' => 'Uno o más productos ya no están disponibles.',
                ]);
            }

            $lineas = [];
            $totalCentavos = 0;

            foreach ($carrito as $productoId => $cantidad) {
                $cantidadValidada = filter_var($cantidad, FILTER_VALIDATE_INT);
                $producto = $productos->get((int) $productoId);

                if ($cantidadValidada === false || $cantidadValidada < 1 || $producto === null) {
                    throw ValidationException::withMessages([
                        'carrito' => 'El carrito contiene productos no válidos.',
                    ]);
                }

                if ($producto->stock < $cantidadValidada) {
                    throw ValidationException::withMessages([
                        'carrito' => "No hay suficiente stock para {$producto->nombre}.",
                    ]);
                }

                $precio = (float) $producto->oferta > 0
                    ? $producto->oferta
                    : $producto->precio;

                $totalCentavos += (int) round((float) $precio * 100) * $cantidadValidada;
                $lineas[] = [
                    'producto' => $producto,
                    'producto_id' => $producto->id,
                    'unidades' => $cantidadValidada,
                ];
            }

            $fechaHora = now();
            $pedido = Pedidos::create([
                'usuario_id' => $usuario->getAuthIdentifier(),
                'provincia' => $datos['provincia'],
                'localidad' => $datos['localidad'],
                'direccion' => $datos['direccion'],
                'coste' => number_format($totalCentavos / 100, 2, '.', ''),
                'estado' => 'pendiente',
                'fecha' => $fechaHora->toDateString(),
                'hora' => $fechaHora->toTimeString(),
            ]);

            foreach ($lineas as $linea) {
                LineaPedidos::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $linea['producto_id'],
                    'unidades' => $linea['unidades'],
                ]);

                $linea['producto']->decrement('stock', $linea['unidades']);
            }

            return $pedido;
        });

        session()->forget('carrito');

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Tu pedido #{$pedido->id} fue registrado y está pendiente de confirmación.",
        ]);

        return to_route('pedidos.index');
    }

    public function eliminarCarrito(Request $request)
    {

        $request->validate([
            'producto_id' => 'required|exists:productos,id',
        ]);

        $productoId = $request->input('producto_id');

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$productoId])) {
            unset($carrito[$productoId]);
        }

        session()->put('carrito', $carrito);

        Inertia::flash('alert', [
            'type' => 'success',
            'message' => 'El producto se eliminó correctamente del carrito.',
        ]);

        return redirect()->back();
    }
}
