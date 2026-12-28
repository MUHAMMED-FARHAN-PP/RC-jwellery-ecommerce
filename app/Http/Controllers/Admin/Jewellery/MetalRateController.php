<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\MetalRate;
use App\Models\MetalRateHistory;
use App\Models\Setting;
use App\Services\BullionRateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MetalRateController extends Controller
{
    /**
     * Show Metal / Gold Rates Dashboard & History (Supports Manual & Bullion Automation)
     */
    public function index(): View
    {
        $rates = MetalRate::with('updatedByUser')->orderBy('id')->get();
        $histories = MetalRateHistory::with(['metalRate', 'changedByUser'])
            ->orderByDesc('created_at')
            ->take(30)
            ->get();

        $currentMode = Setting::get('gold_rate_mode', 'automation');

        $bullionInfo = [
            'mode' => $currentMode,
            'raw_24k' => (float) Setting::get('bullion_raw_live_rate_24k', '12458.00'),
            'raw_silver' => (float) Setting::get('bullion_raw_live_rate_silver', '105.00'),
            'charge_24k' => (float) Setting::get('bullion_store_charge_24k', '0.00'),
            'charge_22k' => (float) Setting::get('bullion_store_charge_22k', '0.00'),
            'charge_18k' => (float) Setting::get('bullion_store_charge_18k', '0.00'),
            'charge_silver' => (float) Setting::get('bullion_store_charge_silver', '0.00'),
            'cash_cut_discount' => (float) Setting::get('cash_cutting_discount_per_gram', '40.00'),
            'old_gold_margin' => (float) Setting::get('old_gold_scrap_margin', '100.00'),
            'sync_interval' => Setting::get('bullion_auto_sync_interval', 'hourly'),
            'last_synced_at' => Setting::get('bullion_last_synced_at'),
            'source' => Setting::get('bullion_last_sync_source', 'ponn.in Kerala Gold Rate API (AKGSMA Live)'),
            'api_provider' => Setting::get('bullion_api_provider', 'ponn_in'),
            'api_key' => Setting::get('bullion_api_key', ''),
            'kerala_gold_api_url' => Setting::get('kerala_gold_api_url', BullionRateService::DEFAULT_KERALA_JSON_URL),
            'last_json_payload' => Setting::get('bullion_last_json_payload'),
            'last_json_url' => Setting::get('bullion_last_json_url'),
            'last_json_time' => Setting::get('bullion_last_json_time'),
        ];

        $rate24k = $rates->firstWhere('purity', '24K');
        $rate22k = $rates->firstWhere('purity', '22K');
        $rate18k = $rates->firstWhere('purity', '18K');
        $rate14k = $rates->firstWhere('purity', '14K');
        $rateSilver = $rates->firstWhere('metal', 'silver');
        $cashCutSellRate24k = MetalRate::getCashCuttingSellRate24k();
        $oldGoldSellingRate24k = MetalRate::getOldGoldSellingRate24k();

        return view('admin.jewellery.metal_rates.index', compact(
            'rates',
            'histories',
            'bullionInfo',
            'currentMode',
            'rate24k',
            'rate22k',
            'rate18k',
            'rate14k',
            'rateSilver',
            'cashCutSellRate24k',
            'oldGoldSellingRate24k'
        ));
    }

    /**
     * Switch gold rate changing method (Manual vs Bullion Automation)
     */
    public function switchMode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'gold_rate_mode' => 'required|in:manual,automation',
        ]);

        $mode = $validated['gold_rate_mode'];
        Setting::set('gold_rate_mode', $mode);

        if ($mode === 'automation') {
            $res = BullionRateService::syncAndApplyRates(Auth::id());
            return redirect()->route('admin.metal-rates.index')->with('success',
                "Switched to Bullion Automation Method! Live rates synced from {$res['source']}. Effective 22K: ₹" . number_format($res['effective_22k']) . "/g, 24K: ₹" . number_format($res['effective_24k']) . "/g (1 Pavan: ₹" . number_format($res['kerala_pavan_22k']) . ")."
            );
        }

        return redirect()->route('admin.metal-rates.index')->with('success',
            "Switched to Manual Gold Rate Changing Method! You have direct manual control over all rates. Scheduled automation sync is paused."
        );
    }

    /**
     * Trigger instant live bullion sync and recalculate all consumer rates with store charges
     */
    public function syncBullion(): RedirectResponse
    {
        Setting::set('gold_rate_mode', 'automation');
        $res = BullionRateService::syncAndApplyRates(Auth::id());

        return redirect()->route('admin.metal-rates.index')->with('success', 
            "Live Bullion synced from {$res['source']}! Raw Base: ₹{$res['raw_bullion_24k']}/g + Store Charges applied. Effective Customer 24K: ₹{$res['effective_24k']}/g, 22K: ₹{$res['effective_22k']}/g (1 Pavan: ₹" . number_format($res['kerala_pavan_22k']) . "). Active mode set to Automation."
        );
    }

    /**
     * Update Bullion Automation Settings & Hidden Store Charges
     */
    public function updateStoreCharges(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bullion_store_charge_24k' => 'required|numeric|min:0',
            'bullion_store_charge_22k' => 'required|numeric|min:0',
            'bullion_store_charge_18k' => 'required|numeric|min:0',
            'bullion_store_charge_silver' => 'required|numeric|min:0',
            'cash_cutting_discount_per_gram' => 'required|numeric|min:0',
            'old_gold_scrap_margin' => 'required|numeric|min:0',
            'bullion_auto_sync_interval' => 'nullable|string|in:every_30_min,hourly,daily_morning,twice_daily',
            'bullion_api_provider' => 'nullable|string',
            'kerala_gold_api_url' => 'nullable|url',
            'bullion_api_key' => 'nullable|string',
        ]);

        foreach ($validated as $key => $val) {
            Setting::set($key, (string) $val);
        }

        Setting::set('gold_rate_mode', 'automation');

        // Re-apply rates immediately with updated charges
        $res = BullionRateService::syncAndApplyRates(Auth::id());

        return redirect()->route('admin.metal-rates.index')->with('success',
            "Bullion Automation settings saved! Rates synced: 24K: ₹{$res['effective_24k']}/g, 22K: ₹{$res['effective_22k']}/g (1 Pavan: ₹" . number_format($res['kerala_pavan_22k']) . "). Charges are hidden from customers."
        );
    }

    /**
     * Update manual metal rates directly (Manual Gold Rate Changing Method)
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'rates' => 'required|array',
            'rates.*.id' => 'required|exists:metal_rates,id',
            'rates.*.rate_per_gram' => 'required|numeric|min:1',
            'cash_cutting_rate_24k' => 'nullable|numeric|min:1',
            'old_gold_buying_rate_24k' => 'nullable|numeric|min:1',
            'old_gold_selling_rate_24k' => 'nullable|numeric|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        if ($request->filled('old_gold_selling_rate_24k')) {
            Setting::set('old_gold_selling_rate_24k', (string) $request->input('old_gold_selling_rate_24k'));
        }

        $userId = Auth::id();
        $notes = $request->input('notes', 'Admin manual daily rate update');

        // Explicitly set mode to manual
        Setting::set('gold_rate_mode', 'manual');

        foreach ($request->input('rates') as $rateData) {
            $rate = MetalRate::findOrFail($rateData['id']);
            $oldRate = (float) $rate->rate_per_gram;
            $newRate = (float) $rateData['rate_per_gram'];

            $updateData = [
                'rate_per_gram' => $newRate,
                'updated_by' => $userId,
            ];

            // If 24K, update cash cutting rate and old gold buying rate if provided
            if ($rate->purity === '24K') {
                if ($request->filled('cash_cutting_rate_24k')) {
                    $updateData['cash_cutting_rate'] = (float) $request->input('cash_cutting_rate_24k');
                }
                if ($request->filled('old_gold_buying_rate_24k')) {
                    $updateData['old_gold_buying_rate'] = (float) $request->input('old_gold_buying_rate_24k');
                }
            }

            if (isset($rateData['cash_cutting_rate'])) {
                $updateData['cash_cutting_rate'] = (float) $rateData['cash_cutting_rate'];
            }
            if (isset($rateData['old_gold_buying_rate'])) {
                $updateData['old_gold_buying_rate'] = (float) $rateData['old_gold_buying_rate'];
            }

            $rate->update($updateData);

            if ($oldRate !== $newRate) {
                MetalRateHistory::create([
                    'metal_rate_id' => $rate->id,
                    'metal' => $rate->metal,
                    'purity' => $rate->purity,
                    'old_rate' => $oldRate,
                    'new_rate' => $newRate,
                    'changed_by' => $userId,
                    'notes' => $notes . ' (Manual Setting)',
                    'created_at' => now(),
                ]);
            }

            MetalRate::clearRateCache($rate->metal, $rate->purity);
        }

        // Recalculate and save Kerala Pavan setting
        $rate22k = MetalRate::getRate('gold', '22K');
        $rate24k = MetalRate::getRate('gold', '24K');
        Setting::set('kerala_pavan_rate_22k', (string) round($rate22k * 8, 2));
        Setting::set('kerala_pavan_rate_24k', (string) round($rate24k * 8, 2));
        Setting::set('bullion_last_synced_at', now()->toDateTimeString());
        Setting::set('bullion_last_sync_source', 'Manual Admin Control');

        return redirect()->route('admin.metal-rates.index')
            ->with('success', "Manual gold rates saved & published! 22K: ₹" . number_format($rate22k) . "/g (1 Pavan: ₹" . number_format($rate22k * 8) . "), 24K: ₹" . number_format($rate24k) . "/g. All product prices updated across the store.");
    }

    /**
     * Inline quick-update of Selling & Buying rates directly from the Admin Dashboard.
     */
    public function quickUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sell_24k' => 'required|numeric|min:1',
            'sell_22k' => 'required|numeric|min:1',
            'sell_cash_cut_24k' => 'required|numeric|min:1',
            'sell_old_gold_24k' => 'required|numeric|min:1',
            'sell_18k' => 'required|numeric|min:1',
            'sell_silver' => 'required|numeric|min:1',
            'buy_24k' => 'required|numeric|min:1',
            'buy_22k' => 'required|numeric|min:1',
            'buy_cash_cut_24k' => 'required|numeric|min:1',
            'buy_old_gold_24k' => 'required|numeric|min:1',
            'buy_18k' => 'required|numeric|min:1',
            'buy_silver' => 'required|numeric|min:1',
        ]);

        $userId = Auth::id();
        Setting::set('gold_rate_mode', 'manual');
        Setting::set('old_gold_selling_rate_24k', (string) $validated['sell_old_gold_24k']);

        $mappings = [
            ['metal' => 'gold', 'purity' => '24K', 'sell' => $validated['sell_24k'], 'buy' => $validated['buy_24k'], 'extra' => [
                'cash_cutting_rate' => (float) $validated['sell_cash_cut_24k'],
                'old_gold_buying_rate' => (float) $validated['buy_old_gold_24k'],
            ]],
            ['metal' => 'gold', 'purity' => '22K', 'sell' => $validated['sell_22k'], 'buy' => $validated['buy_22k'], 'extra' => []],
            ['metal' => 'gold', 'purity' => '18K', 'sell' => $validated['sell_18k'], 'buy' => $validated['buy_18k'], 'extra' => []],
            ['metal' => 'silver', 'purity' => '999', 'sell' => $validated['sell_silver'], 'buy' => $validated['buy_silver'], 'extra' => []],
        ];

        foreach ($mappings as $map) {
            $rate = MetalRate::where('metal', $map['metal'])->where('purity', $map['purity'])->first();
            if (!$rate) {
                continue;
            }
            $oldRate = (float) $rate->rate_per_gram;
            $newRate = (float) $map['sell'];

            $rate->update(array_merge([
                'rate_per_gram' => $newRate,
                'buying_rate_per_gram' => (float) $map['buy'],
                'updated_by' => $userId,
            ], $map['extra']));

            if ($oldRate !== $newRate) {
                MetalRateHistory::create([
                    'metal_rate_id' => $rate->id,
                    'metal' => $rate->metal,
                    'purity' => $rate->purity,
                    'old_rate' => $oldRate,
                    'new_rate' => $newRate,
                    'changed_by' => $userId,
                    'notes' => 'Dashboard inline selling & buying rate update',
                    'created_at' => now(),
                ]);
            }

            MetalRate::clearRateCache($rate->metal, $rate->purity);
        }

        // Persist cash cutting buying rate and Kerala Pavan
        Setting::set('cash_cutting_buying_rate_24k', (string) $validated['buy_cash_cut_24k']);
        \Illuminate\Support\Facades\Cache::put('metal_rate_24k_cash_cut_sell', (float) $validated['buy_cash_cut_24k'], 300);
        Setting::set('kerala_pavan_rate_22k', (string) round((float) $validated['sell_22k'] * 8, 2));
        Setting::set('kerala_pavan_rate_24k', (string) round((float) $validated['sell_24k'] * 8, 2));
        Setting::set('bullion_last_synced_at', now()->toDateTimeString());
        Setting::set('bullion_last_sync_source', 'Manual Admin Control');

        return redirect()->route('admin.dashboard')
            ->with('success', 'Selling & Buying rates updated right on the dashboard!');
    }
}
