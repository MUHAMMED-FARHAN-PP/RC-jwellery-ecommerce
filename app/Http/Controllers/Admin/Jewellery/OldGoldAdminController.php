<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\Collaborator;
use App\Models\CollaboratorCommission;
use App\Models\MetalRate;
use App\Models\OldGoldEvaluation;
use App\Models\Setting;
use App\Services\JewelleryPriceCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OldGoldAdminController extends Controller
{
    /**
     * List all customer old gold valuation submissions
     */
    public function index(Request $request): View
    {
        $query = OldGoldEvaluation::latest();

        $user = auth()->user();
        if ($user && $user->isCollaborator()) {
            $collabId = $user->collaboratorProfile?->id ?? 0;
            $query->where('collaborator_id', $collabId);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where(function ($q) use ($s) {
                $q->where('evaluation_number', 'like', "%{$s}%")
                  ->orWhere('customer_name', 'like', "%{$s}%")
                  ->orWhere('customer_mobile', 'like', "%{$s}%");
            });
        }

        $evaluations = $query->paginate(15)->withQueryString();
        $buyingRate24k = MetalRate::getOldGoldBuyingRate24k();
        $sellingRate24k = MetalRate::getOldGoldSellingRate24k();
        $meltingLossPercent = (float) Setting::get('old_gold_melting_loss_percent', '1.0');

        $statsBase = OldGoldEvaluation::query();
        if ($user && $user->isCollaborator()) {
            $statsBase->where('collaborator_id', $user->collaboratorProfile?->id ?? 0);
        }

        $stats = [
            'total_evaluations' => (clone $statsBase)->count(),
            'total_weight_evaluated' => (clone $statsBase)->sum('net_melting_weight'),
            'total_exchange_value' => (clone $statsBase)->sum('total_exchange_value'),
        ];

        return view('admin.jewellery.old_gold.index', compact('evaluations', 'buyingRate24k', 'sellingRate24k', 'meltingLossPercent', 'stats'));
    }

    /**
     * Update Old Gold Buying & Selling Rates per gram and Melting Loss %
     */
    public function updateRate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'old_gold_buying_rate' => 'required|numeric|min:1',
            'old_gold_selling_rate' => 'nullable|numeric|min:1',
            'old_gold_melting_loss_percent' => 'nullable|numeric|min:0|max:20',
        ]);

        $rate24k = MetalRate::where('metal', 'gold')->where('purity', '24K')->first();
        if ($rate24k) {
            $rate24k->update(['old_gold_buying_rate' => $validated['old_gold_buying_rate']]);
        }

        if (isset($validated['old_gold_selling_rate']) && $validated['old_gold_selling_rate'] !== null) {
            Setting::set('old_gold_selling_rate_24k', (string) $validated['old_gold_selling_rate']);
        }

        if (isset($validated['old_gold_melting_loss_percent']) && $validated['old_gold_melting_loss_percent'] !== null) {
            Setting::set('old_gold_melting_loss_percent', (string) $validated['old_gold_melting_loss_percent']);
        }

        MetalRate::clearRateCache('gold', '24K');

        $sellMsg = isset($validated['old_gold_selling_rate'])
            ? " | Selling Rate: ₹" . number_format((float) $validated['old_gold_selling_rate']) . "/g"
            : '';
        $lossMsg = isset($validated['old_gold_melting_loss_percent'])
            ? " | Melting Loss: " . number_format((float) $validated['old_gold_melting_loss_percent'], 2) . "%"
            : '';

        return redirect()->back()->with('success', "Old Gold Buying Rate updated to ₹" . number_format((float) $validated['old_gold_buying_rate']) . "/g{$sellMsg}{$lossMsg}.");
    }

    /**
     * Physical checkup & re-edit of customer's registered old gold weight/touch, then buy/transfer or exchange.
     */
    public function verifyAndBuy(Request $request, OldGoldEvaluation $evaluation): RedirectResponse
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator()) {
            $collabId = $user->collaboratorProfile?->id;
            if (!$collabId || ($evaluation->collaborator_id !== null && $evaluation->collaborator_id !== $collabId)) {
                abort(403, 'You can only inspect and buy old gold registered for your shop.');
            }
        }

        $validated = $request->validate([
            'gross_weight' => 'required|numeric|min:0.01|max:5000',
            'stone_wax_deduction' => 'nullable|numeric|min:0|max:2000',
            'touch_purity' => 'required|numeric|min:40|max:105',
            'exchange_type' => 'required|in:exchange_jewellery,cash_payout',
            'status' => 'required|in:verified_at_store,exchanged,completed,cancelled',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $gross = (float) $validated['gross_weight'];
        $deduction = (float) ($validated['stone_wax_deduction'] ?? 0);
        $touch = (float) $validated['touch_purity'];
        $meltingLoss = (float) Setting::get('old_gold_melting_loss_percent', '1.0');
        $buyingRate = MetalRate::getOldGoldBuyingRate24k();

        $calc = JewelleryPriceCalculator::calculateOldGold($gross, $deduction, $touch, $meltingLoss, $buyingRate);

        $collaboratorId = $evaluation->collaborator_id;
        if ($user && $user->isCollaborator() && $collaboratorId === null) {
            $collaboratorId = $user->collaboratorProfile?->id;
        }

        $evaluation->update([
            'collaborator_id' => $collaboratorId,
            'gross_weight' => $gross,
            'stone_wax_deduction' => $deduction,
            'net_melting_weight' => $calc['net_melting_weight'],
            'touch_purity' => $touch,
            'melting_loss_percent' => $meltingLoss,
            'fine_gold_grams' => $calc['fine_gold_weight'],
            'applied_buying_rate' => $buyingRate,
            'total_exchange_value' => $calc['exchange_value'],
            'cash_payout_value' => $calc['cash_payout_value'],
            'exchange_type' => $validated['exchange_type'],
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $evaluation->admin_notes,
        ]);

        if ($collaboratorId) {
            $collab = Collaborator::find($collaboratorId);
            if ($collab) {
                $commPct = (float) $collab->commission_percent;
                $commAmount = round(($calc['exchange_value'] * $commPct) / 100, 2);

                CollaboratorCommission::updateOrCreate(
                    [
                        'old_gold_evaluation_id' => $evaluation->id,
                        'collaborator_id' => $collab->id,
                    ],
                    [
                        'area_id' => $collab->area_id,
                        'transaction_type' => 'old_gold_buy',
                        'reference_number' => $evaluation->evaluation_number,
                        'gross_amount' => $calc['exchange_value'],
                        'commission_percent' => $commPct,
                        'commission_amount' => $commAmount,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', "Physical checkup saved for #{$evaluation->evaluation_number}! Final Exchange Value: {$calc['formatted_exchange_value']} | Money Transfer / Cash: {$calc['formatted_cash_payout_value']}.");
    }

    /**
     * Update evaluation status
     */
    public function updateStatus(Request $request, OldGoldEvaluation $evaluation): RedirectResponse
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $evaluation->collaborator_id !== ($user->collaboratorProfile?->id ?? 0)) {
            abort(403, 'You can only update old gold evaluations belonging to your own shop.');
        }

        $validated = $request->validate([
            'status' => 'required|in:estimated,verified_at_store,exchanged,completed,cancelled',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $evaluation->update($validated);

        return redirect()->back()->with('success', "Valuation #{$evaluation->evaluation_number} status updated.");
    }
}
