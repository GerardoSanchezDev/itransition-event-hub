<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
        'Music',
        'Technology',
        'Art',
        'Sports',
        'Education',
    ];

    foreach ($categories as $category) {
        Category::create([
            'name' => $category,
            'slug' => Str::slug($category),
        ]);
    }
    }
}
