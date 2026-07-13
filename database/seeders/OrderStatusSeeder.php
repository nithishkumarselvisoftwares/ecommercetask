<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderStatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('order_statuses')->upsert(
            [
                ['id' => 1, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
                ['id' => 2, 'status' => 'confirmed', 'created_at' => now(), 'updated_at' => now()],
                ['id' => 3, 'status' => 'processing', 'created_at' => now(), 'updated_at' => now()],
                ['id' => 4, 'status' => 'shipped', 'created_at' => now(), 'updated_at' => now()],
                ['id' => 5, 'status' => 'delivered', 'created_at' => now(), 'updated_at' => now()],
                ['id' => 6, 'status' => 'cancelled', 'created_at' => now(), 'updated_at' => now()],
            ],
            ['id'],
            ['status', 'updated_at'],
        );
    }
}
