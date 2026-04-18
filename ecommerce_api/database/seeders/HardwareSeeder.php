<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HardwareSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'name' => 'Charnières',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee24621dd184?auto=format&fit=crop&w=800&q=80',
                'products' => [
                    [
                        'name' => 'Charnière Invisible 110° avec Amortisseur',
                        'description' => 'Charnière clipsable haut de gamme avec système de fermeture douce intégré. Finition acier nickelé.',
                        'price' => 450.00,
                        'stock' => 1500,
                        'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=800&q=80'
                    ],
                    [
                        'name' => 'Charnière Piano 1800mm INOX',
                        'description' => 'Charnière continue en acier inoxydable, idéale pour les coffres et les grandes portes.',
                        'price' => 2800.00,
                        'stock' => 120,
                        'image' => 'https://images.unsplash.com/photo-1590659664531-92576cc09569?auto=format&fit=crop&w=800&q=80'
                    ],
                    [
                        'name' => 'Charnière Pivot pour Porte en Verre',
                        'description' => 'Design élégant pour vitrines sans cadre. Finition chrome brillant.',
                        'price' => 1250.00,
                        'stock' => 300,
                        'image' => 'https://images.unsplash.com/photo-1517646281044-ad2e37963660?auto=format&fit=crop&w=800&q=80'
                    ],
                ]
            ],
            [
                'name' => 'Coulisses de Tiroir',
                'image' => 'https://images.unsplash.com/photo-1558444452-20510978b27d?auto=format&fit=crop&w=800&q=80',
                'products' => [
                    [
                        'name' => 'Coulisse à Billes Extraction Totale 450mm',
                        'description' => 'Glissière robuste avec amortisseur silencieux. Capacité de charge 45kg.',
                        'price' => 3200.00,
                        'stock' => 500,
                        'image' => 'https://images.unsplash.com/photo-1520699049698-acd2fccb8cc8?auto=format&fit=crop&w=800&q=80'
                    ],
                    [
                        'name' => 'Coulisse Invisible Undermount 500mm',
                        'description' => 'Système de guidage invisible pour un design épuré. Fermeture synchronisée.',
                        'price' => 4500.00,
                        'stock' => 250,
                        'image' => 'https://images.unsplash.com/photo-1534073828943-f801091bb18c?auto=format&fit=crop&w=800&q=80'
                    ],
                ]
            ],
            [
                'name' => 'Poignées et Boutons',
                'image' => 'https://images.unsplash.com/photo-1622396481328-9b1b78cdd9fd?auto=format&fit=crop&w=800&q=80',
                'products' => [
                    [
                        'name' => 'Poignée Pont Laiton Brossé 160mm',
                        'description' => 'Poignée contemporaine élégante pour cuisines de luxe.',
                        'price' => 850.00,
                        'stock' => 800,
                        'image' => 'https://images.unsplash.com/photo-1622396481328-9b1b78cdd9fd?auto=format&fit=crop&w=800&q=80'
                    ],
                    [
                        'name' => 'Bouton de Meuble Noir Mat T-Bar',
                        'description' => 'Style industriel minimaliste en alliage de zinc.',
                        'price' => 450.00,
                        'stock' => 1200,
                        'image' => 'https://images.unsplash.com/photo-1562664348-18e404b90be8?auto=format&fit=crop&w=800&q=80'
                    ],
                    [
                        'name' => 'Poignée Coquille Vintage Bronze',
                        'description' => 'Idéal pour les meubles de style classique ou champêtre.',
                        'price' => 650.00,
                        'stock' => 400,
                        'image' => 'https://images.unsplash.com/photo-1591825729269-caeb344f6df2?auto=format&fit=crop&w=800&q=80'
                    ],
                ]
            ],
            [
                'name' => 'Systèmes d\'Étagères',
                'image' => 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=800&q=80',
                'products' => [
                    [
                        'name' => 'Support d\'Étagère Invisible',
                        'description' => 'Console robuste pour étagères flottantes en bois.',
                        'price' => 1100.00,
                        'stock' => 600,
                        'image' => 'https://images.unsplash.com/photo-1588854337221-4cfb30536c4b?auto=format&fit=crop&w=800&q=80'
                    ],
                    [
                        'name' => 'Crémaillère Double Perforation 2000mm',
                        'description' => 'Système modulable pour rangement garage ou dressing. Acier laqué blanc.',
                        'price' => 1800.00,
                        'stock' => 200,
                        'image' => 'https://images.unsplash.com/photo-1624623277684-2f22b826f5d1?auto=format&fit=crop&w=800&q=80'
                    ],
                ]
            ],
        ];

        foreach ($catalog as $catData) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($catData['name'])],
                [
                    'name' => $catData['name'],
                    'image' => $catData['image']
                ]
            );

            foreach ($catData['products'] as $prodData) {
                $product = Product::updateOrCreate(
                    ['slug' => Str::slug($prodData['name'])],
                    [
                        'name' => $prodData['name'],
                        'description' => $prodData['description'],
                        'price' => $prodData['price'],
                        'stock_quantity' => $prodData['stock'],
                        'category_id' => $category->id,
                    ]
                );

                ProductImage::updateOrCreate(
                    ['product_id' => $product->id, 'is_primary' => true],
                    ['image_path' => $prodData['image']]
                );
            }
        }
    }
}
