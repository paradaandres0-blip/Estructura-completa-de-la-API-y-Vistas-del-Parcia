<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    private function validarToken(Request $request): bool
    {
        $expected = (string) config('parcial.api_token');
        $actual = (string) $request->bearerToken();

        return $expected !== '' && hash_equals($expected, $actual);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!$this->validarToken($request)) {
            return response()->json(['message' => 'No autorizado'], 401);
        }

        $productos = collect(Cache::get('productos', []));
        
        if ($request->filled('nombre')) {
            $productos = $productos->filter(fn($p) => stripos($p['nombre'], $request->nombre) !== false);
        }
        if ($request->filled('estado')) {
            $productos = $productos->where('estado', $request->estado);
        }

        return response()->json(['data' => $productos->values()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!$this->validarToken($request)) {
            return response()->json(['message' => 'No autorizado'], 401);
        }

        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['required', 'string', 'max:255'],
            'subcategoria' => ['required', 'string', 'max:50'],
            'precio' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'precioxcantidad' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
        ]);

        $productos = Cache::get('productos', []);
        $nuevoId = count($productos) > 0 ? max(array_column($productos, 'id')) + 1 : 1;
        $nuevo = array_merge($data, ['id' => $nuevoId]);
        $productos[] = $nuevo;
        Cache::put('productos', $productos);

        return response()->json(['message' => 'Producto creado'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $producto)
    {
        if (!$this->validarToken($request)) {
            return response()->json(['message' => 'No autorizado'], 401);
        }

        $productos = Cache::get('productos', []);
        $item = collect($productos)->firstWhere('id', $producto);

        if (!$item) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $producto)
    {
        if (!$this->validarToken($request)) {
            return response()->json(['message' => 'No autorizado'], 401);
        }

        $data = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:100'],
            'descripcion' => ['sometimes', 'required', 'string', 'max:255'],
            'subcategoria' => ['sometimes', 'required', 'string', 'max:50'],
            'precio' => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999.99'],
            'precioxcantidad' => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999.99'],
            'estado' => ['sometimes', 'required', Rule::in(['activo', 'inactivo'])],
        ]);

        $productos = Cache::get('productos', []);
        $encontrado = false;

        foreach ($productos as &$p) {
            if ($p['id'] == $producto) {
                $p = array_merge($p, $data);
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        Cache::put('productos', $productos);
        return response()->json(['message' => 'Producto actualizado']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $producto)
    {
        if (!$this->validarToken($request)) {
            return response()->json(['message' => 'No autorizado'], 401);
        }

        $productos = collect(Cache::get('productos', []))
            ->reject(fn($p) => $p['id'] == $producto)
            ->values()
            ->toArray();
        Cache::put('productos', $productos);

        return response()->json(['message' => 'Producto eliminado']);
    }
}

