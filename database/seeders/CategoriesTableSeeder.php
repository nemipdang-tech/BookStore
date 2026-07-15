<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesTableSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Animal Book',
            'Children Books', 
            'Computer science Book',
            'Detective Book',
            'Horror Book',
            'Religion Book'
        ];

        foreach ($categories as $name) {
            if (!Category::where('category_name', $name)->exists()) {
                Category::create(['category_name' => $name]);
                $this->command->info("Created category: $name");
            }
        }

        $this->command->info('✅ Categories seeded successfully!');
    }
}