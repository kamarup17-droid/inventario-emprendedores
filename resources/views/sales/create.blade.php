<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Nueva venta</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-4 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="rounded-md border border-amber-200 bg-amber-50 p-6 text-sm text-amber-800">
                    No hay productos activos con stock disponible. Registra una entrada de inventario primero.
                </div>
            @else
                <form method="POST" action="{{ route('sales.store') }}"
                      x-data="saleForm(@js($products), @js(old('items', [])))"
                      class="bg-white p-6 shadow-sm sm:rounded-lg">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <x-input-label for="customer_name" value="Cliente (opcional)" />
                            <x-text-input id="customer_name" name="customer_name" type="text" class="mt-1 block w-full"
                                :value="old('customer_name')" placeholder="Consumidor final" />
                        </div>

                        <div>
                            <x-input-label for="payment_method" value="Método de pago" />
                            <select id="payment_method" name="payment_method" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="efectivo" @selected(old('payment_method') === 'efectivo')>Efectivo</option>
                                <option value="transferencia" @selected(old('payment_method') === 'transferencia')>Transferencia</option>
                                <option value="tarjeta" @selected(old('payment_method') === 'tarjeta')>Tarjeta</option>
                            </select>
                        </div>
                    </div>

                    <h3 class="mt-8 text-sm font-semibold uppercase tracking-wider text-gray-500">Productos</h3>

                    <div class="mt-2">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="grid grid-cols-12 items-end gap-3 border-b border-gray-100 py-3">
                                <div class="col-span-12 sm:col-span-5">
                                    <label class="block text-xs font-medium text-gray-500">Producto</label>
                                    <select :name="`items[${index}][product_id]`" x-model="item.product_id" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Selecciona un producto</option>
                                        <template x-for="p in products" :key="p.id">
                                            <option :value="p.id" x-text="`${p.name} (${p.sku}) · stock ${p.stock}`"></option>
                                        </template>
                                    </select>
                                </div>

                                <div class="col-span-4 sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-500">Cantidad</label>
                                    <input type="number" min="1" :max="find(item.product_id)?.stock"
                                           :name="`items[${index}][quantity]`" x-model.number="item.quantity" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div class="col-span-4 sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-500">Precio</label>
                                    <p class="mt-1 py-2 text-sm text-gray-700" x-text="money(price(item))"></p>
                                </div>

                                <div class="col-span-3 sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-500">Subtotal</label>
                                    <p class="mt-1 py-2 text-sm font-semibold text-gray-900" x-text="money(subtotal(item))"></p>
                                </div>

                                <div class="col-span-1 text-right">
                                    <button type="button" @click="removeItem(index)" x-show="items.length > 1"
                                            class="py-2 text-sm text-red-600 hover:text-red-900">Quitar</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <button type="button" @click="addItem()"
                            class="mt-4 text-sm font-medium text-indigo-600 hover:text-indigo-900">
                        + Agregar otro producto
                    </button>

                    <div class="mt-6 flex items-center justify-between border-t border-gray-200 pt-4">
                        <span class="text-sm text-gray-500">Total a pagar</span>
                        <span class="text-2xl font-bold text-gray-900" x-text="money(total)"></span>
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        <x-primary-button>Registrar venta</x-primary-button>
                        <a href="{{ route('sales.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancelar</a>
                    </div>
                </form>

                <script>
                    function saleForm(products, oldItems) {
                        return {
                            products: products,
                            items: oldItems.length
                                ? oldItems.map(i => ({ product_id: String(i.product_id ?? ''), quantity: Number(i.quantity ?? 1) }))
                                : [{ product_id: '', quantity: 1 }],

                            addItem() {
                                this.items.push({ product_id: '', quantity: 1 });
                            },
                            removeItem(index) {
                                if (this.items.length > 1) this.items.splice(index, 1);
                            },
                            find(id) {
                                return this.products.find(p => String(p.id) === String(id));
                            },
                            price(item) {
                                const p = this.find(item.product_id);
                                return p ? Number(p.sale_price) : 0;
                            },
                            subtotal(item) {
                                return this.price(item) * Number(item.quantity || 0);
                            },
                            get total() {
                                return this.items.reduce((sum, item) => sum + this.subtotal(item), 0);
                            },
                            money(value) {
                                return '$ ' + new Intl.NumberFormat('es-CO', { maximumFractionDigits: 0 }).format(value);
                            },
                        };
                    }
                </script>
            @endif
        </div>
    </div>
</x-app-layout>