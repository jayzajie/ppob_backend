<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DigiflazzService;
use Illuminate\Support\Facades\Log;

class TestDigiflazz extends Command
{
    protected $signature = 'digiflazz:test {action}'; // action: balance, sync
    protected $description = 'Test Digiflazz integration';

    public function handle(DigiflazzService $service)
    {
        $action = $this->argument('action');

        if ($action === 'balance') {
            try {
                $balance = $service->checkBalance();
                $this->info("Current Balance: " . $balance);
            } catch (\Exception $e) {
                $this->error($e->getMessage());
            }
        } elseif ($action === 'sync') {
            try {
                $count = $service->syncProducts();
                $this->info("Synced $count products.");
            } catch (\Exception $e) {
                $this->error($e->getMessage());
            }
        } else {
            $this->error("Unknown action. Use 'balance' or 'sync'.");
        }
    }
}
