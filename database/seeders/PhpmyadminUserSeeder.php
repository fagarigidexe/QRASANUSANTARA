<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PhpmyadminUserSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Kasir',
                'email' => 'kasir',
                'password' => Hash::make('12345678'),
                'role' => 'kasir',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
