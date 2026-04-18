<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Hinges', // Charnières
                'children' => ['Concealed Hinges', 'Piano Hinges', 'Butt Hinges', 'Glass Door Hinges']
            ],
            [
                'name' => 'Handles & Knobs', // Poignées et Boutons
                'children' => ['Cabinet Pulls', 'Drawer Knobs', 'Recessed Handles', 'Edge Pulls']
            ],
            [
                'name' => 'Drawer Systems', // Systèmes de Tiroirs
                'children' => ['Soft-close Slides', 'Push-to-open Slides', 'Full Extension Runners']
            ],
            [
                'name' => 'Locks & Latches', // Serrures et Verrous
                'children' => ['Cam Locks', 'Magnetic Latches', 'Push Locks', 'Wardrobe Locks']
            ],
            [
                'name' => 'Furniture Legs', // Pieds de Meuble
                'children' => ['Adjustable Legs', 'Sofa Feet', 'Table Legs', 'Casters']
            ],
        ];

        foreach ($categories as $cat) {
            $parent = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
            ]);

            foreach ($cat['children'] as $childName) {
                Category::create([
                    'name' => $childName,
                    'slug' => Str::slug($childName),
                    'parent_id' => $parent->id,
                ]);
            }
        }
    }
}
