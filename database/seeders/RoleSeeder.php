<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $roles = [
            ['name' => 'Administrator', 'slug' => 'administrator', 'description' => 'Full system access'],
            ['name' => 'Owner', 'slug' => 'owner', 'description' => 'Business owner'],
            ['name' => 'Kasir', 'slug' => 'kasir', 'description' => 'Cashier role'],
            ['name' => 'Finance', 'slug' => 'finance', 'description' => 'Financial operations'],
            ['name' => 'Gudang', 'slug' => 'gudang', 'description' => 'Warehouse operations'],
        ];

        $rows = array_map(function ($r) use ($now) {
            return array_merge($r, ['created_at' => $now, 'updated_at' => $now]);
        }, $roles);

        DB::table('roles')->upsert(
            $rows,
            ['slug'],
            ['name', 'description', 'updated_at']
        );
    }
}

