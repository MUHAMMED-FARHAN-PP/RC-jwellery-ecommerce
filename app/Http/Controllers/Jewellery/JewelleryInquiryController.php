<?php

namespace App\Http\Controllers\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryInquiry;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JewelleryInquiryController extends Controller
{
    /**
     * Store enquiry from product page or custom order form and route to nearest shop's WhatsApp.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'jewellery_item_id' => 'nullable|exists:jewellery_items,id',
            'collaborator_id' => 'nullable|exists:collaborators,id',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'inquiry_type' => 'required|string|in:product_inquiry,custom_design,rate_alert,store_visit',
            'desired_weight' => 'nullable|numeric|min:0.1',
            'preferred_purity' => 'nullable|string|in:24K,22K,18K,14K',
            'message' => 'nullable|string|max:1000',
        ]);

        $itemCollabId = null;
        if (!empty($validated['jewellery_item_id'])) {
            $selectedItem = \App\Models\JewelleryItem::find($validated['jewellery_item_id']);
            if ($selectedItem && $selectedItem->collaborator_id) {
                $itemCollabId = (int) $selectedItem->collaborator_id;
            }
        }

        $lat = isset($validated['lat']) ? (float) $validated['lat'] : null;
        $lng = isset($validated['lng']) ? (float) $validated['lng'] : null;
        $nearestCollab = WhatsAppNotificationService::resolveNearestCollaborator(
            $itemCollabId ?? (isset($validated['collaborator_id']) ? (int) $validated['collaborator_id'] : null),
            $lat,
            $lng
        );

        $validated['collaborator_id'] = $nearestCollab?->id;
        unset($validated['lat'], $validated['lng']);

        $inquiry = JewelleryInquiry::create($validated);
        $whatsappUrl = WhatsAppNotificationService::adminInquiryAlertUrl($inquiry);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Your inquiry has been routed to ' . ($nearestCollab?->shop_name ?? 'our nearest shop') . '!',
                'whatsapp_url' => $whatsappUrl,
                'collaborator_id' => $nearestCollab?->id,
            ]);
        }

        return redirect()->away($whatsappUrl)
            ->with('inquiry_whatsapp_url', $whatsappUrl);
    }
}
