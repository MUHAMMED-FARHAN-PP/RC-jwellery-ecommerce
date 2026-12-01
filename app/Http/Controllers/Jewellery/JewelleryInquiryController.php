<?php

namespace App\Http\Controllers\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryInquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JewelleryInquiryController extends Controller
{
    /**
     * Store enquiry from product page or custom order form
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'jewellery_item_id' => 'nullable|exists:jewellery_items,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'inquiry_type' => 'required|string|in:product_inquiry,custom_design,rate_alert,store_visit',
            'desired_weight' => 'nullable|numeric|min:0.1',
            'preferred_purity' => 'nullable|string|in:24K,22K,18K,14K',
            'message' => 'nullable|string|max:1000',
        ]);

        $inquiry = JewelleryInquiry::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Your inquiry has been received! Our jewellery concierge will call you shortly.',
            ]);
        }

        return redirect()->back()->with('success', 'Thank you! Our jewellery concierge will contact you shortly.');
    }
}
