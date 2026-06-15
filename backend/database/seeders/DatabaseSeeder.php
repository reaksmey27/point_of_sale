<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = [
            ['name' => 'Beverages', 'description' => 'Drinks and refreshments'],
            ['name' => 'Snacks', 'description' => 'Chips, candy and quick bites'],
            ['name' => 'Groceries', 'description' => 'Everyday grocery items'],
            ['name' => 'Electronics', 'description' => 'Small electronics and accessories'],
        ];

        foreach ($categories as $category) {
            $cat = Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );

            Product::factory()
                ->count(5)
                ->create(['category_id' => $cat->id]);
        }
    }
}
