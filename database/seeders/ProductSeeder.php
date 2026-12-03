<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'administrador')->first();

        $catalog = [
            'Ropa deportiva' => [
                'description' => 'Licras, pantalonetas, enterizos y tops para entrenamiento.',
                'products' => [
                    ['sku' => 'RD-001', 'name' => 'Licra larga deportiva', 'purchase_price' => 38000, 'sale_price' => 75000, 'stock' => 25, 'min_stock' => 6],
                    ['sku' => 'RD-002', 'name' => 'Licra corta deportiva', 'purchase_price' => 22000, 'sale_price' => 45000, 'stock' => 30, 'min_stock' => 8],
                    ['sku' => 'RD-003', 'name' => 'Pantaloneta deportiva para dama', 'purchase_price' => 30000, 'sale_price' => 65000, 'stock' => 20, 'min_stock' => 5],
                    ['sku' => 'RD-004', 'name' => 'Enterizo deportivo', 'purchase_price' => 55000, 'sale_price' => 110000, 'stock' => 12, 'min_stock' => 4],
                    ['sku' => 'RD-005', 'name' => 'Top deportivo', 'purchase_price' => 18000, 'sale_price' => 38000, 'stock' => 3, 'min_stock' => 5],
                ],
            ],
            'Camisetas' => [
                'description' => 'Camisetas y esqueletos para uso diario y deportivo.',
                'products' => [
                    ['sku' => 'CA-001', 'name' => 'Camiseta básica de algodón', 'purchase_price' => 14000, 'sale_price' => 32000, 'stock' => 40, 'min_stock' => 10],
                    ['sku' => 'CA-002', 'name' => 'Camiseta dry-fit', 'purchase_price' => 20000, 'sale_price' => 45000, 'stock' => 18, 'min_stock' => 6],
                    ['sku' => 'CA-003', 'name' => 'Esqueleto deportivo', 'purchase_price' => 15000, 'sale_price' => 35000, 'stock' => 2, 'min_stock' => 6],
                ],
            ],
            'Accesorios' => [
                'description' => 'Complementos para entrenamiento y uso diario.',
                'products' => [
                    ['sku' => 'AC-001', 'name' => 'Medias deportivas (par)', 'purchase_price' => 6000, 'sale_price' => 15000, 'stock' => 50, 'min_stock' => 12],
                    ['sku' => 'AC-002', 'name' => 'Gorra deportiva', 'purchase_price' => 12000, 'sale_price' => 28000, 'stock' => 15, 'min_stock' => 5],
                    ['sku' => 'AC-003', 'name' => 'Termo 750 ml', 'purchase_price' => 14000, 'sale_price' => 30000, 'stock' => 0, 'min_stock' => 5],
                    ['sku' => 'AC-004', 'name' => 'Banda para el cabello', 'purchase_price' => 2500, 'sale_price' => 6000, 'stock' => 60, 'min_stock' => 15],
                ],
            ],
        ];

        foreach ($catalog as $categoryName => $group) {
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['description' => $group['description']]
            );

            foreach ($group['products'] as $data) {
                $product = Product::firstOrCreate(
                    ['sku' => $data['sku']],
                    $data + ['category_id' => $category->id, 'active' => true]
                );

                // El stock inicial queda registrado en el historial, igual que al crear un producto desde la app
                if ($product->wasRecentlyCreated && $product->stock > 0 && $admin) {
                    $product->stockMovements()->create([
                        'user_id' => $admin->id,
                        'type' => 'entrada',
                        'quantity' => $product->stock,
                        'reason' => 'Stock inicial',
                    ]);
                }
            }
        }
    }
}