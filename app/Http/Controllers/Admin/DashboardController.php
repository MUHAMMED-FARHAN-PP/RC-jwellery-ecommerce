<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashCuttingBooking;
use App\Models\CustomerInvestmentAccount;
use App\Models\JewelleryCategory;
use App\Models\JewelleryInquiry;
use App\Models\JewelleryItem;
use App\Models\JewelleryOrder;
use App\Models\MetalRate;
use App\Models\OldGoldEvaluation;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $rates = MetalRate::getAllActive();
        $rate22k = MetalRate::getRate('gold', '22K');
        $rate24k = MetalRate::getRate('gold', '24K');
        $rate18k = MetalRate::getRate('gold', '18K');
        $rateSilver = MetalRate::getRate('silver', '999');
        $cashCutRate24k = MetalRate::getCashCuttingRate24k();
        $oldGoldBuyingRate24k = MetalRate::getOldGoldBuyingRate24k();

        $totalProducts = JewelleryItem::count();
        $totalCategories = JewelleryCategory::count();
        $totalOrders = JewelleryOrder::count();
        $pendingOrders = JewelleryOrder::where('order_status', 'pending')->count();
        $totalRevenue = JewelleryOrder::where('payment_status', 'paid')->sum('grand_total');

        // Scheme, Cash Cutting & Old Gold metrics
        $totalSchemeAccounts = CustomerInvestmentAccount::count();
        $activeSchemeAccounts = CustomerInvestmentAccount::where('status', 'active')->count();
        $totalSchemeDeposited = CustomerInvestmentAccount::sum('total_amount_deposited');
        $totalCashCuttingBookings = CashCuttingBooking::count();
        $totalCashCuttingWeight = CashCuttingBooking::sum('gold_weight_grams');
        $totalOldGoldEvaluations = OldGoldEvaluation::count();

        // Total stock gold weight in grams
        $totalStockGoldGrams = (float) JewelleryItem::where('is_available', true)->sum('net_gold_weight');

        // Total inventory value at today's live rate
        $items = JewelleryItem::where('is_available', true)->get();
        $totalInventoryValue = $items->sum(function ($item) {
            return $item->calculated_price * max(1, $item->stock_quantity);
        });

        $recentOrders = JewelleryOrder::with('items')->latest()->take(6)->get();
        $recentInquiries = JewelleryInquiry::with('item')->latest()->take(5)->get();
        $categories = JewelleryCategory::withCount('items')->orderBy('sort_order')->take(6)->get();

        return view('admin.dashboard', compact(
            'rates',
            'rate24k',
            'rate22k',
            'rate18k',
            'rateSilver',
            'cashCutRate24k',
            'oldGoldBuyingRate24k',
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'totalSchemeAccounts',
            'activeSchemeAccounts',
            'totalSchemeDeposited',
            'totalCashCuttingBookings',
            'totalCashCuttingWeight',
            'totalOldGoldEvaluations',
            'totalStockGoldGrams',
            'totalInventoryValue',
            'recentOrders',
            'recentInquiries',
            'categories'
        ));
    }
}
