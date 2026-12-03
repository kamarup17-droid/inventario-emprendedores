<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventarioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite(); // las pruebas no necesitan los estilos compilados
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'administrador']);
    }

    private function seller(): User
    {
        return User::factory()->create(['role' => 'vendedor']);
    }

    private function product(int $stock = 10): Product
    {
        $category = Category::firstOrCreate(['name' => 'Ropa deportiva']);

        return Product::create([
            'category_id' => $category->id,
            'sku' => 'SKU-' . uniqid(),
            'name' => 'Licra de prueba',
            'purchase_price' => 20000,
            'sale_price' => 40000,
            'stock' => $stock,
            'min_stock' => 2,
            'active' => true,
        ]);
    }

    public function test_un_invitado_es_redirigido_al_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_el_dashboard_carga_para_el_administrador(): void
    {
        $this->actingAs($this->admin())->get('/dashboard')->assertOk();
    }

    public function test_el_vendedor_no_puede_gestionar_categorias(): void
    {
        $this->actingAs($this->seller())->get('/categories')->assertForbidden();
    }

    public function test_el_vendedor_no_puede_gestionar_usuarios(): void
    {
        $this->actingAs($this->seller())->get('/users')->assertForbidden();
    }

    public function test_el_administrador_puede_crear_una_categoria(): void
    {
        $this->actingAs($this->admin())
            ->post('/categories', ['name' => 'Accesorios'])
            ->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['name' => 'Accesorios']);
    }

    public function test_una_venta_descuenta_el_stock_y_registra_el_movimiento(): void
    {
        $product = $this->product(stock: 10);

        $this->actingAs($this->seller())->post('/sales', [
            'payment_method' => 'efectivo',
            'items' => [['product_id' => $product->id, 'quantity' => 3]],
        ])->assertRedirect();

        $this->assertSame(7, $product->fresh()->stock);
        $this->assertDatabaseHas('sales', ['invoice_number' => 'FAC-000001', 'total' => 120000]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'salida',
            'quantity' => 3,
        ]);
    }

    public function test_no_se_puede_vender_mas_que_el_stock_disponible(): void
    {
        $product = $this->product(stock: 2);

        $this->actingAs($this->seller())->post('/sales', [
            'payment_method' => 'efectivo',
            'items' => [['product_id' => $product->id, 'quantity' => 5]],
        ])->assertSessionHasErrors('items');

        $this->assertSame(2, $product->fresh()->stock);
        $this->assertDatabaseCount('sales', 0);
    }

    public function test_una_salida_manual_mayor_al_stock_es_rechazada(): void
    {
        $product = $this->product(stock: 3);

        $this->actingAs($this->admin())->post('/stock-movements', [
            'product_id' => $product->id,
            'type' => 'salida',
            'quantity' => 10,
        ])->assertSessionHasErrors('quantity');

        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_el_vendedor_no_puede_ver_ventas_de_otro_usuario(): void
    {
        $sale = Sale::create([
            'invoice_number' => 'FAC-TEST',
            'user_id' => $this->seller()->id,
            'payment_method' => 'efectivo',
            'total' => 0,
        ]);

        $this->actingAs($this->seller())->get("/sales/{$sale->id}")->assertForbidden();
    }
}