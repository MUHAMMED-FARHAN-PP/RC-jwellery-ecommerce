<?php

namespace App\Console\Commands;

use App\Models\Setting;
use App\Services\BullionRateService;
use Illuminate\Console\Command;

class SyncBullionRatesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bullion:sync-rates {--force : Force sync even if gold rate mode is set to manual}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch live Kerala bullion market spot rates (AKGSMA benchmark) and calculate consumer rates with store charges';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $force = (bool) $this->option('force');
        $mode = Setting::get('gold_rate_mode', 'automation');

        if ($mode === 'manual' && !$force) {
            $this->warn('Gold rate mode is currently set to MANUAL.');
            $this->line('Automated bullion sync skipped to protect manual rates. Use --force to sync anyway.');
            return Command::SUCCESS;
        }

        $this->info('Connecting to ponn.in Kerala Gold Rate API feed (https://ponn.in/kerala_gold_rate_today.json)...');

        $res = BullionRateService::syncAndApplyRates();

        $this->info("Source: {$res['source']}");
        $this->line("Live Raw Kerala 24K Base: ₹{$res['raw_bullion_24k']} / g");
        $this->line("Store Charge (Hidden): + ₹{$res['store_charge_24k']} / g");
        $this->info("Effective 24K Board Rate: ₹{$res['effective_24k']} / g");
        $this->info("Effective 22K Board Rate: ₹{$res['effective_22k']} / g");
        $this->info("Kerala 22K 1 Pavan (8g): ₹{$res['kerala_pavan_22k']}");
        $this->info("24K Cash Cutting Spot Bhav: ₹{$res['cash_cutting_bhav']} / g");
        $this->info("Old Gold Buying Rate: ₹{$res['old_gold_buying']} / g");

        $this->info("Kerala Bullion Rates updated successfully at {$res['synced_at']}");

        return Command::SUCCESS;
    }
}
