<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    // READ - Consultar todas las ventas
 // READ - Consultar ventas con filtros
public function index(Request $request)
{
    $data = $request->validate([
        'user_id' => 'sometimes|required|integer|exists:users,id',
        'status' => 'sometimes|required|in:pending,completed,cancelled',
        'date' => 'sometimes|required|date_format:Y-m-d'
    ]);

    $query = Sale::with([
        'user:id,name,email',
        'details.product'
    ]);

    // Filtrar por cliente
    if (isset($data['user_id'])) {
        $query->where('user_id', $data['user_id']);
    }

    // Filtrar por estado
    if (isset($data['status'])) {
        $query->where('status', $data['status']);
    }

    // Filtrar por fecha
    if (isset($data['date'])) {
        $query->whereDate('created_at', $data['date']);
    }

    // Ordenar las ventas
    $sales = $query->orderBy('id', 'desc')->get();

    return response()->json($sales, 200);
}
    // CREATE - Registrar una venta
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'details' => 'required|array|min:1|max:100',
            'details.*.product_id' => 'required|integer|distinct|exists:products,id',
            'details.*.quantity' => 'required|integer|min:1|max:1000'
        ]);

        $sale = DB::transaction(function () use ($data) {

            $sale = Sale::create([
                'user_id' => $data['user_id'],
                'total' => 0,
                'status' => 'pending'
            ]);

            $total = 0;

            foreach ($data['details'] as $item) {

                $product = Product::findOrFail(
                    $item['product_id']
                );

                $subtotal = $product->price * $item['quantity'];

                $total += $subtotal;

                if ($total > 9999999999) {
                    throw ValidationException::withMessages([
                        'details' => 'El importe excede el limite permitido.'
                    ]);
                }

                $sale->details()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal
                ]);
            }

            $sale->total = $total;
            $sale->save();

            return $sale;
        });

        return response()->json(
            $sale->load(['user:id,name,email', 'details.product']),
            201
        );
    }

// UPDATE - Actualizar el estado de una venta
public function update(Request $request, $id)
{
    $data = $request->validate([
        'status' => 'required|in:pending,completed,cancelled'
    ]);

    return DB::transaction(function () use ($data, $id) {

        $sale = Sale::lockForUpdate()->findOrFail($id);

        if ($sale->status !== 'pending') {
            return response()->json([
                'message' => 'La venta ya fue completada o cancelada'
            ], 409);
        }

        $sale->status = $data['status'];
        $sale->save();

        return response()->json(
            $sale->load(['user:id,name,email', 'details.product']),
            200
        );
    });
}

    // DELETE - Eliminar una venta
public function destroy($id)
{
    return DB::transaction(function () use ($id) {

        $sale = Sale::lockForUpdate()->findOrFail($id);

        if ($sale->status === 'completed') {
            return response()->json([
                'message' => 'No se puede eliminar una venta completada'
            ], 409);
        }

        $sale->delete();

        return response()->json([
            'message' => 'Venta eliminada correctamente'
        ], 200);
    });
}

    // READ - Consultar una venta por ID
    public function show($id)
    {
        $sale = Sale::with([
            'user:id,name,email',
            'details.product'
        ])->findOrFail($id);

        return response()->json($sale, 200);
    }
}
