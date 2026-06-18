<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('menus')->insert([
            [
                'category_id' => 1, // Beef
                'name'        => 'Pizza Cheese Beef',
                'description' => 'Extra beef cheese pizza with premium mozzarella.',
                'image_url'   => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&q=80',
                'price'       => 10000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'category_id' => 2, // Cheese
                'name'        => 'Pizza Cheese',
                'description' => 'Only cheese pizza, simple and delicious.',
                'image_url'   => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=400&q=80',
                'price'       => 10000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'category_id' => 3, // Tomato
                'name'        => 'Pizza Tomato',
                'description' => 'Fresh tomato pizza with house-made sauce.',
                'image_url'   => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=400&q=80',
                'price'       => 10000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'category_id' => 3, // Tomato
                'name'        => 'Pizza Tomato Cheese',
                'description' => 'Extra tomato and cheese pizza combination.',
                'image_url'   => 'https://images.unsplash.com/photo-1588315029754-2dd089d39a1a?w=400&q=80',
                'price'       => 10000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'category_id' => 1, // Beef
                'name'        => 'Pizza Beef',
                'description' => 'Spicy volcano sauce with double pepperoni and extra cheese.',
                'image_url'   => 'https://images.unsplash.com/photo-1628840042765-356cda07504e?w=400&q=80',
                'price'       => 18000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}