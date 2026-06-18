<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('orders')->insert([
            [
                'customer_name'    => 'Andi Pratama',
                'customer_phone'   => '08123456789',
                'customer_address' => 'Jl. Veteran No. 10, Makassar',
                'notes'            => 'Extra saus tomat',
                'status'           => 'delivered',
                'total_price'      => 20000,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'customer_name'    => 'Sari Dewi',
                'customer_phone'   => '08234567890',
                'customer_address' => 'Jl. Penghibur No. 5, Makassar',
                'notes'            => null,
                'status'           => 'confirmed',
                'total_price'      => 28000,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'customer_name'    => 'Budi Santoso',
                'customer_phone'   => '08345678901',
                'customer_address' => 'Jl. Perintis No. 3, Makassar',
                'notes'            => 'Tidak pakai pedas',
                'status'           => 'pending',
                'total_price'      => 10000,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ]);
    }
}