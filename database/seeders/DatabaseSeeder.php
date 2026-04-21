<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
       
        $categories = Category::factory()->count(20)->create();


        Product::factory()->count(5000)->create([
            'category_id' => fn() => $categories->random()->id,
        ]);
    }
}