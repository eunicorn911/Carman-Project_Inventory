<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $supplier = Supplier::create([
            'name' => 'Default Supplier',
            'email' => 'supplier@example.com',
            'phone' => '123-456-7890',
        ]);

        for ($i = 1; $i <= 10; $i++) {
            $product = Product::create([
                'name' => 'Product ' . $i,
                'description' => 'Description for product ' . $i,
                'price' => rand(10000, 50000) / 100,
                'supplier_id' => $supplier->id,
            ]);

            Inventory::create([
                'product_id' => $product->id,
                'quantity' => rand(1, 50),
            ]);
        }
    }
}

