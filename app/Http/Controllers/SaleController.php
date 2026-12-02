<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Product;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $sales = Sale::with('user')
            ->withCount('items')
            // El vendedor solo ve sus ventas; el administrador ve todas
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->string('search')->toString();

                $query->where(function ($q) use ($term) {
                    $q->where('invoice_number', 'like', "%{$term}%")
                      ->orWhere('customer_name', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'sku', 'sale_price', 'stock']);

        return view('sales.create', compact('products'));
    }

    public function store(SaleRequest $request)
    {
        // Une las líneas repetidas del mismo producto
        $lines = collect($request->validated('items'))
            ->groupBy('product_id')
            ->map(fn ($group) => (int) $group->sum('quantity'));

        $sale = DB::transaction(function () use ($request, $lines) {
            // Bloquea los productos para que dos ventas simultáneas no descuadren el stock
            $products = Product::whereIn('id', $lines->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($lines as $productId => $quantity) {
                $product = $products[$productId];

                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente de «{$product->name}». Disponible: {$product->stock}.",
                    ]);
                }
            }

            $sale = Sale::create([
                'invoice_number' => Str::random(20), // temporal, se reemplaza abajo
                'user_id' => $request->user()->id,
                'customer_name' => $request->input('customer_name'),
                'payment_method' => $request->input('payment_method'),
                'total' => 0,
            ]);

            $invoice = 'FAC-' . str_pad($sale->id, 6, '0', STR_PAD_LEFT);
            $total = 0;

            foreach ($lines as $productId => $quantity) {
                $product = $products[$productId];

                // El precio sale de la base de datos, nunca del navegador
                $subtotal = round((float) $product->sale_price * $quantity, 2);
                $total += $subtotal;

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->sale_price,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock', $quantity);

                $product->stockMovements()->create([
                    'user_id' => $request->user()->id,
                    'type' => 'salida',
                    'quantity' => $quantity,
                    'reason' => "Venta {$invoice}",
                ]);
            }

            $sale->update([
                'invoice_number' => $invoice,
                'total' => $total,
            ]);

            return $sale;
        });

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', "Venta {$sale->invoice_number} registrada correctamente.");
    }

    public function show(Request $request, Sale $sale)
    {
        $this->authorizeSale($request, $sale);

        $sale->load(['items.product', 'user']);

        return view('sales.show', compact('sale'));
    }

    public function receipt(Request $request, Sale $sale)
    {
        $this->authorizeSale($request, $sale);

        $sale->load(['items.product', 'user']);

        return Pdf::loadView('sales.receipt', compact('sale'))
            ->setPaper('a5')
            ->stream("recibo-{$sale->invoice_number}.pdf");
    }

    // El vendedor solo puede ver sus propias ventas
    private function authorizeSale(Request $request, Sale $sale): void
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $sale->user_id === $user->id, 403);
    }
}