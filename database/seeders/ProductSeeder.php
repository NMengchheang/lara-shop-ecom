<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;


class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $fruits = Category::where('name', 'Fruits')->first();
        // $fruits = Category::where('name', 'Fruits')->first();
        // $bread = Category::where('name', 'Bread')->first();
        // $meat = Category::where('name', 'Meat')->first();
        $vegetables = Category::where('name', 'Vegetables')->first();

        $products = [
            [
                'name' => 'Parsley',
                'category_id' => $vegetables->id,
                'price' => 4.99,
                'image' => 'fruitables/img/vegetable-item-6.jpg',
                'description' => 'Fresh parsley leaves, ideal for garnishing and flavor.'],
            [
                'name' => 'Bell Pepper',
                'category_id' => $vegetables->id,
                'price' => 7.99,
                'image' => 'fruitables/img/vegetable-item-4.jpg',
                'description' => 'Colorful and crisp bell peppers packed with vitamins.'
            ],
            [
                'name' => 'Carrots',
                'category_id' => $vegetables->id,
                'price' => 3.49,
                'image' => 'fruitables/img/vegetable-item-8.jpg',
                'description' => 'Crunchy and sweet organic carrots, great for snacking or cooking.'
            ],
            [
                'name' => 'Spinach',
                'category_id' => $vegetables->id,
                'price' => 3.99,
                'image' => 'fruitables/img/vegetable-item-9.jpg',
                'description' => 'Fresh green organic spinach packed with iron and vitamins.'
            ],
            [
                'name' => 'Broccoli',
                'category_id' => $vegetables->id,
                'price' => 4.50,
                'image' => 'fruitables/img/vegetable-item-10.jpg',
                'description' => 'Crisp and healthy organic broccoli, perfect for steaming or stir-fry.'
            ],
            [
                'name' => 'Cucumber',
                'category_id' => $vegetables->id,
                'price' => 2.75,
                'image' => 'fruitables/img/vegetable-item-11.jpg',
                'description' => 'Cool and refreshing organic cucumbers, ideal for salads.'
            ],
            [
                'name' => 'Lettuce',
                'category_id' => $vegetables->id,
                'price' => 2.99,
                'image' => 'fruitables/img/vegetable-item-12.jpg',
                'description' => 'Crispy organic lettuce leaves for fresh salads and wraps.'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
