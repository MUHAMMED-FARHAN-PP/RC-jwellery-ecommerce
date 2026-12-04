<?php

namespace App\Http\Controllers\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryCategory;
use App\Models\JewelleryItem;
use App\Models\MetalRate;
use App\Services\JewelleryPriceCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JewelleryHomeController extends Controller
{
    /**
     * Storefront Homepage
     */
    public function index(): View
    {
        $metalRates = MetalRate::getAllActive();
        
        $categories = JewelleryCategory::itemCategories()
            ->where('is_active', true)
            ->withCount('activeItems')
            ->orderBy('sort_order')
            ->get();

        $featuredItems = JewelleryItem::where('is_available', true)
            ->where('is_featured', true)
            ->with('category')
            ->take(8)
            ->get();

        $trendingItems = JewelleryItem::where('is_available', true)
            ->where('is_trending', true)
            ->with('category')
            ->take(8)
            ->get();

        $goldRate22k = MetalRate::getRate('gold', '22K');
        $goldRate24k = MetalRate::getRate('gold', '24K');
        $goldRate18k = MetalRate::getRate('gold', '18K');
        $silverRate = MetalRate::getRate('silver', '999');
        $cashCutRate24k = MetalRate::getCashCuttingRate24k();
        $oldGoldBuyingRate24k = MetalRate::getOldGoldBuyingRate24k();

        $categoryShowcase = JewelleryCategory::itemCategories()
            ->where('is_active', true)
            ->whereHas('activeItems')
            ->with(['activeItems' => function ($q) {
                $q->where('is_available', true)->latest()->take(8);
            }])
            ->orderBy('sort_order')
            ->get();

        return view('jewellery.home', compact(
            'metalRates',
            'categories',
            'categoryShowcase',
            'featuredItems',
            'trendingItems',
            'goldRate22k',
            'goldRate24k',
            'goldRate18k',
            'silverRate',
            'cashCutRate24k',
            'oldGoldBuyingRate24k'
        ));
    }

    /**
     * Interactive Gold Price Calculator Page
     */
    public function calculator(): View
    {
        $touchCategories = JewelleryCategory::touchCategories()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $rates = MetalRate::getAllActive();

        return view('jewellery.calculator', compact('touchCategories', 'rates'));
    }

    /**
     * AJAX endpoint to calculate dynamic price breakdown for custom user inputs
     */
    public function calculatePriceAjax(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'weight' => 'required|numeric|min:0.01|max:5000',
            'purity' => 'required|string|in:24K,22K,18K,14K,999,925',
            'metal' => 'nullable|string|in:gold,silver',
            'category_id' => 'nullable|integer|exists:jewellery_categories,id',
            'making_charge_type' => 'nullable|string|in:percentage,per_gram,flat',
            'making_charge_value' => 'nullable|numeric|min:0',
            'stone_price' => 'nullable|numeric|min:0',
        ]);

        $metal = $validated['metal'] ?? 'gold';
        $purity = $validated['purity'];
        $weight = (float) $validated['weight'];
        $categoryId = isset($validated['category_id']) ? (int) $validated['category_id'] : null;
        $chargeType = $validated['making_charge_type'] ?? null;
        $chargeValue = isset($validated['making_charge_value']) ? (float) $validated['making_charge_value'] : null;
        $stonePrice = isset($validated['stone_price']) ? (float) $validated['stone_price'] : 0.00;

        $breakdown = JewelleryPriceCalculator::calculateCustom(
            $weight,
            $purity,
            $metal,
            $categoryId,
            $chargeType,
            $chargeValue,
            $stonePrice
        );

        return response()->json([
            'success' => true,
            'data' => $breakdown,
        ]);
    }
}
