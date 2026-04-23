<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categoryNames = ['Электроника', 'Одежда', 'Обувь', 'Спорт'];

        foreach ($categoryNames as $name) {
            $category = Category::create([
                'name' => $name,
            ]);

            Product::factory(4)->create([
                'category_id' => $category->id,
            ]);
        }
    }
}
