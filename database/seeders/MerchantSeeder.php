<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MerchantSeeder extends Seeder
{
    public function run(): void
    {
        // Merchants
        DB::table('merchants')->insert([
            [
                'name' => 'Alpha Mart',
                'email' => 'alpha@merchant.local',
                'password_hash' => Hash::make('alpha123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Beta Shop',
                'email' => 'beta@merchant.local',
                'password_hash' => Hash::make('beta123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Ambil id merchant (asumsi baru insert)
        $alphaId = DB::table('merchants')->where('email', 'alpha@merchant.local')->value('id');
        $betaId  = DB::table('merchants')->where('email', 'beta@merchant.local')->value('id');

        // Transactions dummy
        for ($i = 1; $i <= 30; $i++) {
            $mid = ($i % 2 === 0) ? $alphaId : $betaId;

            DB::table('transactions')->insert([
                'merchant_id' => $mid,
                'rrn' => 'RRN' . str_pad((string)$i, 8, '0', STR_PAD_LEFT),
                'amount' => rand(1000, 500000) / 100, // 10.00 - 5000.00
                'card_mask' => '4111-****-****-' . str_pad((string)rand(0, 9999), 4, '0', STR_PAD_LEFT),
                'transaction_time' => now()->subDays(rand(0, 60)),
                'status' => 'SETTLED',
                'note' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
