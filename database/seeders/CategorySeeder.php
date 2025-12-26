<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Medicine'],
            ['name' => 'Grocery'],
            ['name' => 'Electronics'],
            ['name' => 'Cosmetics'],
            ['name' => 'Kids Care'],
            ['name' => 'Baby Products'],
            ['name' => 'General Items'],
            ['name' => 'Snacks & Drinks'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category['name']], $category);
        }
    }
}
