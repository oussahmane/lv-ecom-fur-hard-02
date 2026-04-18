<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class LocalImageSeeder extends Seeder
{
    public function run(): void
    {
        $baseSourcePath = 'C:\Users\enigma\Pictures';
        $targetPath = public_path('storage/products');

        if (!File::exists($targetPath)) {
            File::makeDirectory($targetPath, 0755, true);
        }

        // 1. Define Categories from PNG files
        $pngPath = $baseSourcePath . '\png\Furniture Hardware';
        $categories = [];
        
        if (File::exists($pngPath)) {
            $pngFiles = File::files($pngPath);
            foreach ($pngFiles as $file) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                if (in_array($filename, ['1', '2', '3', 'handle', 'hold', 'screw', 'suspension'])) continue;

                $name = ucwords(str_replace('-', ' ', $filename));
                $category = Category::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name]
                );
                
                // Copy category image
                $catImgName = 'cat_' . $file->getFilename();
                File::copy($file->getRealPath(), $targetPath . '/' . $catImgName);
                $category->update(['image' => 'products/' . $catImgName]);
                
                $categories[$filename] = $category;
            }
        }

        // Add some default categories if png folder was empty or missing some
        $defaultCats = [
            'poignees-boutons' => 'Poignées et Boutons',
            'glissieres-coulisses' => 'Glissières et Coulisses',
            'visserie-fixations' => 'Visserie et Fixations',
            'serrures-securite' => 'Serrures et Sécurité',
        ];

        foreach ($defaultCats as $slug => $name) {
            if (!isset($categories[$slug])) {
                $categories[$slug] = Category::updateOrCreate(
                    ['slug' => $slug],
                    ['name' => $name]
                );
            }
        }

        // 2. Process Product Images (JPG and JPEG)
        $imageFolders = [
            $baseSourcePath . '\jpg\Furniture Hardware',
            $baseSourcePath . '\jpeg\Furniture Hardware'
        ];

        foreach ($imageFolders as $folder) {
            if (!File::exists($folder)) continue;

            $files = File::files($folder);
            foreach ($files as $file) {
                $filename = $file->getFilename();
                $cleanName = pathinfo($filename, PATHINFO_FILENAME);
                
                // Clean up name (remove social media IDs if any)
                if (preg_match('/^\d+_\d+_\d+_n$/', $cleanName)) {
                    $cleanName = "Hardware Product " . Str::random(5);
                } else {
                    $cleanName = ucwords(str_replace(['-', '_', '.'], ' ', $cleanName));
                    // Remove numeric suffixes or extensions from name
                    $cleanName = preg_replace('/\d+x\d+$/i', '', $cleanName);
                    $cleanName = trim($cleanName);
                }

                // Determine category based on name or random
                $assignedCategory = $this->determineCategory($cleanName, $categories);

                $product = Product::forceCreate([
                    'name' => $cleanName,
                    'slug' => Str::slug($cleanName) . '-' . Str::random(5),
                    'description' => "Qualité premium pour vos meubles. " . $cleanName . " durable et élégant.",
                    'price' => rand(200, 8500),
                    'stock_quantity' => rand(10, 500),
                    'category_id' => $assignedCategory->id,
                ]);

                // Copy product image
                $newFilename = $product->slug . '.' . $file->getExtension();
                File::copy($file->getRealPath(), $targetPath . '/' . $newFilename);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'products/' . $newFilename,
                    'is_primary' => true
                ]);
            }
        }
    }

    private function determineCategory($name, $categories)
    {
        $nameLower = strtolower($name);
        
        if (str_contains($nameLower, 'poignee') || str_contains($nameLower, 'bouton') || str_contains($nameLower, 'handle')) {
            return $categories['poignees-boutons'] ?? array_values($categories)[0];
        }
        if (str_contains($nameLower, 'vis') || str_contains($nameLower, 'screw') || str_contains($nameLower, 'fixation')) {
            return $categories['visserie-fixations'] ?? array_values($categories)[0];
        }
        if (str_contains($nameLower, 'glissiere') || str_contains($nameLower, 'coulisse')) {
            return $categories['glissieres-coulisses'] ?? array_values($categories)[0];
        }
        if (str_contains($nameLower, 'serrure') || str_contains($nameLower, 'lock')) {
            return $categories['serrures-securite'] ?? array_values($categories)[0];
        }
        
        // Default to random category if no match
        $allCats = array_values($categories);
        return $allCats[array_rand($allCats)];
    }
}
