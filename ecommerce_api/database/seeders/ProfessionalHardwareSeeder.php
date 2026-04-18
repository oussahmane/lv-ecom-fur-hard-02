<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProfessionalHardwareSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Core Categories
        $categories = [
            [
                'name' => 'Concealed Hinges',
                'description' => 'High-quality cabinet hinges for modern furniture.',
            ],
            [
                'name' => 'Decorative Knobs',
                'description' => 'Luxury pulls and knobs in various finishes.',
            ],
            [
                'name' => 'Drawer Runners',
                'description' => 'Precision soft-close and full extension slides.',
            ],
            [
                'name' => 'Support Brackets',
                'description' => 'Heavy-duty steel shelf and furniture supports.',
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                ['name' => $cat['name'], 'description' => $cat['description']]
            );
        }

        $hingeCat = Category::where('name', 'Concealed Hinges')->first();
        $knobCat = Category::where('name', 'Decorative Knobs')->first();
        $slideCat = Category::where('name', 'Drawer Runners')->first();
        $bracketCat = Category::where('name', 'Support Brackets')->first();

        // 2. Create Professional Products
        $products = [
            [
                'name' => 'Premium Soft-close 110° Hinge',
                'description' => 'Clip-on concealed hinge with integrated dampening for silent closing. Nickel-plated steel.',
                'price' => 550.00,
                'stock_quantity' => 1200,
                'category_id' => $hingeCat->id,
                'image' => 'hinge.png'
            ],
            [
                'name' => 'Luxury Brushed Brass Round Knob',
                'description' => 'Solid brass decorative knob with a modern brushed finish. Perfect for kitchen cabinets.',
                'price' => 850.00,
                'stock_quantity' => 450,
                'category_id' => $knobCat->id,
                'image' => 'knob.png'
            ],
            [
                'name' => 'Full Extension Soft-close Runner 450mm',
                'description' => 'Precision ball-bearing drawer slide with 45kg load capacity and soft-close mechanism.',
                'price' => 2450.00,
                'stock_quantity' => 200,
                'category_id' => $slideCat->id,
                'image' => 'slide.png'
            ],
            [
                'name' => 'Industrial Steel Shelf Bracket',
                'description' => 'Heavy-duty L-shaped support bracket for floating shelves. Black powder-coated finish.',
                'price' => 1200.00,
                'stock_quantity' => 600,
                'category_id' => $bracketCat->id,
                'image' => 'bracket.png'
            ],
            [
                'name' => 'Inset Cabinet Hinge - 95°',
                'description' => 'Specialized hinge for inset cabinet doors. Professional grade durability.',
                'price' => 480.00,
                'stock_quantity' => 800,
                'category_id' => $hingeCat->id,
                'image' => 'hinge.png'
            ],
            [
                'name' => 'Modern Matte Black Square Handle',
                'description' => 'Minimalist T-bar handle for drawers and doors. Zinc alloy construction.',
                'price' => 720.00,
                'stock_quantity' => 900,
                'category_id' => $knobCat->id,
                'image' => 'knob.png'
            ],
        ];

        foreach ($products as $prod) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($prod['name'])],
                [
                    'name' => $prod['name'],
                    'description' => $prod['description'],
                    'price' => $prod['price'],
                    'stock_quantity' => $prod['stock_quantity'],
                    'category_id' => $prod['category_id'],
                ]
            );

            // Link Image
            if (isset($prod['image'])) {
                ProductImage::updateOrCreate(
                    ['product_id' => $product->id],
                    ['image_path' => 'products/' . $prod['image']]
                );
            }
        }
    }
}
