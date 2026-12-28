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
        $cashCutBuyRate24k = MetalRate::getCashCuttingSellRate24k();
        $oldGoldBuyingRate24k = MetalRate::getOldGoldBuyingRate24k();
        $oldGoldSellingRate24k = MetalRate::getOldGoldSellingRate24k();
        $buyRate24k = MetalRate::getBuyingRate('gold', '24K');
        $buyRate22k = MetalRate::getBuyingRate('gold', '22K');
        $buyRate18k = MetalRate::getBuyingRate('gold', '18K');
        $buyRateSilver = MetalRate::getBuyingRate('silver', '999');

        $user = auth()->user();
        $isCollaborator = $user && $user->isCollaborator();
        $collabId = $isCollaborator ? ($user->collaboratorProfile?->id ?? 0) : null;

        $itemsQuery = JewelleryItem::query();
        $ordersQuery = JewelleryOrder::query();
        $inquiriesQuery = JewelleryInquiry::query();
        $oldGoldQuery = OldGoldEvaluation::query();

        if ($isCollaborator) {
            $itemsQuery->where('collaborator_id', $collabId);
            $ordersQuery->where('collaborator_id', $collabId);
            $inquiriesQuery->where('collaborator_id', $collabId);
            $oldGoldQuery->where('collaborator_id', $collabId);
        }

        $totalProducts = (clone $itemsQuery)->count();
        $totalCategories = JewelleryCategory::count();
        $totalOrders = (clone $ordersQuery)->count();
        $pendingOrders = (clone $ordersQuery)->where('order_status', 'pending')->count();
        $totalRevenue = (clone $ordersQuery)->where('payment_status', 'paid')->sum('grand_total');

        // Scheme, Cash Cutting & Old Gold metrics
        $totalSchemeAccounts = $isCollaborator ? 0 : CustomerInvestmentAccount::count();
        $activeSchemeAccounts = $isCollaborator ? 0 : CustomerInvestmentAccount::where('status', 'active')->count();
        $totalSchemeDeposited = $isCollaborator ? 0 : CustomerInvestmentAccount::sum('total_amount_deposited');
        $totalCashCuttingBookings = $isCollaborator ? 0 : CashCuttingBooking::count();
        $totalCashCuttingWeight = $isCollaborator ? 0 : CashCuttingBooking::sum('gold_weight_grams');
        $totalOldGoldEvaluations = (clone $oldGoldQuery)->count();

        // Total stock gold weight in grams
        $totalStockGoldGrams = (float) (clone $itemsQuery)->where('is_available', true)->sum('net_gold_weight');

        // Total inventory value at today's live rate
        $items = (clone $itemsQuery)->where('is_available', true)->get();
        $totalInventoryValue = $items->sum(function ($item) {
            return $item->calculated_price * max(1, $item->stock_quantity);
        });

        $recentOrders = (clone $ordersQuery)->with('items')->latest()->take(6)->get();
        $recentInquiries = (clone $inquiriesQuery)->with('item')->latest()->take(5)->get();
        $categories = JewelleryCategory::withCount('items')->orderBy('sort_order')->take(6)->get();

        return view('admin.dashboard', compact(
            'rates',
            'rate24k',
            'rate22k',
            'rate18k',
            'rateSilver',
            'cashCutRate24k',
            'cashCutBuyRate24k',
            'oldGoldBuyingRate24k',
            'oldGoldSellingRate24k',
            'buyRate24k',
            'buyRate22k',
            'buyRate18k',
            'buyRateSilver',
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
