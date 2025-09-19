<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Item::create([
            'name' => 'Iced Latte',
            'price' => 3500,
            'category' => 'Drinks',
            'image' => 'uploads/latte.jpg'
        ]);
    }
}
