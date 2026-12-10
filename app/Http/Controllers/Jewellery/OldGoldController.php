<?php

namespace App\Http\Controllers\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\MetalRate;
use App\Models\OldGoldEvaluation;
use App\Services\JewelleryPriceCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OldGoldController extends Controller
{
    /**
     * Show Old Gold Exchange & Valuation Calculator
     */
    public function index(): View
    {
        $rate24kBuying = MetalRate::getOldGoldBuyingRate24k();
        $rate22kSelling = MetalRate::getRate('gold', '22K');
        $rate24kSelling = MetalRate::getRate('gold', '24K');
        $meltingLossPercent = (float) \App\Models\Setting::get('old_gold_melting_loss_percent', '1.0');

        return view('jewellery.old_gold.index', compact('rate24kBuying', 'rate22kSelling', 'rate24kSelling', 'meltingLossPercent'));
    }

    /**
     * AJAX Live Calculation of Old Gold Meltdown Value
     */
    public function calculateAjax(Request $request): JsonResponse
    {
        $grossWeight = (float) $request->input('gross_weight', 10);
        $deductionWeight = (float) $request->input('deduction_weight', 0);
        $touchPurity = (float) $request->input('touch_purity', 91.60);
        $defaultLoss = (float) \App\Models\Setting::get('old_gold_melting_loss_percent', '1.0');
        $meltingLossPercent = (float) $request->input('melting_loss_percent', $defaultLoss);

        $calc = JewelleryPriceCalculator::calculateOldGold(
            $grossWeight,
            $deductionWeight,
            $touchPurity,
            $meltingLossPercent
        );

        return response()->json([
            'success' => true,
            'data' => $calc,
        ]);
    }

    /**
     * Submit Old Gold Evaluation / In-Store Verification Request
     */
    public function submitRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_mobile' => 'required|string|max:20',
            'item_description' => 'nullable|string|max:255',
            'gross_weight' => 'required|numeric|min:0.1',
            'stone_wax_deduction' => 'nullable|numeric|min:0',
            'touch_purity' => 'required|numeric|min:50|max:105',
            'exchange_type' => 'required|string|in:exchange_jewellery,cash_payout',
        ]);

        $gross = (float) $validated['gross_weight'];
        $deduction = (float) ($validated['stone_wax_deduction'] ?? 0);
        $touch = (float) $validated['touch_purity'];
        $meltingLoss = (float) \App\Models\Setting::get('old_gold_melting_loss_percent', '1.0');

        $calc = JewelleryPriceCalculator::calculateOldGold($gross, $deduction, $touch, $meltingLoss);

        $lat = $request->filled('lat') ? (float) $request->input('lat') : null;
        $lng = $request->filled('lng') ? (float) $request->input('lng') : null;
        $resolvedCollab = \App\Services\WhatsAppNotificationService::resolveNearestCollaborator(
            $request->filled('collaborator_id') ? (int) $request->input('collaborator_id') : null,
            $lat,
            $lng
        );

        $eval = OldGoldEvaluation::create([
            'collaborator_id' => $resolvedCollab?->id,
            'evaluation_number' => 'OG-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
            'customer_name' => $validated['customer_name'],
            'customer_mobile' => $validated['customer_mobile'],
            'item_description' => $validated['item_description'] ?? 'Old Gold Ornaments',
            'gross_weight' => $gross,
            'stone_wax_deduction' => $deduction,
            'net_melting_weight' => $calc['net_melting_weight'],
            'touch_purity' => $touch,
            'melting_loss_percent' => $meltingLoss,
            'fine_gold_grams' => $calc['fine_gold_weight'],
            'applied_buying_rate' => $calc['buying_rate_24k'],
            'total_exchange_value' => $calc['exchange_value'],
            'cash_payout_value' => $calc['cash_payout_value'],
            'exchange_type' => $validated['exchange_type'],
            'status' => 'estimated',
        ]);

        if ($eval->collaborator_id) {
            $collab = \App\Models\Collaborator::find($eval->collaborator_id);
            if ($collab) {
                $commPct = (float) $collab->commission_percent;
                \App\Models\CollaboratorCommission::create([
                    'collaborator_id' => $collab->id,
                    'area_id' => $collab->area_id,
                    'old_gold_evaluation_id' => $eval->id,
                    'transaction_type' => 'old_gold_buy',
                    'reference_number' => $eval->evaluation_number,
                    'gross_amount' => $calc['exchange_value'],
                    'commission_percent' => $commPct,
                    'commission_amount' => round(($calc['exchange_value'] * $commPct) / 100, 2),
                    'status' => 'pending',
                ]);
            }
        }

        $whatsappUrl = \App\Services\WhatsAppNotificationService::adminOldGoldAlertUrl($eval);

        return redirect()->away($whatsappUrl)
            ->with('old_gold_whatsapp_url', $whatsappUrl)
            ->with('auto_admin_whatsapp_url', $whatsappUrl);
    }
}
