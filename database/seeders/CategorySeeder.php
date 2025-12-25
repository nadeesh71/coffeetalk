<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product; 

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $coffee = Category::create([
            'name' => 'Coffee',
            'description' => 'Premium coffee blends and espresso drinks'
        ]);

        $pastry = Category::create([
            'name' => 'Pastry',
            'description' => 'Freshly baked pastries and desserts'
        ]);

        // Create products for Pastry category
        Product::create([
            'category_id' => $pastry->id,
            'name' => 'Butter Croissant',
            'description' => 'Flaky, buttery croissant baked fresh daily',
            'price' => 2.75,
            'image' => 'croissant.jpg',
            'stock' => 50
        ]);

        Product::create([
            'category_id' => $pastry->id,
            'name' => 'Chocolate Muffin',
            'description' => 'Rich chocolate muffin with chocolate chips',
            'price' => 4.25,
            'image' => 'muffin.jpg',
            'stock' => 30
        ]);

        Product::create([
            'category_id' => $pastry->id,
            'name' => 'Blueberry Danish',
            'description' => 'Sweet danish pastry with blueberry filling',
            'price' => 3.50,
            'image' => 'danish.jpg',
            'stock' => 25
        ]);

        // Create products for Coffee category
        Product::create([
            'category_id' => $coffee->id,
            'name' => 'Espresso Blend',
            'description' => 'Bold and rich espresso blend, 250g bag',
            'price' => 18.50,
            'image' => 'espresso.jpg',
            'stock' => 100
        ]);

        Product::create([
            'category_id' => $coffee->id,
            'name' => 'House Roast',
            'description' => 'Our signature medium roast coffee, 500g bag',
            'price' => 15.00,
            'image' => 'house-roast.jpg',
            'stock' => 80
        ]);

        Product::create([
            'category_id' => $coffee->id,
            'name' => 'Colombian Arabica',
            'description' => 'Smooth Colombian arabica beans, 500g bag',
            'price' => 22.00,
            'image' => 'colombian.jpg',
            'stock' => 60
        ]);
    }
}