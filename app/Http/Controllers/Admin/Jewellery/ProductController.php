<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryCategory;
use App\Models\JewelleryItem;
use App\Models\MetalRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * List all jewellery products
     */
    public function index(Request $request): View
    {
        $query = JewelleryItem::with(['category', 'touchCategory', 'collaborator.area']);

        $user = auth()->user();
        if ($user && $user->isCollaborator()) {
            $collabId = $user->collaboratorProfile?->id ?? 0;
            $query->where('collaborator_id', $collabId);
        }

        if ($request->filled('category_id')) {
            $query->where('jewellery_category_id', $request->input('category_id'));
        }

        if ($request->filled('touch_category_id')) {
            $query->where('touch_category_id', $request->input('touch_category_id'));
        }

        if ($request->filled('purity')) {
            $query->where('purity', $request->input('purity'));
        }

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('sku', 'like', "%{$s}%");
            });
        }

        $items = $query->latest()->paginate(15)->withQueryString();
        $categories = JewelleryCategory::itemCategories()->orderBy('name')->get();
        $touchCategories = JewelleryCategory::touchCategories()->orderBy('sort_order')->get();
        $rates = MetalRate::getAllActive();

        return view('admin.jewellery.products.index', compact('items', 'categories', 'touchCategories', 'rates'));
    }

    /**
     * Show create product form
     */
    public function create(Request $request): View
    {
        $categories = JewelleryCategory::itemCategories()->where('is_active', true)->orderBy('name')->get();
        $touchCategories = JewelleryCategory::touchCategories()->where('is_active', true)->orderBy('sort_order')->get();
        $rates = MetalRate::where('is_active', true)->orderBy('id')->get();
        $selectedCategoryId = $request->input('category_id');
        $selectedTouchCategoryId = $request->input('touch_category_id');

        return view('admin.jewellery.products.create', compact('categories', 'touchCategories', 'rates', 'selectedCategoryId', 'selectedTouchCategoryId'));
    }

    /**
     * Store new jewellery product with simplified creation and touch category benchmark.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Auto-fill sensible defaults for simplified creation
        if (!$request->filled('sku')) {
            $cat = JewelleryCategory::find($request->input('jewellery_category_id'));
            $prefix = 'RC-' . strtoupper(substr($cat?->slug ?? 'ITM', 0, 3));
            $request->merge(['sku' => $prefix . '-' . strtoupper(Str::random(5))]);
        }

        if (!$request->filled('metal_type')) {
            $request->merge(['metal_type' => 'gold']);
        }

        if (!$request->filled('purity')) {
            $request->merge(['purity' => '22K']);
        }

        if (!$request->filled('gender')) {
            $request->merge(['gender' => 'women']);
        }

        if (!$request->filled('stock_quantity')) {
            $request->merge(['stock_quantity' => 5]);
        }

        $user = auth()->user();
        $isCollaborator = $user && $user->isCollaborator();

        $validated = $request->validate([
            'jewellery_category_id' => 'required|exists:jewellery_categories,id',
            'touch_category_id' => ($isCollaborator ? 'required' : 'nullable') . '|exists:jewellery_categories,id',
            'touch_value' => 'nullable|numeric|min:50|max:120',
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:jewellery_items,sku',
            'metal_type' => 'required|string|in:gold,silver,platinum',
            'purity' => 'required|string|in:24K,22K,18K,14K,999,925',
            'gross_weight' => 'required|numeric|min:0.01',
            'stone_weight' => 'nullable|numeric|min:0',
            'making_charge_type' => 'nullable|in:inherit,percentage,per_gram,flat',
            'making_charge_value' => 'nullable|numeric|min:0',
            'stone_price' => 'nullable|numeric|min:0',
            'stone_description' => 'nullable|string|max:255',
            'hallmark_certified' => 'nullable|boolean',
            'huid_code' => 'nullable|string|max:50',
            'gender' => 'required|in:women,men,unisex,kids',
            'occasion' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'primary_image' => 'nullable|string|max:1000',
            'primary_image_file' => 'nullable|image|max:4096',
            'stock_quantity' => 'required|integer|min:0',
            'is_available' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_trending' => 'nullable|boolean',
        ]);

        $stoneWeight = (float) ($validated['stone_weight'] ?? 0.000);
        $grossWeight = (float) $validated['gross_weight'];
        $netGoldWeight = max(0.001, round($grossWeight - $stoneWeight, 3));

        $validated['stone_weight'] = $stoneWeight;
        $validated['net_gold_weight'] = $netGoldWeight;
        $validated['slug'] = Str::slug($validated['name']) . '-' . strtolower(Str::random(4));
        $validated['hallmark_certified'] = $request->has('hallmark_certified') ? (bool) $request->input('hallmark_certified') : true;
        $validated['is_available'] = $request->has('is_available') ? (bool) $request->input('is_available') : true;
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_trending'] = $request->has('is_trending');

        // Automatic Touch Category Resolution (Collaborators are strictly locked to Super Admin Touch Base pricing)
        if ($isCollaborator) {
            $collab = $user->collaboratorProfile;
            if (!$collab) {
                abort(403, 'Collaborator shop profile not configured.');
            }
            $validated['collaborator_id'] = $collab->id;
            $touchCat = JewelleryCategory::touchCategories()->findOrFail($validated['touch_category_id']);
            $validated['touch_value'] = $touchCat->touch_value;
            $validated['making_charge_type'] = $touchCat->making_charge_type;
            $validated['making_charge_value'] = $touchCat->making_charge_value;
        } elseif (!empty($validated['touch_category_id'])) {
            $touchCat = JewelleryCategory::find($validated['touch_category_id']);
            if ($touchCat) {
                if (empty($validated['touch_value'])) {
                    $validated['touch_value'] = $touchCat->touch_value;
                }
                if (($validated['making_charge_type'] ?? '') === 'inherit' || empty($validated['making_charge_type'])) {
                    $validated['making_charge_type'] = $touchCat->making_charge_type;
                    $validated['making_charge_value'] = $touchCat->making_charge_value;
                }
            }
        } elseif (($validated['making_charge_type'] ?? '') === 'inherit' || empty($validated['making_charge_type'])) {
            $validated['making_charge_type'] = null;
            $validated['making_charge_value'] = null;
        }

        // Auto-generate description if omitted
        if (empty($validated['description'])) {
            $itemCat = JewelleryCategory::find($validated['jewellery_category_id']);
            $touchCat = !empty($validated['touch_category_id']) ? JewelleryCategory::find($validated['touch_category_id']) : null;
            $touchNote = $touchCat ? " crafted to {$touchCat->effective_touch_label} benchmark standard" : "";
            $validated['description'] = "Exquisite handcrafted {$itemCat?->name} in {$validated['purity']} purity{$touchNote} with BIS hallmark certification.";
        }

        // Handle direct product photo upload
        if ($request->hasFile('primary_image_file')) {
            $productDir = public_path('uploads/products');
            if (!is_dir($productDir)) {
                mkdir($productDir, 0755, true);
            }
            $file = $request->file('primary_image_file');
            $filename = 'item_' . time() . '_' . strtolower(Str::random(4)) . '.' . $file->getClientOriginalExtension();
            $file->move($productDir, $filename);
            $validated['primary_image'] = 'uploads/products/' . $filename;
        }
        unset($validated['primary_image_file']);

        // Auto-generate luxury image if omitted
        if (empty($validated['primary_image'])) {
            $itemCat = JewelleryCategory::find($validated['jewellery_category_id']);
            $validated['primary_image'] = $itemCat?->image;
        }

        $created = JewelleryItem::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', "Jewellery item '{$created->name}' added successfully! Price will dynamically update with live gold rate.");
    }

    /**
     * Show edit form
     */
    public function edit(JewelleryItem $product): View
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $product->collaborator_id !== $user->collaboratorProfile?->id) {
            abort(403, 'You can only edit products belonging to your own shop.');
        }

        $categories = JewelleryCategory::itemCategories()->where('is_active', true)->orderBy('name')->get();
        $touchCategories = JewelleryCategory::touchCategories()->where('is_active', true)->orderBy('sort_order')->get();
        $rates = MetalRate::where('is_active', true)->orderBy('id')->get();
        $item = $product;

        return view('admin.jewellery.products.edit', compact('item', 'categories', 'touchCategories', 'rates'));
    }

    /**
     * Update product
     */
    public function update(Request $request, JewelleryItem $product): RedirectResponse
    {
        $user = auth()->user();
        $isCollaborator = $user && $user->isCollaborator();
        if ($isCollaborator && $product->collaborator_id !== $user->collaboratorProfile?->id) {
            abort(403, 'You can only update products belonging to your own shop.');
        }

        $validated = $request->validate([
            'jewellery_category_id' => 'required|exists:jewellery_categories,id',
            'touch_category_id' => ($isCollaborator ? 'required' : 'nullable') . '|exists:jewellery_categories,id',
            'touch_value' => 'nullable|numeric|min:50|max:120',
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:jewellery_items,sku,' . $product->id,
            'metal_type' => 'required|string|in:gold,silver,platinum',
            'purity' => 'required|string|in:24K,22K,18K,14K,999,925',
            'gross_weight' => 'required|numeric|min:0.01',
            'stone_weight' => 'nullable|numeric|min:0',
            'making_charge_type' => 'nullable|in:inherit,percentage,per_gram,flat',
            'making_charge_value' => 'nullable|numeric|min:0',
            'stone_price' => 'nullable|numeric|min:0',
            'stone_description' => 'nullable|string|max:255',
            'hallmark_certified' => 'nullable|boolean',
            'huid_code' => 'nullable|string|max:50',
            'gender' => 'required|in:women,men,unisex,kids',
            'occasion' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'primary_image' => 'nullable|string|max:1000',
            'primary_image_file' => 'nullable|image|max:4096',
            'stock_quantity' => 'required|integer|min:0',
            'is_available' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_trending' => 'nullable|boolean',
        ]);

        $stoneWeight = (float) ($validated['stone_weight'] ?? 0.000);
        $grossWeight = (float) $validated['gross_weight'];
        $netGoldWeight = max(0.001, round($grossWeight - $stoneWeight, 3));

        $validated['stone_weight'] = $stoneWeight;
        $validated['net_gold_weight'] = $netGoldWeight;
        $validated['hallmark_certified'] = $request->has('hallmark_certified');
        $validated['is_available'] = $request->has('is_available');
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_trending'] = $request->has('is_trending');

        if ($isCollaborator) {
            $touchCat = JewelleryCategory::touchCategories()->findOrFail($validated['touch_category_id']);
            $validated['touch_value'] = $touchCat->touch_value;
            $validated['making_charge_type'] = $touchCat->making_charge_type;
            $validated['making_charge_value'] = $touchCat->making_charge_value;
        } elseif (!empty($validated['touch_category_id'])) {
            $touchCat = JewelleryCategory::find($validated['touch_category_id']);
            if ($touchCat) {
                if (empty($validated['touch_value'])) {
                    $validated['touch_value'] = $touchCat->touch_value;
                }
                if (($validated['making_charge_type'] ?? '') === 'inherit') {
                    $validated['making_charge_type'] = $touchCat->making_charge_type;
                    $validated['making_charge_value'] = $touchCat->making_charge_value;
                }
            }
        } elseif (($validated['making_charge_type'] ?? '') === 'inherit' || empty($validated['making_charge_type'])) {
            $validated['making_charge_type'] = null;
            $validated['making_charge_value'] = null;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', "Jewellery item '{$product->name}' updated successfully.");
    }

    /**
     * Delete product
     */
    public function destroy(JewelleryItem $product): RedirectResponse
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $product->collaborator_id !== $user->collaboratorProfile?->id) {
            abort(403, 'You can only delete products belonging to your own shop.');
        }
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "Item '{$name}' deleted.");
    }
}
