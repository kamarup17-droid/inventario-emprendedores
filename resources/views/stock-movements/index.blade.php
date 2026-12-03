<x-app-layout>
    @php $isAdmin = auth()->user()->isAdmin(); @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Movimientos de inventario</h2>

            @if ($isAdmin)
                <a href="{{ route('stock-movements.create') }}"
                   class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-gray-700">
                    Registrar movimiento
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-flash-messages />

            <form method="GET" action="{{ route('stock-movements.index') }}"
                  class="mb-4 grid grid-cols-1 gap-3 rounded-lg bg-white p-4 shadow-sm sm:grid-cols-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Buscar por producto o SKU..."
                       class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:col-span-2">

                <select name="type"
                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Todos los tipos</option>
                    <option value="entrada" @selected(request('type') === 'entrada')>Entradas</option>
                    <option value="salida" @selected(request('type') === 'salida')>Salidas</option>
                    <option value="ajuste" @selected(request('type') === 'ajuste')>Ajustes</option>
                </select>

                <div class="flex items-center gap-2">
                    <x-primary-button>Filtrar</x-primary-button>
                    <a href="{{ route('stock-movements.index') }}" class="px-2 text-sm text-gray-600 hover:text-gray-900">Limpiar</a>
                </div>
            </form>

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Producto</th>
                            <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Tipo</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Cantidad</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Motivo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Registrado por</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($movements as $movement)
                            @php
                                $signed = $movement->signed_quantity;
                                $badge = match ($movement->type) {
                                    'entrada' => 'bg-green-100 text-green-800',
                                    'salida' => 'bg-red-100 text-red-800',
                                    default => 'bg-amber-100 text-amber-800',
                                };
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $movement->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $movement->product->name }}</div>
                                    <div class="text-xs text-gray-500">SKU: {{ $movement->product->sku }}</div>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge }}">
                                        {{ ucfirst($movement->type) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold {{ $signed >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                    {{ $signed > 0 ? '+' : '' }}{{ $signed }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">{{ $movement->reason ?? '—' }}</td>

                                <td class="px-6 py-4 text-sm text-gray-500">{{ $movement->user->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                    No hay movimientos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $movements->links() }}
            </div>
        </div>
    </div>
</x-app-layout>