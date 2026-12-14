<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // READ - Consultar todos los productos
    public function index()
    {
        return response()->json(Product::all(), 200);
    }

    // CREATE - Crear un producto
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer|min:0|max:2147483647',
            'image' => 'required|string|max:255'
        ]);

        $product = Product::create($data);

        return response()->json($product, 201);
    }

    // READ - Consultar un producto por ID
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return response()->json($product, 200);
    }

    // UPDATE - Actualizar un producto
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'price' => 'sometimes|required|integer|min:0|max:2147483647',
            'image' => 'sometimes|required|string|max:255'
        ]);

        $product->update($data);

        return response()->json($product, 200);
    }

    // DELETE - Eliminar un producto
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->saleDetails()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar un producto asociado a una venta'
            ], 409);
        }

        $product->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente'
        ], 200);
    }
}