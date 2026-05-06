<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Snacks', 'Beverages', 'Chocolates', 'Others'];
        
        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category]);
        }
    }
}
