<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $concealedHinges = Category::where('name', 'Concealed Hinges')->first();
        $drawerKnobs = Category::where('name', 'Drawer Knobs')->first();
        $softCloseSlides = Category::where('name', 'Soft-close Slides')->first();

        $products = [
            [
                'name' => '110° Clip-on Soft-close Hinge',
                'description' => 'Nickel plated steel hinge for standard overlay doors. Silent closing system.',
                'price' => 4.50,
                'stock_quantity' => 500,
                'category_id' => $concealedHinges->id,
            ],
            [
                'name' => 'Brushed Brass Modern Knob',
                'description' => 'Sleek 30mm knob for kitchen cabinets and drawers. High-quality brass finish.',
                'price' => 7.20,
                'stock_quantity' => 200,
                'category_id' => $drawerKnobs->id,
            ],
            [
                'name' => '450mm Tandembox Runner',
                'description' => 'Full extension drawer runner with air-damped soft closing mechanism.',
                'price' => 25.99,
                'stock_quantity' => 100,
                'category_id' => $softCloseSlides->id,
            ],
            [
                'name' => 'Antique Bronze Shell Handle',
                'description' => 'Vintage style cup handle for dressers and office furniture. 96mm holes.',
                'price' => 5.80,
                'stock_quantity' => 150,
                'category_id' => $drawerKnobs->id,
            ],
            [
                'name' => 'Adjustable Plinth Foot',
                'description' => 'Black plastic furniture leg, height adjustable (100-150mm). Supports 450kg.',
                'price' => 1.25,
                'stock_quantity' => 1000,
                'category_id' => Category::where('name', 'Adjustable Legs')->first()->id,
            ],
        ];

        foreach ($products as $prod) {
            Product::create([
                'name' => $prod['name'],
                'slug' => Str::slug($prod['name']),
                'description' => $prod['description'],
                'price' => $prod['price'],
                'stock_quantity' => $prod['stock_quantity'],
                'category_id' => $prod['category_id'],
            ]);
        }
    }
}
