<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name'       => 'Beef',
                'slug'       => 'beef',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Cheese',
                'slug'       => 'cheese',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Tomato',
                'slug'       => 'tomato',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Chicken',
                'slug'       => 'chicken',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Special',
                'slug'       => 'special',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}