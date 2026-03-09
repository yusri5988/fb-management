<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->upsert([
            ['name' => 'Frozen Food', 'code' => 'FROZEN', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Beverages', 'code' => 'BEV', 'created_at' => now(), 'updated_at' => now()],
        ], ['code'], ['name', 'updated_at']);

        DB::table('units')->upsert([
            ['name' => 'Piece', 'code' => 'PCS', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Box', 'code' => 'BOX', 'created_at' => now(), 'updated_at' => now()],
        ], ['code'], ['name', 'updated_at']);

        DB::table('customers')->upsert([
            ['name' => 'Walk In Customer', 'phone' => null, 'email' => null, 'address' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cafe Demo', 'phone' => '0123456789', 'email' => 'demo@cafe.local', 'address' => 'Kuala Lumpur', 'created_at' => now(), 'updated_at' => now()],
        ], ['name'], ['phone', 'email', 'address', 'updated_at']);
    }
}
