<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ApiProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\ApiProvider::updateOrCreate(
            ['name' => 'Digiflazz'],
            [
                'username' => 'mubipaD2dEJg',
                'api_key' => 'dev-4a0b55f0-0a1a-11f1-a8c2-39d242ae6f5f',
                'production_key' => 'prod-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx',
                'webhook_secret' => 'secret123',
                'mode' => 'development',
                'balance' => 0,
                'is_active' => true,
            ]
        );
    }
}
