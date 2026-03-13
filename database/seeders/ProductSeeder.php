<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Pulsa
            ['code' => 'TELKOMP5000', 'name' => 'Telkomsel', 'description' => '5.000', 'price' => 7000, 'category' => 'Pulsa', 'status' => 'aktif', 'type' => 'daily'],
            ['code' => 'TRIP10000', 'name' => 'Tri', 'description' => '10.000', 'price' => 11000, 'category' => 'Pulsa', 'status' => 'aktif', 'type' => 'daily'],
            ['code' => 'XLP20000', 'name' => 'XL Axiata', 'description' => '20.000', 'price' => 25000, 'category' => 'Pulsa', 'status' => 'tidak aktif', 'type' => 'daily'],
            ['code' => 'AXISP30000', 'name' => 'Axis', 'description' => '30.000', 'price' => 31000, 'category' => 'Pulsa', 'status' => 'aktif', 'type' => 'daily'],
            ['code' => 'IM3P50000', 'name' => 'Indosat Ooredoo', 'description' => '50.000', 'price' => 50000, 'category' => 'Pulsa', 'status' => 'tidak aktif', 'type' => 'daily'],
            ['code' => 'SMARTFP100000', 'name' => 'Smartfren', 'description' => '100.000', 'price' => 101000, 'category' => 'Pulsa', 'status' => 'tidak aktif', 'type' => 'daily'],

            // Paket Data
            ['code' => 'TELKOM1GB1HR', 'name' => 'Telkomsel', 'description' => '1 GB 1 HR', 'price' => 13000, 'category' => 'Paket Data', 'status' => 'aktif', 'type' => 'daily'],
            ['code' => 'TRI2GB3HR', 'name' => 'Tri', 'description' => '2 GB 3 HR', 'price' => 10000, 'category' => 'Paket Data', 'status' => 'aktif', 'type' => 'daily'],
            ['code' => 'SMARTF3GB7HR', 'name' => 'Smartfren', 'description' => '3 GB 7 HR', 'price' => 20000, 'category' => 'Paket Data', 'status' => 'tidak aktif', 'type' => 'daily'],
            ['code' => 'XL4GB7HR', 'name' => 'XL Axiata', 'description' => '4 GB 7 HR', 'price' => 30000, 'category' => 'Paket Data', 'status' => 'aktif', 'type' => 'daily'],
            ['code' => 'AXIS5GB30HR', 'name' => 'Axis', 'description' => '5 GB 30 HR', 'price' => 40000, 'category' => 'Paket Data', 'status' => 'aktif', 'type' => 'daily'],
            ['code' => 'IM36GB30HR', 'name' => 'Indosat Ooredoo', 'description' => '6 GB 30 HR', 'price' => 50000, 'category' => 'Paket Data', 'status' => 'aktif', 'type' => 'daily'],

            // Top Up
            ['code' => 'OVOTU20000', 'name' => 'Ovo', 'description' => '20.000', 'price' => 21000, 'category' => 'Top Up', 'status' => 'aktif', 'type' => 'daily'],
            ['code' => 'SPAYTU10100', 'name' => 'Shopee Pay', 'description' => '10.100', 'price' => 11000, 'category' => 'Top Up', 'status' => 'aktif', 'type' => 'daily'],

            // Bills
            // Token Listrik
            ['code' => 'PLNP20000', 'name' => 'PLN', 'description' => '20.000', 'price' => 20000, 'category' => 'Token Listrik', 'status' => 'aktif', 'type' => 'bills'],
            ['code' => 'PLNP50000', 'name' => 'PLN', 'description' => '50.000', 'price' => 50000, 'category' => 'Token Listrik', 'status' => 'aktif', 'type' => 'bills'],
            ['code' => 'PLNP100000', 'name' => 'PLN', 'description' => '100.000', 'price' => 100000, 'category' => 'Token Listrik', 'status' => 'tidak aktif', 'type' => 'bills'],
            
            // Tagihan Air
            ['code' => 'PDAMT1C1', 'name' => 'PDAM', 'description' => '1C (0-10 m3)', 'price' => 81000, 'category' => 'Tagihan Air', 'status' => 'aktif', 'type' => 'bills'],
            ['code' => 'PDAMT2C2', 'name' => 'PDAM', 'description' => '2C (11-20 m3)', 'price' => 171000, 'category' => 'Tagihan Air', 'status' => 'tidak aktif', 'type' => 'bills'],
            ['code' => 'PDAMT2B3', 'name' => 'PDAM', 'description' => '2B (>20 m3)', 'price' => 243000, 'category' => 'Tagihan Air', 'status' => 'tidak aktif', 'type' => 'bills'],
            ['code' => 'PDAMT3A3', 'name' => 'PDAM', 'description' => '3A (>20 m3)', 'price' => 285000, 'category' => 'Tagihan Air', 'status' => 'aktif', 'type' => 'bills'],
            
            // Internet
            ['code' => 'IDHOME30MBPS', 'name' => 'Indihome', 'description' => '30 mbps', 'price' => 280000, 'category' => 'Internet Jitu', 'status' => 'tidak aktif', 'type' => 'bills'],
            ['code' => 'IDHOME50MBPS', 'name' => 'Indihome', 'description' => '50 mbps', 'price' => 595000, 'category' => 'Internet + Tv', 'status' => 'aktif', 'type' => 'bills'],
            ['code' => 'IDHOME100MBPS', 'name' => 'Indihome', 'description' => '100 mbps', 'price' => 965000, 'category' => 'Internet + Tv + Phone', 'status' => 'aktif', 'type' => 'bills'],

            // Education
            ['code' => 'ALTAPD1', 'name' => 'Alterra Academy', 'description' => 'Fundamental UI/UX', 'price' => 199000, 'category' => 'Fundamental Class', 'status' => 'aktif', 'type' => 'bills'],
            ['code' => 'ALTAPD2', 'name' => 'Alterra Academy', 'description' => 'BE with Golang', 'price' => 399000, 'category' => 'Online Class (/bln)', 'status' => 'aktif', 'type' => 'bills'],
            ['code' => 'ALTAPD3', 'name' => 'Alterra Academy', 'description' => 'BE with Java', 'price' => 399000, 'category' => 'Online Class (/bln)', 'status' => 'aktif', 'type' => 'bills'],
            ['code' => 'RGPD1', 'name' => 'Ruang Guru', 'description' => 'Ruang Belajar SMA/K', 'price' => 300000, 'category' => 'Online Class', 'status' => 'aktif', 'type' => 'bills'],
            ['code' => 'RGPD2', 'name' => 'Ruang Guru', 'description' => 'RB Family SMA/K', 'price' => 999000, 'category' => 'Online Class', 'status' => 'aktif', 'type' => 'bills'],

            // Entertainment
            // Games
            ['code' => 'ML86', 'name' => 'Mobile Legends', 'description' => '86 Diamonds', 'price' => 19000, 'category' => 'Games', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'ML172', 'name' => 'Mobile Legends', 'description' => '172 Diamonds', 'price' => 37000, 'category' => 'Games', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'ML344', 'name' => 'Mobile Legends', 'description' => '344 Diamonds', 'price' => 73000, 'category' => 'Games', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'ML706', 'name' => 'Mobile Legends', 'description' => '706 Diamonds', 'price' => 145000, 'category' => 'Games', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'FF70', 'name' => 'Free Fire', 'description' => '70 Diamonds', 'price' => 10000, 'category' => 'Games', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'FF140', 'name' => 'Free Fire', 'description' => '140 Diamonds', 'price' => 20000, 'category' => 'Games', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'FF355', 'name' => 'Free Fire', 'description' => '355 Diamonds', 'price' => 50000, 'category' => 'Games', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'FF720', 'name' => 'Free Fire', 'description' => '720 Diamonds', 'price' => 100000, 'category' => 'Games', 'status' => 'aktif', 'type' => 'entertainment'],

            // Streaming (Vidio & Netflix from screenshot)
            ['code' => 'VIDIOS30HR', 'name' => 'Vidio', 'description' => 'Platinum 30 Days', 'price' => 30000, 'category' => 'Streaming', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'VIDIOS30HRF1', 'name' => 'Vidio', 'description' => '30 Days Platinum + F1', 'price' => 54000, 'category' => 'Streaming', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'VIDIOSMWORLD1', 'name' => 'Vidio', 'description' => 'World Cup Mobile', 'price' => 65000, 'category' => 'Streaming', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'VIDIOSDIAMOND', 'name' => 'Vidio', 'description' => 'Diamond All Screen', 'price' => 87000, 'category' => 'Streaming', 'status' => 'tidak aktif', 'type' => 'entertainment'],
            ['code' => 'VIDIOSMWORLD2', 'name' => 'Vidio', 'description' => 'World Cup All Screen', 'price' => 98000, 'category' => 'Streaming', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'VIDIOS1TH', 'name' => 'Vidio', 'description' => 'Platinum 12 Months', 'price' => 220000, 'category' => 'Streaming', 'status' => 'aktif', 'type' => 'entertainment'],
            
            ['code' => 'NETFLIXS1BLNM', 'name' => 'Netflix', 'description' => '1 Month Mobile', 'price' => 54000, 'category' => 'Streaming', 'status' => 'tidak aktif', 'type' => 'entertainment'],
            ['code' => 'NETFLIXS1BLNB', 'name' => 'Netflix', 'description' => '1 Month Basic', 'price' => 120000, 'category' => 'Streaming', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'NETFLIX1BLNS', 'name' => 'Netflix', 'description' => '1 Month Standard', 'price' => 153000, 'category' => 'Streaming', 'status' => 'aktif', 'type' => 'entertainment'],
            ['code' => 'NETFLIXS1BLNP', 'name' => 'Netflix', 'description' => '1 Month Premium', 'price' => 186000, 'category' => 'Streaming', 'status' => 'aktif', 'type' => 'entertainment'],
        ];

        foreach ($products as $product) {
            \App\Models\Product::firstOrCreate(
                ['code' => $product['code']],
                $product
            );
        }
    }
}
