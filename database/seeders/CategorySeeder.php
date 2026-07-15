<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Alternative Therapy Book',
            'Animal Book',
            'Business Book',
            'Children Books',
            'Computer science Book',
            'Detective Book',
            'Engineering Book',
            'Horror Book',
            'Religion Book',
            'Self Improvement Book',
            'Sport Book'
        ];

        foreach ($categories as $category) {
            Category::create([
                'category_name' => $category
            ]);
        }
    }
}