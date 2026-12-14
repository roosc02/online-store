<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleDetailController extends Controller
{
    // READ - Consultar todos los detalles
    public function index()
    {
        return response()->json(
            SaleDetail::with(['sale', 'product'])->get(),
            200
        );
    }

    // CREATE - Agregar un producto a una venta
    public function store(Request $request)
    {
        $data = $request->validate([
            'sale_id' => 'required|integer|exists:sales,id',
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:1000'
        ]);

        return DB::transaction(function () use ($data) {

            $sale = $this->pendingSale($data['sale_id']);

            $product = Product::findOrFail($data['product_id']);

            if ($sale->details()
                ->where('product_id', $product->id)
                ->exists()) {

                return response()->json([
                    'message' => 'El producto ya existe en esta venta'
                ], 409);
            }

            if ($sale->details()->count() >= 100) {
                throw ValidationException::withMessages([
                    'sale_id' => 'La venta alcanzo el limite de productos'
                ]);
            }

            $detail = $sale->details()->create([
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'unit_price' => $product->price,
                'subtotal' => $this->calculateSubtotal(
                    $product->price,
                    $data['quantity']
                )
            ]);

            $this->updateTotal($sale);

            return response()->json(
                $detail->load(['sale', 'product']),
                201
            );
        });
    }

    // READ - Consultar un detalle por ID
    public function show($id)
    {
        $detail = SaleDetail::with([
            'sale',
            'product'
        ])->findOrFail($id);

        return response()->json($detail, 200);
    }

    // UPDATE - Modificar la cantidad
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1|max:1000'
        ]);

        $saleId = SaleDetail::findOrFail($id)->sale_id;

        return DB::transaction(function () use ($data, $id, $saleId) {

            $sale = $this->pendingSale($saleId);

            $detail = $sale->details()
                ->lockForUpdate()
                ->findOrFail($id);

            $detail->quantity = $data['quantity'];

            $detail->subtotal = $this->calculateSubtotal(
                $detail->unit_price,
                $detail->quantity
            );

            $detail->save();

            $this->updateTotal($sale);

            return response()->json(
                $detail->load(['sale', 'product']),
                200
            );
        });
    }

    // DELETE - Eliminar un detalle
    public function destroy($id)
    {
        $saleId = SaleDetail::findOrFail($id)->sale_id;

        return DB::transaction(function () use ($id, $saleId) {

            $sale = $this->pendingSale($saleId);

            $detail = $sale->details()
                ->lockForUpdate()
                ->findOrFail($id);

            if ($sale->details()->count() <= 1) {
                return response()->json([
                    'message' => 'La venta debe contener al menos un producto'
                ], 409);
            }

            $detail->delete();

            $this->updateTotal($sale);

            return response()->json([
                'message' => 'Detalle eliminado correctamente',
                'total' => $sale->total
            ], 200);
        });
    }

    // Verificar que la venta este pendiente
    private function pendingSale($id)
    {
        $sale = Sale::lockForUpdate()->findOrFail($id);

        abort_if(
            $sale->status !== 'pending',
            409,
            'Solo se pueden modificar ventas pendientes'
        );

        return $sale;
    }

    // Calcular el subtotal
    private function calculateSubtotal($price, $quantity)
    {
        $subtotal = $price * $quantity;

        if ($subtotal > 9999999999) {
            throw ValidationException::withMessages([
                'quantity' => 'El subtotal excede el limite permitido'
            ]);
        }

        return $subtotal;
    }

    // Actualizar el total de la venta
    private function updateTotal(Sale $sale)
    {
        $total = $sale->details()->sum('subtotal');

        if ($total > 9999999999) {
            throw ValidationException::withMessages([
                'quantity' => 'El total excede el limite permitido'
            ]);
        }

        $sale->total = $total;
        $sale->save();
    }
}