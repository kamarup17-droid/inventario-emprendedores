<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Panel Principal
            </h2>
            <a href="{{ route('sales.create') }}"
               class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                + Nueva Venta
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            <!-- Tarjetas de Indicadores -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Ventas de hoy</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        $ {{ number_format($todaySalesTotal, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">{{ $todaySalesCount }} ventas registradas</p>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Valor total del stock</p>
                    <p class="mt-2 text-2xl font-bold text-indigo-600">
                        $ {{ number_format($inventoryValue, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">Productos activos en bodega</p>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Alertas de stock bajo</p>
                    <p class="mt-2 text-2xl font-bold {{ $lowStockProducts->count() > 0 ? 'text-red-600' : 'text-green-600' }}">
                        {{ $lowStockProducts->count() }}
                    </p>
                    <a href="{{ route('products.index', ['low' => 1]) }}" class="mt-1 inline-block text-xs text-indigo-600 hover:underline">
                        Ver productos críticos →
                    </a>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Accesos rápidos</p>
                    <div class="mt-3 flex flex-col gap-1 text-sm">
                        <a href="{{ route('products.index') }}" class="text-indigo-600 hover:underline">• Gestionar productos</a>
                        <a href="{{ route('stock-movements.index') }}" class="text-indigo-600 hover:underline">• Historial movimientos</a>
                    </div>
                </div>
            </div>

            <!-- Tablas inferiores: Más vendidos y Alertas -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Productos más vendidos -->
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-base font-semibold text-gray-800">Top 5 Productos Más Vendidos</h3>
                    @if ($topProducts->isEmpty())
                        <p class="text-sm text-gray-500">Aún no hay ventas registradas.</p>
                    @else
                        <ul class="divide-y divide-gray-200 text-sm">
                            @foreach ($topProducts as $item)
                                <li class="flex items-center justify-between py-3">
                                    <span class="font-medium text-gray-800">{{ $item->product->name ?? 'Producto eliminado' }}</span>
                                    <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-800">
                                        {{ $item->total_sold }} vendidos
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Alertas de inventario -->
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-base font-semibold text-gray-800">Productos con Stock Bajo</h3>
                    @if ($lowStockProducts->isEmpty())
                        <p class="text-sm text-green-600">Todo el inventario tiene niveles saludables.</p>
                    @else
                        <ul class="divide-y divide-gray-200 text-sm">
                            @foreach ($lowStockProducts as $product)
                                <li class="flex items-center justify-between py-3">
                                    <span class="font-medium text-gray-800">{{ $product->name }}</span>
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                        Quedan {{ $product->stock }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>