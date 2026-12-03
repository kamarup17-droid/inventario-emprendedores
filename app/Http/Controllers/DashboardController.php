<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // 1. Ventas del día (cantidad y dinero total)
        $todaySalesQuery = Sale::whereDate('created_at', today())
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $user->id));

        $todaySalesCount = (clone $todaySalesQuery)->count();
        $todaySalesTotal = (clone $todaySalesQuery)->sum('total');

        // 2. Valor total del inventario activo (stock * precio)
        $inventoryValue = Product::where('active', true)
            ->sum(DB::raw('stock * sale_price'));

        // 3. Alertas de stock bajo (productos activos con stock bajo)
        $lowStockProducts = Product::lowStock()
            ->where('active', true)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        // 4. Top 5 productos más vendidos
        $topProducts = SaleItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

            // 5. Últimas 5 ventas recientes
        $recentSales = Sale::with('user')
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todaySalesCount',
            'todaySalesTotal',
            'inventoryValue',
            'lowStockProducts',
            'topProducts',
            'recentSales'
        ));
    }
}