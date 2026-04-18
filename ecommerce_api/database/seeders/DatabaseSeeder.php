<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admins
        User::updateOrCreate(
            ['email' => 'admin@hardware.com'],
            [
                'name' => 'Admin Master',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        // 2. Call the Local Image Seeder
        $this->call(LocalImageSeeder::class);

        // 3. Optional: Create some random users with addresses for testing
        User::factory(5)->create()->each(function ($user) {
            Address::factory(rand(1, 2))->create(['user_id' => $user->id]);
        });
    }

}
