<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Auto-sync live bullion rates when automation method is active based on configured schedule
try {
    $interval = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::get('bullion_auto_sync_interval', 'hourly')
        : 'hourly';
} catch (\Throwable) {
    $interval = 'hourly';
}
$schedule = Schedule::command('bullion:sync-rates');

match ($interval) {
    'every_30_min' => $schedule->everyThirtyMinutes(),
    'daily_morning' => $schedule->dailyAt('09:30'),
    'twice_daily' => $schedule->twiceDaily(9, 14),
    default => $schedule->hourly(),
};
