<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Registrar movimiento</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('stock-movements.store') }}"
                      x-data="{
                          type: '{{ old('type', 'entrada') }}',
                          product: '{{ old('product_id', $selectedProduct) }}',
                          stocks: @js($products->pluck('stock', 'id'))
                      }">
                    @csrf

                    <div>
                        <x-input-label for="product_id" value="Producto" />
                        <select id="product_id" name="product_id" x-model="product" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Selecciona un producto</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->sku }})</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-sm text-gray-500" x-show="product">
                            Stock actual: <strong x-text="stocks[product] ?? '—'"></strong>
                        </p>
                        <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="type" value="Tipo de movimiento" />
                        <select id="type" name="type" x-model="type" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="entrada">Entrada (compra o reposición)</option>
                            <option value="salida">Salida (daño, merma o uso interno)</option>
                            <option value="ajuste">Ajuste (corrección por conteo físico)</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <label for="quantity" class="block text-sm font-medium text-gray-700"
                               x-text="type === 'ajuste' ? 'Stock contado (cantidad real en inventario)' : 'Cantidad'">
                            Cantidad
                        </label>
                        <input id="quantity" name="quantity" type="number" required
                               :min="type === 'ajuste' ? 0 : 1"
                               value="{{ old('quantity') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <p class="mt-1 text-xs text-gray-500" x-show="type === 'entrada'">Se sumará al stock actual.</p>
                        <p class="mt-1 text-xs text-gray-500" x-show="type === 'salida'">Se restará del stock actual.</p>
                        <p class="mt-1 text-xs text-gray-500" x-show="type === 'ajuste'">
                            El stock quedará exactamente en este valor y se registrará la diferencia.
                        </p>
                        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <label for="reason" class="block text-sm font-medium text-gray-700">
                            Motivo <span class="text-gray-400" x-show="type === 'ajuste'">(obligatorio en ajustes)</span>
                        </label>
                        <input id="reason" name="reason" type="text" maxlength="255"
                               value="{{ old('reason') }}"
                               placeholder="Ej: compra a proveedor, producto dañado, conteo mensual"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        <x-primary-button>Registrar movimiento</x-primary-button>
                        <a href="{{ route('stock-movements.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>