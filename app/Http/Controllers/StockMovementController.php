<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockMovementRequest;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $movements = StockMovement::with(['product', 'user'])
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', $request->string('type')->toString());
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->string('search')->toString();

                $query->whereHas('product', function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                      ->orWhere('sku', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('stock-movements.index', compact('movements'));
    }

    public function create(Request $request)
    {
        $products = Product::where('active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'sku', 'stock']);

        $selectedProduct = $request->input('product', '');

        return view('stock-movements.create', compact('products', 'selectedProduct'));
    }

    public function store(StockMovementRequest $request)
    {
        DB::transaction(function () use ($request) {
            // Bloquea la fila del producto para evitar que dos operaciones simultáneas descuadren el stock
            $product = Product::lockForUpdate()->findOrFail($request->integer('product_id'));

            $type = $request->input('type');
            $quantity = $request->integer('quantity');

            if ($type === 'entrada') {
                $newStock = $product->stock + $quantity;
                $recorded = $quantity;
            } elseif ($type === 'salida') {
                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'quantity' => "No hay suficiente stock. Stock actual: {$product->stock}.",
                    ]);
                }

                $newStock = $product->stock - $quantity;
                $recorded = $quantity;
            } else { // ajuste: la cantidad es el stock real contado
                $recorded = $quantity - $product->stock;

                if ($recorded === 0) {
                    throw ValidationException::withMessages([
                        'quantity' => 'El stock contado coincide con el stock actual; no hay nada que ajustar.',
                    ]);
                }

                $newStock = $quantity;
            }

            $product->update(['stock' => $newStock]);

            $product->stockMovements()->create([
                'user_id' => $request->user()->id,
                'type' => $type,
                'quantity' => $recorded,
                'reason' => $request->input('reason'),
            ]);
        });

        return redirect()
            ->route('stock-movements.index')
            ->with('success', 'Movimiento registrado correctamente.');
    }
}