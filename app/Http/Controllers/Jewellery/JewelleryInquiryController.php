<?php

namespace App\Http\Controllers\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryInquiry;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JewelleryInquiryController extends Controller
{
    /**
     * Show Custom Jewellery Design page with preferred reference image upload.
     */
    public function create(): View
    {
        return view('jewellery.custom_design');
    }

    /**
     * Store enquiry from product page or custom order form and route appropriately.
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
            'reference_image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('reference_image')) {
            $dir = public_path('uploads/custom_inquiries');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('reference_image');
            $filename = 'custom_' . time() . '_' . strtolower(Str::random(5)) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $validated['reference_image'] = 'uploads/custom_inquiries/' . $filename;
        }

        // Custom design requests without a specific shop item go directly to Super Admin
        if ($validated['inquiry_type'] === 'custom_design' && empty($validated['jewellery_item_id']) && empty($validated['collaborator_id'])) {
            $validated['collaborator_id'] = null;
            unset($validated['lat'], $validated['lng']);
            $inquiry = JewelleryInquiry::create($validated);
            $whatsappUrl = 'https://wa.me/' . WhatsAppNotificationService::adminNumber() . '?text=' . rawurlencode(
                "✨ Custom Jewellery Design Request\nCustomer: {$inquiry->name}\nPhone: {$inquiry->phone}\nPurity: " . ($inquiry->preferred_purity ?? '22K') . "\nWeight: " . ($inquiry->desired_weight ? $inquiry->desired_weight . 'g' : 'Flexible') . "\nDetails: " . ($inquiry->message ?? 'Custom design')
            );

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your custom design request has been sent to our Master Atelier (Super Admin)!',
                    'whatsapp_url' => $whatsappUrl,
                ]);
            }

            return redirect()->back()
                ->with('inquiry_whatsapp_url', $whatsappUrl)
                ->with('success', 'Your custom jewellery design request has been sent to our Super Admin team!');
        }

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
