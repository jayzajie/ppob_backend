<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create specific users to match the mockup
        $users = [
            ['name' => 'John Doe', 'email' => 'johndoe01@gmail.com'],
            ['name' => 'Paxton Blair', 'email' => 'paxtonblair02@gmail.com'],
            ['name' => 'Kaitlin Gregory', 'email' => 'kaitlingregory03@gmail.com'],
            ['name' => 'Rachel Oconnell', 'email' => 'racheloconnel04@gmail.com'],
            ['name' => 'Emery Cline', 'email' => 'tlantate05@gmail.com'],
        ];

        foreach ($users as $userData) {
            $user = \App\Models\User::firstOrCreate(
                ['email' => $userData['email']],
                ['name' => $userData['name'], 'password' => bcrypt('password')]
            );

            // Create transactions for each user
            \App\Models\Transaction::create([
                'user_id' => $user->id,
                'product_code' => 'PLNP' . rand(10000, 99999),
                'amount' => rand(10000, 100000),
                'payment_status' => 'terbayar',
                'payment_method' => 'Gopay',
                'status' => 'dibuat',
                'paid_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        // Add some "Tidak Terbayar" / "Ovo" / "Transfer Bank" examples
        $admin = \App\Models\User::where('email', 'admin@jaypay.com')->first();
        if ($admin) {
             \App\Models\Transaction::create([
                'user_id' => $admin->id,
                'product_code' => 'TRIP10000',
                'amount' => 10000,
                'payment_status' => 'tidak terbayar',
                'payment_method' => 'Ovo',
                'status' => 'diperbarui',
                'paid_at' => null,
            ]);
        }
    }
}
