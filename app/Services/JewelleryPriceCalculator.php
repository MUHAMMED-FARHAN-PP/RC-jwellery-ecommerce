<?php

namespace App\Services;

use App\Models\JewelleryCategory;
use App\Models\JewelleryItem;
use App\Models\MetalRate;
use App\Models\Setting;

class JewelleryPriceCalculator
{
    /**
     * Calculate transparent price breakdown for a jewellery item.
     *
     * @param JewelleryItem $item
     * @param float|null $overrideRate Optional override for simulations
     * @return array
     */
    public static function calculateItemPrice(JewelleryItem $item, ?float $overrideRate = null): array
    {
        $rate24k = MetalRate::getRate('gold', '24K');
        $touchValue = $item->effective_touch;

        if ($overrideRate !== null) {
            $ratePerGram = $overrideRate;
        } elseif (($item->metal_type ?? 'gold') === 'silver') {
            $silverBaseRate = MetalRate::getRate('silver', '999') ?: 105.00;
            if ($touchValue > 0 && ($item->touch_value || $item->touch_category_id)) {
                $ratePerGram = round($silverBaseRate * ($touchValue / 100), 2);
            } else {
                $ratePerGram = MetalRate::getRate('silver', $item->purity) ?: $silverBaseRate;
            }
        } elseif ($touchValue > 0 && ($item->touch_value || $item->touch_category_id || ($item->category && str_starts_with($item->category->name, 'Touch')))) {
            // Touch-based rate: 24K Rate * (Touch / 100)
            $ratePerGram = round($rate24k * ($touchValue / 100), 2);
        } else {
            $ratePerGram = MetalRate::getRate($item->metal_type ?: 'gold', $item->purity);
        }
        
        $netWeight = (float) $item->net_gold_weight;
        $grossWeight = (float) $item->gross_weight;
        $stoneWeight = (float) $item->stone_weight;

        // 1. Raw Gold Value
        $goldAmount = round($netWeight * $ratePerGram, 2);

        // 2. Making Charges resolution (item override, touch category benchmark, or item category default)
        $chargeType = $item->making_charge_type 
            ?: ($item->touchCategory?->making_charge_type ?? $item->category?->making_charge_type ?? 'percentage');
        $chargeValue = $item->making_charge_value !== null 
            ? (float) $item->making_charge_value 
            : (float) ($item->touchCategory?->making_charge_value ?? $item->category?->making_charge_value ?? 12.00);

        $makingChargeAmount = 0.00;
        if ($chargeType === 'per_gram') {
            $makingChargeAmount = round($netWeight * $chargeValue, 2);
        } elseif ($chargeType === 'flat') {
            $makingChargeAmount = round($chargeValue, 2);
        } else {
            // Default percentage of gold amount
            $makingChargeAmount = round(($goldAmount * $chargeValue) / 100, 2);
        }

        // Check if touch category or category has minimum making charge
        $minCharge = (float) ($item->touchCategory?->min_making_charge ?? $item->category?->min_making_charge ?? 0);
        if ($minCharge > 0 && $makingChargeAmount < $minCharge) {
            $makingChargeAmount = $minCharge;
        }

        // 3. Stone Cost
        $stoneAmount = (float) ($item->stone_price ?? 0.00);

        // 4. Subtotal
        $subtotal = round($goldAmount + $makingChargeAmount + $stoneAmount, 2);

        // 5. GST / Tax (Default 3% standard for gold in India)
        $gstPercent = (float) Setting::get('gst_rate', 3.00);
        $taxAmount = round(($subtotal * $gstPercent) / 100, 2);

        // 6. Grand Total
        $finalTotal = round($subtotal + $taxAmount);

        return [
            'item_id' => $item->id,
            'item_name' => $item->name,
            'sku' => $item->sku,
            'metal_type' => $item->metal_type,
            'purity' => $item->purity,
            'touch_value' => $touchValue,
            'touch_label' => $item->effective_touch_label,
            'purity_percentage' => static::getPurityPercentage($item->purity, $touchValue),
            'gross_weight' => $grossWeight,
            'stone_weight' => $stoneWeight,
            'net_gold_weight' => $netWeight,
            'rate_per_gram' => $ratePerGram,
            'gold_amount' => $goldAmount,
            'making_charge_type' => $chargeType,
            'making_charge_value' => $chargeValue,
            'making_charge_amount' => $makingChargeAmount,
            'stone_amount' => $stoneAmount,
            'stone_description' => $item->stone_description,
            'subtotal' => $subtotal,
            'tax_percent' => $gstPercent,
            'tax_amount' => $taxAmount,
            'final_price' => $finalTotal,
            'currency_symbol' => '₹',
            'formatted_final_price' => '₹' . number_format($finalTotal),
            'formatted_gold_amount' => '₹' . number_format($goldAmount, 2),
            'formatted_making_charge' => '₹' . number_format($makingChargeAmount, 2),
            'formatted_tax_amount' => '₹' . number_format($taxAmount, 2),
            'formatted_rate_per_gram' => '₹' . number_format($ratePerGram, 2),
        ];
    }

    /**
     * Calculate price for raw custom inputs (for interactive live calculator).
     */
    public static function calculateCustom(
        float $netWeight,
        string $purity = '22K',
        string $metal = 'gold',
        ?int $categoryId = null,
        ?string $chargeType = null,
        ?float $chargeValue = null,
        float $stonePrice = 0.00,
        ?float $touchValue = null
    ): array {
        $category = $categoryId ? JewelleryCategory::find($categoryId) : null;
        $rate24k = MetalRate::getRate('gold', '24K');

        $effectiveTouch = $touchValue ?? ($category?->touch_value ?? ($purity === '22K' ? 91.6 : 100));

        if ($category && str_starts_with($category->name, 'Touch')) {
            $ratePerGram = round($rate24k * ($effectiveTouch / 100), 2);
        } else {
            $ratePerGram = MetalRate::getRate($metal, $purity);
        }

        if ($chargeType === null) {
            $chargeType = $category?->making_charge_type ?? 'percentage';
        }

        if ($chargeValue === null) {
            $chargeValue = (float) ($category?->making_charge_value ?? 12.00);
        }

        $goldAmount = round($netWeight * $ratePerGram, 2);

        $makingChargeAmount = 0.00;
        if ($chargeType === 'per_gram') {
            $makingChargeAmount = round($netWeight * $chargeValue, 2);
        } elseif ($chargeType === 'flat') {
            $makingChargeAmount = round($chargeValue, 2);
        } else {
            $makingChargeAmount = round(($goldAmount * $chargeValue) / 100, 2);
        }

        $subtotal = round($goldAmount + $makingChargeAmount + $stonePrice, 2);
        $gstPercent = (float) Setting::get('gst_rate', 3.00);
        $taxAmount = round(($subtotal * $gstPercent) / 100, 2);
        $finalTotal = round($subtotal + $taxAmount);

        return [
            'metal' => $metal,
            'purity' => $purity,
            'touch_value' => $effectiveTouch,
            'touch_label' => 'Touch ' . $effectiveTouch,
            'purity_percentage' => static::getPurityPercentage($purity, $effectiveTouch),
            'net_weight' => $netWeight,
            'rate_per_gram' => $ratePerGram,
            'gold_amount' => $goldAmount,
            'category_name' => $category?->name ?? 'Custom Jewellery',
            'making_charge_type' => $chargeType,
            'making_charge_value' => $chargeValue,
            'making_charge_amount' => $makingChargeAmount,
            'stone_price' => $stonePrice,
            'subtotal' => $subtotal,
            'tax_percent' => $gstPercent,
            'tax_amount' => $taxAmount,
            'final_price' => $finalTotal,
            'currency_symbol' => '₹',
            'formatted_final_price' => '₹' . number_format($finalTotal),
            'formatted_gold_amount' => '₹' . number_format($goldAmount, 2),
            'formatted_making_charge' => '₹' . number_format($makingChargeAmount, 2),
            'formatted_tax_amount' => '₹' . number_format($taxAmount, 2),
            'formatted_rate_per_gram' => '₹' . number_format($ratePerGram, 2),
        ];
    }

    /**
     * Calculate Old Gold Exchange / Selling Value
     */
    public static function calculateOldGold(
        float $grossWeight,
        float $deductionWeight = 0.000,
        float $touchPurity = 91.60,
        ?float $meltingLossPercent = null,
        ?float $customBuyingRate24k = null
    ): array {
        $buyingRate24k = $customBuyingRate24k ?? MetalRate::getOldGoldBuyingRate24k();
        $meltingLossPercent = $meltingLossPercent ?? (float) Setting::get('old_gold_melting_loss_percent', '1.0');
        
        $netMeltingWeight = max(0.001, round($grossWeight - $deductionWeight, 3));
        
        // Fine 24K equivalent weight factoring in touch & melting loss
        $fineGoldWeight = round(($netMeltingWeight * ($touchPurity / 100)) * ((100 - $meltingLossPercent) / 100), 3);
        
        // 100% value credit for exchange towards new jewellery purchase
        $exchangeValue = round($fineGoldWeight * $buyingRate24k, 2);
        
        // Immediate cash payout has a small 2% liquidation/handling margin
        $cashPayoutValue = round($exchangeValue * 0.98, 2);

        return [
            'gross_weight' => $grossWeight,
            'deduction_weight' => $deductionWeight,
            'net_melting_weight' => $netMeltingWeight,
            'touch_purity' => $touchPurity,
            'melting_loss_percent' => $meltingLossPercent,
            'fine_gold_weight' => $fineGoldWeight,
            'buying_rate_24k' => $buyingRate24k,
            'effective_buying_rate_per_gram' => round($exchangeValue / $netMeltingWeight, 2),
            'exchange_value' => $exchangeValue,
            'cash_payout_value' => $cashPayoutValue,
            'formatted_exchange_value' => '₹' . number_format($exchangeValue),
            'formatted_cash_payout_value' => '₹' . number_format($cashPayoutValue),
        ];
    }

    /**
     * Calculate 24K Cash Cutting spot purchase by gold weight (grams)
     */
    public static function calculateCashCutting24k(
        float $weightGrams,
        ?float $customBoardRate = null,
        ?float $customCashCutRate = null
    ): array {
        $boardRate24k = $customBoardRate ?? MetalRate::getRate('gold', '24K');
        $cashCutRate24k = $customCashCutRate ?? MetalRate::getCashCuttingRate24k();

        $netPayableCashAmount = round($weightGrams * $cashCutRate24k, 2);
        $pavanEquivalent = round($weightGrams / 8, 2);

        $discountPerGram = max(0, round($boardRate24k - $cashCutRate24k, 2));
        $totalBoardAmount = round($weightGrams * $boardRate24k, 2);
        $totalDiscount = round($weightGrams * $discountPerGram, 2);

        return [
            'weight_grams' => $weightGrams,
            'pavan_equivalent' => $pavanEquivalent,
            'board_rate_24k' => $boardRate24k,
            'cash_cut_rate_24k' => $cashCutRate24k,
            'discount_per_gram' => $discountPerGram,
            'total_board_amount' => $totalBoardAmount,
            'total_discount' => $totalDiscount,
            'net_payable_cash_amount' => $netPayableCashAmount,
            'formatted_net_payable' => '₹' . number_format($netPayableCashAmount),
            'formatted_total_discount' => '₹' . number_format($totalDiscount),
        ];
    }

    /**
     * Calculate 24K Gold weight (Grams) allocated for a given Cash Amount (₹)
     * at the day market spot rate.
     */
    public static function calculateGramsFromCash(
        float $cashAmount,
        ?float $customCashCutRate = null
    ): array {
        $cashCutRate24k = $customCashCutRate ?? MetalRate::getCashCuttingRate24k();
        $rate = max(1.0, $cashCutRate24k);

        $grams = round($cashAmount / $rate, 3);
        $pavan = round($grams / 8, 2);

        return [
            'cash_amount' => $cashAmount,
            'cash_cut_rate_24k' => $rate,
            'grams_allocated' => $grams,
            'pavan_equivalent' => $pavan,
            'formatted_cash_amount' => '₹' . number_format($cashAmount),
            'formatted_grams' => number_format($grams, 3) . ' g',
        ];
    }

    /**
     * Calculate 24K Bullion Selling / Liquidation with Profit & Loss Analysis.
     */
    public static function calculateCashCuttingSell24k(
        float $weightGrams,
        float $costPricePerGram,
        ?float $customSellRate24k = null
    ): array {
        $sellRate24k = $customSellRate24k ?? MetalRate::getCashCuttingSellRate24k();
        $totalCost = round($weightGrams * $costPricePerGram, 2);
        $totalPayout = round($weightGrams * $sellRate24k, 2);
        $profitOrLoss = round($totalPayout - $totalCost, 2);
        $profitOrLossPercent = $totalCost > 0 ? round(($profitOrLoss / $totalCost) * 100, 2) : 0.00;

        return [
            'weight_grams' => $weightGrams,
            'cost_price_per_gram' => $costPricePerGram,
            'sell_rate_24k' => $sellRate24k,
            'total_cost' => $totalCost,
            'total_payout' => $totalPayout,
            'profit_loss_amount' => $profitOrLoss,
            'profit_loss_percent' => $profitOrLossPercent,
            'is_profit' => $profitOrLoss >= 0,
            'formatted_total_payout' => '₹' . number_format($totalPayout),
            'formatted_profit_loss' => ($profitOrLoss >= 0 ? '+₹' : '-₹') . number_format(abs($profitOrLoss)),
        ];
    }

    /**
     * Calculate price by Touch purity factor (Touch 92, 93, 94, 95 up to 105).
     */
    public static function calculatePriceByTouch(
        float $netWeight,
        float $touchValue,
        ?float $customRate24k = null,
        string $makingChargeType = 'percentage',
        float $makingChargeValue = 10.00
    ): array {
        $rate24k = $customRate24k ?? MetalRate::getRate('gold', '24K');
        $ratePerGram = round($rate24k * ($touchValue / 100), 2);
        $goldAmount = round($netWeight * $ratePerGram, 2);

        $makingChargeAmount = 0.00;
        if ($makingChargeType === 'per_gram') {
            $makingChargeAmount = round($netWeight * $makingChargeValue, 2);
        } elseif ($makingChargeType === 'flat') {
            $makingChargeAmount = round($makingChargeValue, 2);
        } else {
            $makingChargeAmount = round(($goldAmount * $makingChargeValue) / 100, 2);
        }

        $subtotal = round($goldAmount + $makingChargeAmount, 2);
        $gstPercent = (float) Setting::get('gst_rate', 3.00);
        $taxAmount = round(($subtotal * $gstPercent) / 100, 2);
        $finalTotal = round($subtotal + $taxAmount);

        return [
            'touch_value' => $touchValue,
            'rate_per_gram' => $ratePerGram,
            'gold_amount' => $goldAmount,
            'making_charge_amount' => $makingChargeAmount,
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'final_price' => $finalTotal,
        ];
    }

    /**
     * Get purity percentage string.
     */
    public static function getPurityPercentage(string $purity, ?float $touch = null): string
    {
        if ($touch !== null && $touch > 0) {
            return "Touch {$touch} ({$touch}% Purity & Wastage Factor)";
        }

        return match (strtoupper($purity)) {
            '24K', '999' => '99.9% Pure Gold (Touch 100)',
            '22K', '916' => '91.6% Pure Gold (Touch 91.6 / 92)',
            '18K', '750' => '75.0% Pure Gold (Touch 75)',
            '14K', '585' => '58.5% Pure Gold (Touch 58.5)',
            'SILVER', '999' => '99.9% Pure Silver',
            '925' => '92.5% Sterling Silver',
            default => 'Gold',
        };
    }
}
