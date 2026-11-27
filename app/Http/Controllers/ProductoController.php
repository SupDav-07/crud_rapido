<?php

namespace App\Http\Controllers;

use App\Classes\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    /** Muestra la vista principal del CRUD. */
    public function index()
    {
        return view('productos.index');
    }

    /**
     * Punto único de entrada para el fetch.
     * El switch centraliza: guardar, modificar, buscar y eliminar.
     * Siempre responde JSON: { success, message, errors, data }
     */
    public function procesar(Request $request): JsonResponse
    {
        $accion = $request->input('accion');

        try {
            switch ($accion) {
                case 'guardar':
                case 'modificar':
                    return $this->guardarOModificar($request, $accion);

                case 'buscar':
                    $data = Producto::buscar(trim($request->input('termino', '')));
                    return $this->responder(true, 'Búsqueda realizada', [], $data);

                case 'eliminar':
                    $ok = Producto::eliminar((int) $request->input('id'));
                    return $ok
                        ? $this->responder(true, 'Producto eliminado correctamente')
                        : $this->responder(false, 'El producto no existe', [], [], 404);

                default:
                    return $this->responder(false, 'Acción no válida', ['accion' => ['Acción desconocida']], [], 400);
            }
        } catch (\Throwable $e) {
            return $this->responder(false, 'Error del servidor: ' . $e->getMessage(), [], [], 500);
        }
    }

    /** Validación del servidor + guardado/modificación. */
    private function guardarOModificar(Request $request, string $accion): JsonResponse
    {
        $reglas = [
            'description' => 'required|string|min:3|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ];
        if ($accion === 'modificar') {
            $reglas['id'] = 'required|integer';
        }

        $validador = Validator::make($request->all(), $reglas, [
            'required' => 'El campo :attribute es obligatorio.',
            'min'      => 'El campo :attribute no cumple el valor/longitud mínima.',
            'numeric'  => 'El campo :attribute debe ser numérico.',
            'integer'  => 'El campo :attribute debe ser un entero.',
        ]);

        if ($validador->fails()) {
            return $this->responder(false, 'Hay errores en el formulario', $validador->errors()->toArray(), [], 422);
        }

        $producto = new Producto($request->all());

        if ($accion === 'guardar') {
            $id = $producto->guardar();
            return $this->responder(true, 'Producto guardado correctamente', [], ['id' => $id], 201);
        }

        return $producto->modificar()
            ? $this->responder(true, 'Producto modificado correctamente')
            : $this->responder(false, 'El producto no existe', [], [], 404);
    }

    /** Formato de respuesta JSON uniforme. */
    private function responder(bool $success, string $message, array $errors = [], $data = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'errors'  => $errors,
            'data'    => $data,
        ], $status);
    }
}
