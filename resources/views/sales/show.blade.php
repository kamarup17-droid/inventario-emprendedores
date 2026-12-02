<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Venta {{ $sale->invoice_number }}</h2>

            <a href="{{ route('sales.receipt', $sale) }}" target="_blank"
               class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-gray-700">
                Ver recibo PDF
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <x-flash-messages />

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-gray-500">Fecha</dt>
                        <dd class="font-medium text-gray-900">{{ $sale->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Cliente</dt>
                        <dd class="font-medium text-gray-900">{{ $sale->customer_name ?? 'Consumidor final' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Vendedor</dt>
                        <dd class="font-medium text-gray-900">{{ $sale->user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Método de pago</dt>
                        <dd class="font-medium text-gray-900">{{ ucfirst($sale->payment_method) }}</dd>
                    </div>
                </dl>

                <table class="mt-6 min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Producto</th>
                            <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Cantidad</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Precio</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($sale->items as $item)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900">
                                    {{ $item->product->name }}
                                    <span class="block text-xs text-gray-500">SKU: {{ $item->product->sku }}</span>
                                </td>
                                <td class="px-4 py-3 text-center text-sm text-gray-500">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right text-sm text-gray-500">$ {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-sm font-medium text-gray-900">$ {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4 flex items-center justify-between border-t border-gray-200 pt-4">
                    <span class="text-sm text-gray-500">Total</span>
                    <span class="text-2xl font-bold text-gray-900">$ {{ number_format($sale->total, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('sales.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Volver a ventas</a>
            </div>
        </div>
    </div>
</x-app-layout>