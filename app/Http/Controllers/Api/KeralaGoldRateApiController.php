<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MetalRate;
use App\Models\Setting;
use App\Services\BullionRateService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KeralaGoldRateApiController extends Controller
{
    /**
     * Return today's live Kerala Gold & Silver rates in standard JSON format.
     * Complies with the Kerala Gold Rate JSON API specification.
     */
    public function today(Request $request): JsonResponse
    {
        $rate24k = (float) MetalRate::getRate('gold', '24K');
        $rate22k = (float) MetalRate::getRate('gold', '22K');
        $rate18k = (float) MetalRate::getRate('gold', '18K');
        $rate14k = (float) MetalRate::getRate('gold', '14K');
        $rateSilver = (float) MetalRate::getRate('silver', '999');

        $cashCut24k = (float) MetalRate::getCashCuttingRate24k();
        $oldGold24k = (float) MetalRate::getOldGoldBuyingRate24k();

        $purity24kModel = MetalRate::where('metal', 'gold')->where('purity', '24K')->first();
        $lastSyncedAt = $purity24kModel?->last_synced_at 
            ?? Setting::get('bullion_last_synced_at') 
            ?? now()->toDateTimeString();

        $lastUpdated = Carbon::parse($lastSyncedAt);
        $mode = Setting::get('gold_rate_mode', 'automation');
        $source = Setting::get('bullion_last_sync_source', 'ponn.in Kerala Gold Rate API (AKGSMA Live)');

        $payload = [
            'schema_version' => 1,
            'currency' => 'INR',
            'region' => 'Kerala',
            'state' => 'Kerala',
            'timezone' => 'Asia/Kolkata',
            'grams_per_pavan' => 8,
            'rate_date' => $lastUpdated->format('Y-m-d'),
            'updated_at' => $lastUpdated->toIso8601String(),
            'updated_at_formatted' => $lastUpdated->format('d M Y, h:i A'),
            'rate_mode' => $mode,
            'source' => $source,
            'provider' => 'ponn.in',
            'rates' => [
                'k22' => [
                    'purity_name' => '22K Hallmark 916',
                    'per_gram' => $rate22k,
                    'per_pavan' => round($rate22k * 8, 2),
                ],
                'k24' => [
                    'purity_name' => '24K Pure Gold 999',
                    'per_gram' => $rate24k,
                    'per_pavan' => round($rate24k * 8, 2),
                    'cash_cutting_spot_bhav' => $cashCut24k,
                    'old_gold_buying' => $oldGold24k,
                ],
                'k18' => [
                    'purity_name' => '18K Hallmark 750',
                    'per_gram' => $rate18k,
                    'per_pavan' => round($rate18k * 8, 2),
                ],
                'k14' => [
                    'purity_name' => '14K Gold 585',
                    'per_gram' => $rate14k,
                    'per_pavan' => round($rate14k * 8, 2),
                ],
                'silver_999' => [
                    'metal' => 'Fine Silver 999',
                    'per_gram' => $rateSilver,
                    'per_kg' => round($rateSilver * 1000, 2),
                ],
            ],
        ];

        return response()->json($payload, 200, [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, OPTIONS',
            'Cache-Control' => 'no-cache, private',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Trigger live sync from external Kerala Gold Rate JSON API feed.
     */
    public function syncLive(Request $request): JsonResponse
    {
        $res = BullionRateService::syncAndApplyRates();

        return response()->json([
            'success' => true,
            'message' => 'Rates successfully synced from ' . $res['source'],
            'data' => $res,
        ], 200, ['Access-Control-Allow-Origin' => '*'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
