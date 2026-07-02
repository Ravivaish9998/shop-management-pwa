<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Rice 25kg Bag',
            'sku' => 'RICE-25KG',
            'category' => 'Grains',
            'cost_price' => 1200,
            'selling_price' => 1500,
            'stock_quantity' => 50,
        ]);
    }
}
