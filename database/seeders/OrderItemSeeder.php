<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('order_items')->insert([
            [
                'order_id'   => 1, // Andi Pratama
                'menu_id'    => 1, // Pizza Cheese Beef
                'quantity'   => 2,
                'subtotal'   => 20000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id'   => 2, // Sari Dewi
                'menu_id'    => 2, // Pizza Cheese
                'quantity'   => 1,
                'subtotal'   => 10000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id'   => 2, // Sari Dewi
                'menu_id'    => 5, // Pizza Beef
                'quantity'   => 1,
                'subtotal'   => 18000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id'   => 3, // Budi Santoso
                'menu_id'    => 3, // Pizza Tomato
                'quantity'   => 1,
                'subtotal'   => 10000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}