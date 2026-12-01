<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryCategory;
use App\Models\JewelleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * List all categories with making charge configs
     */
    public function index(): View
    {
        $categories = JewelleryCategory::touchCategories()
            ->withCount('touchItems as items_count')
            ->orderBy('sort_order')
            ->get();

        $itemCategories = JewelleryCategory::itemCategories()
            ->withCount('items')
            ->orderBy('sort_order')
            ->get();

        $touchMcRows = [];
        foreach (range(92, 105) as $t) {
            $match = $categories->first(fn ($c) => (int) round((float) $c->touch_value) === $t);
            $touchMcRows[$t] = [
                'touch' => $t,
                'category' => $match,
                'name' => $match?->name ?? "Touch {$t} Benchmark",
                'making_charge_type' => $match?->making_charge_type ?? ($t === 100 ? 'per_gram' : 'percentage'),
                'making_charge_value' => (float) ($match?->making_charge_value ?? ($t === 100 ? 150.00 : 10.00)),
                'min_making_charge' => $match?->min_making_charge !== null ? (float) $match->min_making_charge : null,
            ];
        }

        $allTouchItems = JewelleryItem::with(['category', 'touchCategory'])->latest()->get();
        $itemsByTouch = [];
        $categoriesByTouch = [];
        foreach (range(92, 105) as $t) {
            $touchItems = $allTouchItems->filter(function ($item) use ($t) {
                $itemTouch = $item->touch_value ?? $item->touchCategory?->touch_value ?? $item->category?->touch_value;
                return $itemTouch !== null && (int) round((float) $itemTouch) === $t;
            })->values();
            $itemsByTouch[$t] = $touchItems;

            $categoriesByTouch[$t] = $itemCategories->filter(function ($icat) use ($t, $touchItems) {
                $catTouch = $icat->touch_value !== null ? (int) round((float) $icat->touch_value) : null;
                return $catTouch === $t || $touchItems->contains('jewellery_category_id', $icat->id);
            })->map(function ($icat) use ($touchItems) {
                return [
                    'id' => $icat->id,
                    'name' => $icat->name,
                    'slug' => $icat->slug,
                    'icon' => $icat->icon ?? 'fa-gem',
                    'image' => $icat->image,
                    'count' => $touchItems->where('jewellery_category_id', $icat->id)->count(),
                ];
            })->values();
        }

        return view('admin.jewellery.categories.index', compact(
            'categories',
            'itemCategories',
            'touchMcRows',
            'itemsByTouch',
            'categoriesByTouch'
        ));
    }

    /**
     * Show create category form
     */
    public function create(Request $request): View
    {
        $selectedTouch = (float) $request->input('touch', 95);
        if ($selectedTouch < 50 || $selectedTouch > 120) {
            $selectedTouch = 95.0;
        }

        return view('admin.jewellery.categories.create', compact('selectedTouch'));
    }

    /**
     * Store new category
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:jewellery_categories,slug',
            'touch_value' => 'nullable|numeric|min:50|max:120',
            'touch_label' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:50',
            'making_charge_type' => 'required|in:percentage,per_gram,flat',
            'making_charge_value' => 'required|numeric|min:0',
            'min_making_charge' => 'nullable|numeric|min:0',
            'benchmark_weight' => 'nullable|numeric|min:0.001',
            'min_weight' => 'nullable|numeric|min:0',
            'max_weight' => 'nullable|numeric|min:0',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if (empty($validated['touch_label']) && !empty($validated['touch_value'])) {
            $validated['touch_label'] = 'Touch ' . rtrim(rtrim((string)$validated['touch_value'], '0'), '.');
        }

        $validated['slug'] = $validated['slug'] ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $validated['category_type'] = $request->input('category_type', (!empty($validated['touch_value']) ? 'touch' : 'item'));
        $validated['is_touch_base'] = ($validated['category_type'] === 'touch');

        JewelleryCategory::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', "Category '{$validated['name']}' created successfully with customized making charge.");
    }

    /**
     * Show edit category form
     */
    public function edit(JewelleryCategory $category): View
    {
        return view('admin.jewellery.categories.edit', compact('category'));
    }

    /**
     * Update category & making charges
     */
    public function update(Request $request, JewelleryCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:jewellery_categories,slug,' . $category->id,
            'touch_value' => 'nullable|numeric|min:50|max:120',
            'touch_label' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:50',
            'making_charge_type' => 'required|in:percentage,per_gram,flat',
            'making_charge_value' => 'required|numeric|min:0',
            'min_making_charge' => 'nullable|numeric|min:0',
            'benchmark_weight' => 'nullable|numeric|min:0.001',
            'min_weight' => 'nullable|numeric|min:0',
            'max_weight' => 'nullable|numeric|min:0',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if (empty($validated['touch_label']) && !empty($validated['touch_value'])) {
            $validated['touch_label'] = 'Touch ' . rtrim(rtrim((string)$validated['touch_value'], '0'), '.');
        }

        $validated['is_active'] = $request->has('is_active');

        $validated['category_type'] = $request->input('category_type', (!empty($validated['touch_value']) ? 'touch' : ($category->category_type ?? 'item')));
        $validated['is_touch_base'] = ($validated['category_type'] === 'touch');

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', "Category '{$category->name}' and its making charges updated successfully! All products in this category will reflect the updated making charge.");
    }

    /**
     * Delete category
     */
    public function destroy(JewelleryCategory $category): RedirectResponse
    {
        if ($category->items()->count() > 0) {
            return redirect()->back()->with('error', "Cannot delete category with active jewellery items. Please reassign or delete the items first.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', "Category deleted.");
    }

    /**
     * Bulk or individual update of Making Charges (MC) for each Touch Base (92–105).
     */
    public function updateTouchMakingCharges(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'touches' => ['required', 'array'],
            'touches.*.making_charge_type' => ['required', 'in:percentage,per_gram,flat'],
            'touches.*.making_charge_value' => ['required', 'numeric', 'min:0'],
            'touches.*.min_making_charge' => ['nullable', 'numeric', 'min:0'],
        ]);

        $updatedCount = 0;
        foreach ($validated['touches'] as $touchKey => $mcData) {
            $touchVal = (int) $touchKey;
            if ($touchVal < 50 || $touchVal > 120) {
                continue;
            }

            $category = JewelleryCategory::touchCategories()
                ->where('touch_value', $touchVal)
                ->first();

            if ($category) {
                $category->update([
                    'making_charge_type' => $mcData['making_charge_type'],
                    'making_charge_value' => $mcData['making_charge_value'],
                    'min_making_charge' => $mcData['min_making_charge'] ?? null,
                ]);
            } else {
                JewelleryCategory::updateOrCreate(
                    ['slug' => "touch-{$touchVal}"],
                    [
                        'name' => "Touch {$touchVal}",
                        'category_type' => 'touch',
                        'is_touch_base' => true,
                        'touch_value' => $touchVal,
                        'touch_label' => "Touch {$touchVal}",
                        'making_charge_type' => $mcData['making_charge_type'],
                        'making_charge_value' => $mcData['making_charge_value'],
                        'min_making_charge' => $mcData['min_making_charge'] ?? null,
                        'is_active' => true,
                        'sort_order' => $touchVal,
                    ]
                );
            }
            $updatedCount++;
        }

        return redirect()->route('admin.categories.index')
            ->with('success', "Updated Making Charges (MC) for {$updatedCount} Touch Base(s) successfully.");
    }
}
