<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admins')->updateOrInsert(
            ['email' => 'admin@bank.local'],
            [
                'name' => 'Bank Admin',
                'password_hash' => Hash::make('admin123'),
                'role' => 'BANK_ADMIN',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('admins')->updateOrInsert(
            ['email' => 'auditor@bank.local'],
            [
                'name' => 'Auditor',
                'password_hash' => Hash::make('auditor123'),
                'role' => 'AUDITOR',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
