<?php

namespace App\Http\Controllers\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryCategory;
use App\Models\JewelleryItem;
use App\Models\MetalRate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JewelleryProductController extends Controller
{
    /**
     * Browse / Catalog with dynamic filtering
     */
    public function index(Request $request): View
    {
        $query = JewelleryItem::query()->where('is_available', true)->with(['category', 'collaborator.area']);

        // Filter by Nearest / Selected Collaborator Shop
        $activeCollaborator = null;
        if ($request->input('shop_scope') === 'all') {
            session()->forget('selected_collaborator_id');
        } elseif ($request->filled('collaborator_id')) {
            $activeCollaborator = \App\Models\Collaborator::with('area')->find($request->input('collaborator_id'));
            if ($activeCollaborator) {
                $query->where('collaborator_id', $activeCollaborator->id);
            }
        } elseif (session('selected_collaborator_id')) {
            $activeCollaborator = \App\Models\Collaborator::with('area')->find(session('selected_collaborator_id'));
            if ($activeCollaborator) {
                $query->where('collaborator_id', $activeCollaborator->id);
            }
        }

        // Filter by Category
        if ($request->filled('category')) {
            $catSlug = $request->input('category');
            $query->whereHas('category', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug);
            });
        }

        // Filter by Purity (24K, 22K, 18K)
        if ($request->filled('purity')) {
            $query->where('purity', $request->input('purity'));
        }

        // Filter by Gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->input('gender'));
        }

        // Filter by Weight Range
        if ($request->filled('weight_range')) {
            match ($request->input('weight_range')) {
                '0-5' => $query->where('net_gold_weight', '<=', 5),
                '5-10' => $query->whereBetween('net_gold_weight', [5.001, 10]),
                '10-20' => $query->whereBetween('net_gold_weight', [10.001, 20]),
                '20-50' => $query->whereBetween('net_gold_weight', [20.001, 50]),
                '50+' => $query->where('net_gold_weight', '>', 50),
                default => null,
            };
        }

        // Search Keyword
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sorting
        if ($request->input('sort') === 'weight_asc') {
            $query->orderBy('net_gold_weight', 'asc');
        } elseif ($request->input('sort') === 'weight_desc') {
            $query->orderBy('net_gold_weight', 'desc');
        } else {
            $query->latest();
        }

        $items = $query->paginate(12)->withQueryString();

        $categories = JewelleryCategory::itemCategories()
            ->where('is_active', true)
            ->withCount('activeItems')
            ->orderBy('sort_order')
            ->get();

        $currentCategory = $request->filled('category') 
            ? JewelleryCategory::where('slug', $request->input('category'))->first() 
            : null;

        $rates = MetalRate::getAllActive();

        return view('jewellery.products.index', compact(
            'items',
            'categories',
            'currentCategory',
            'rates',
            'activeCollaborator'
        ));
    }

    /**
     * View items for a specific category via clean SEO route /category/{slug}
     */
    public function category(string $slug, Request $request): View
    {
        $request->merge(['category' => $slug]);
        return $this->index($request);
    }

    /**
     * Product details page with complete dynamic price breakdown
     */
    public function show(string $slug): View
    {
        $item = JewelleryItem::where('slug', $slug)
            ->where('is_available', true)
            ->with('category')
            ->firstOrFail();

        // Increment view count
        $item->increment('views_count');

        $priceBreakdown = $item->price_breakdown;

        // Related items from same category
        $relatedItems = JewelleryItem::where('jewellery_category_id', $item->jewellery_category_id)
            ->where('id', '!=', $item->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        $rates = MetalRate::getAllActive();

        return view('jewellery.products.show', compact('item', 'priceBreakdown', 'relatedItems', 'rates'));
    }
}
