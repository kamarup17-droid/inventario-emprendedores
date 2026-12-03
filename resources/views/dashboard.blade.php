<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            <!-- Banner Superior de Bienvenida -->
            <div class="flex flex-col justify-between gap-4 rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 p-6 text-white shadow-lg sm:flex-row sm:items-center">
                <div>
                    <div class="flex items-center gap-2 text-xs font-medium uppercase tracking-wider text-indigo-300">
                        <span class="inline-block h-2 w-2 rounded-full bg-emerald-400"></span>
                        Sistema de Control de Inventario y Ventas
                    </div>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight">
                        Hola, {{ Auth::user()->name }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-300">
                        Resumen operativo del {{ now()->translatedFormat('l, d \d\e F \d\e Y') }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('products.create') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Nuevo Producto
                    </a>
                    <a href="{{ route('sales.create') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-indigo-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-500/30 transition hover:bg-indigo-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg>
                        Registrar Venta
                    </a>
                </div>
            </div>

            <!-- Tarjetas de Indicadores KPI -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- KPI 1: Ventas de hoy -->
                <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ingresos de Hoy</span>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                        $ {{ number_format($todaySalesTotal, 0, ',', '.') }}
                    </p>
                    <div class="mt-2 flex items-center gap-1.5 text-xs text-slate-500">
                        <span class="rounded-md bg-emerald-100 px-1.5 py-0.5 font-semibold text-emerald-700">{{ $todaySalesCount }}</span>
                        <span>facturas emitidas hoy</span>
                    </div>
                </div>

                <!-- KPI 2: Valor del inventario -->
                <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Capital en Bodega</span>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-3xl font-extrabold tracking-tight text-indigo-600">
                        $ {{ number_format($inventoryValue, 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Valorización de stock activo</p>
                </div>

                <!-- KPI 3: Alertas -->
                <div class="relative overflow-hidden rounded-2xl border {{ $lowStockProducts->count() > 0 ? 'border-rose-200 bg-rose-50/30' : 'border-slate-200/80 bg-white' }} p-6 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Alertas de Stock</span>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $lowStockProducts->count() > 0 ? 'bg-rose-100 text-rose-600' : 'bg-slate-100 text-slate-600' }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-3xl font-extrabold tracking-tight {{ $lowStockProducts->count() > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                        {{ $lowStockProducts->count() }}
                    </p>
                    <a href="{{ route('products.index', ['low' => 1]) }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        Revisar inventario crítico →
                    </a>
                </div>

                <!-- KPI 4: Accesos directos -->
                <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Operaciones</span>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 space-y-2 text-sm font-medium">
                        <a href="{{ route('stock-movements.create') }}" class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-1.5 text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-700">
                            <span>+ Entrada / Salida Stock</span>
                            <span>→</span>
                        </a>
                        <a href="{{ route('sales.index') }}" class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-1.5 text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-700">
                            <span>Historial de Facturas</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sección Central: Top Productos y Alertas Críticas -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Productos más vendidos con barra visual -->
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <div class="mb-5 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Top Productos Más Vendidos</h3>
                            <p class="text-xs text-slate-500">Demanda acumulada por unidades facturadas</p>
                        </div>
                        <span class="rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">Ranking</span>
                    </div>

                    @if ($topProducts->isEmpty())
                        <div class="rounded-xl border border-dashed border-slate-200 py-8 text-center text-sm text-slate-500">
                            Aún no hay ventas registradas en el sistema.
                        </div>
                    @else
                        @php $maxSold = $topProducts->max('total_sold') ?: 1; @endphp
                        <div class="space-y-4">
                            @foreach ($topProducts as $index => $item)
                                @php $percent = round(($item->total_sold / $maxSold) * 100); @endphp
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between text-sm">
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-700">
                                                {{ $index + 1 }}
                                            </span>
                                            <span class="font-semibold text-slate-800">{{ $item->product->name ?? 'Producto eliminado' }}</span>
                                        </div>
                                        <span class="font-bold text-indigo-600">{{ $item->total_sold }} uds.</span>
                                    </div>
                                    <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-indigo-600 transition-all duration-500" @style(["width: {$percent}%"])></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Alertas de inventario con acceso directo a surtir -->
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <div class="mb-5 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Alertas de Reposición</h3>
                            <p class="text-xs text-slate-500">Productos por debajo del stock mínimo configurado</p>
                        </div>
                        <span class="rounded-lg bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">Atención</span>
                    </div>

                    @if ($lowStockProducts->isEmpty())
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 py-8 text-center text-sm font-medium text-emerald-700">
                            Todos los productos tienen existencias saludables.
                        </div>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach ($lowStockProducts as $product)
                                <div class="flex items-center justify-between py-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $product->name }}</p>
                                        <p class="text-xs text-slate-500">SKU: {{ $product->sku }} · Mínimo: {{ $product->min_stock }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-bold text-rose-700">
                                            Quedan {{ $product->stock }}
                                        </span>
                                        <a href="{{ route('stock-movements.create', ['product_id' => $product->id]) }}"
                                           class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-600">
                                            + Surtir
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tabla Inferior: Últimas Ventas -->
            <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Actividad Reciente de Ventas</h3>
                        <p class="text-xs text-slate-500">Últimas transacciones registradas en caja</p>
                    </div>
                    <a href="{{ route('sales.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                        Ver todas las ventas →
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-3">Factura</th>
                                <th class="px-6 py-3">Cliente</th>
                                <th class="px-6 py-3">Fecha</th>
                                <th class="px-6 py-3">Método</th>
                                <th class="px-6 py-3 text-right">Total</th>
                                <th class="px-6 py-3 text-right">Comprobante</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentSales as $sale)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-6 py-3 font-bold text-slate-900">{{ $sale->invoice_number }}</td>
                                    <td class="px-6 py-3 text-slate-600">{{ $sale->customer_name ?? 'Consumidor final' }}</td>
                                    <td class="px-6 py-3 text-xs text-slate-500">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-3">
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium capitalize text-slate-700">
                                            {{ $sale->payment_method }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-right font-bold text-emerald-600">
                                        $ {{ number_format($sale->total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <a href="{{ route('sales.receipt', $sale) }}" target="_blank"
                                           class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                            PDF
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-6 text-center text-sm text-slate-500">
                                        No hay ventas recientes para mostrar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>