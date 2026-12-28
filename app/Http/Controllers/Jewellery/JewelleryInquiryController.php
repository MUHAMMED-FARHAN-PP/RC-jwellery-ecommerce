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
            'preferred_reply_channel' => 'nullable|string|in:in_house_chat,whatsapp',
            'desired_weight' => 'nullable|numeric|min:0.1',
            'preferred_purity' => 'nullable|string|in:24K,22K,18K,14K',
            'message' => 'nullable|string|max:1000',
            'reference_image' => 'nullable|image|max:5120',
        ]);

        if (auth()->check()) {
            $validated['user_id'] = auth()->id();
        }
        $replyChannel = $validated['preferred_reply_channel'] ?? ($validated['inquiry_type'] === 'custom_design' ? 'in_house_chat' : 'whatsapp');
        $validated['preferred_reply_channel'] = $replyChannel;

        if ($request->hasFile('reference_image')) {
            $path = $request->file('reference_image')->store('custom_inquiries', 'public');
            $validated['reference_image'] = $path;
        }

        // All custom design requests go directly to Super Admin (never to collaborator shops)
        if ($validated['inquiry_type'] === 'custom_design') {
            $validated['collaborator_id'] = null;
            $validated['jewellery_item_id'] = null;
            unset($validated['lat'], $validated['lng']);
            $inquiry = JewelleryInquiry::create($validated);

            if (!empty($inquiry->message)) {
                $inquiry->messages()->create([
                    'sender_type' => 'customer',
                    'sender_name' => $inquiry->name,
                    'message' => $inquiry->message,
                ]);
            }

            $recentIds = session()->get('recent_inquiry_ids', []);
            $recentIds[] = $inquiry->id;
            session()->put('recent_inquiry_ids', array_values(array_unique($recentIds)));

            $whatsappUrl = 'https://wa.me/' . WhatsAppNotificationService::adminNumber() . '?text=' . rawurlencode(
                "✨ Custom Jewellery Design Request\nCustomer: {$inquiry->name}\nPhone: {$inquiry->phone}\nPurity: " . ($inquiry->preferred_purity ?? '22K') . "\nWeight: " . ($inquiry->desired_weight ? $inquiry->desired_weight . 'g' : 'Flexible') . "\nDetails: " . ($inquiry->message ?? 'Custom design')
            );

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your custom design request has been sent to our Master Atelier (Super Admin)!',
                    'whatsapp_url' => $whatsappUrl,
                    'chat_url' => route('jewellery.inquiries.chat', $inquiry->id),
                ]);
            }

            if ($replyChannel === 'in_house_chat') {
                return redirect()->route('jewellery.inquiries.chat', $inquiry->id)
                    ->with('inquiry_whatsapp_url', $whatsappUrl)
                    ->with('success', 'Your custom design request is live in our In-House Chat! Super Admin will reply here shortly.');
            }

            return redirect()->back()
                ->with('inquiry_whatsapp_url', $whatsappUrl)
                ->with('chat_url', route('jewellery.inquiries.chat', $inquiry->id))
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
        if (!empty($inquiry->message)) {
            $inquiry->messages()->create([
                'sender_type' => 'customer',
                'sender_name' => $inquiry->name,
                'message' => $inquiry->message,
            ]);
        }

        $recentIds = session()->get('recent_inquiry_ids', []);
        $recentIds[] = $inquiry->id;
        session()->put('recent_inquiry_ids', array_values(array_unique($recentIds)));

        $whatsappUrl = WhatsAppNotificationService::adminInquiryAlertUrl($inquiry);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Your inquiry has been routed to ' . ($nearestCollab?->shop_name ?? 'our nearest shop') . '!',
                'whatsapp_url' => $whatsappUrl,
                'chat_url' => route('jewellery.inquiries.chat', $inquiry->id),
                'collaborator_id' => $nearestCollab?->id,
            ]);
        }

        if ($replyChannel === 'in_house_chat') {
            return redirect()->route('jewellery.inquiries.chat', $inquiry->id)
                ->with('inquiry_whatsapp_url', $whatsappUrl)
                ->with('success', 'Your inquiry is now open in In-House Chat! You can message or switch to WhatsApp anytime.');
        }

        return redirect()->away($whatsappUrl)
            ->with('inquiry_whatsapp_url', $whatsappUrl);
    }

    /**
     * List customer's inquiries and custom design requests.
     */
    public function myInquiries(): \Illuminate\View\View
    {
        $user = auth()->user();

        $inquiries = JewelleryInquiry::with(['item', 'collaborator.area'])
            ->withCount('messages')
            ->withMax('messages', 'created_at')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
                if (!empty($user->phone)) {
                    $q->orWhere('phone', $user->phone);
                }
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('jewellery.inquiries.index', compact('inquiries'));
    }

    /**
     * Show customer's In-House Chat thread for an inquiry (with WhatsApp option).
     */
    public function chat(JewelleryInquiry $inquiry): \Illuminate\View\View
    {
        $this->authorizeCustomerInquiry($inquiry);
        $inquiry->load(['item', 'collaborator.area', 'messages']);

        return view('jewellery.inquiries.chat', compact('inquiry'));
    }

    /**
     * Post a customer reply in the In-House Chat thread.
     */
    public function reply(Request $request, JewelleryInquiry $inquiry): RedirectResponse
    {
        $this->authorizeCustomerInquiry($inquiry);

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $inquiry->messages()->create([
            'sender_type' => 'customer',
            'sender_name' => auth()->user()?->name ?? $inquiry->name,
            'message' => trim($validated['message']),
        ]);

        if ($inquiry->status === 'closed') {
            $inquiry->update(['status' => 'in_progress']);
        }

        return redirect()->back()->with('success', 'Message sent.');
    }

    /**
     * Serve the uploaded custom design image to the owning customer.
     */
    public function designImage(JewelleryInquiry $inquiry): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authorizeCustomerInquiry($inquiry);

        if (!$inquiry->reference_image || !\Illuminate\Support\Facades\Storage::disk('public')->exists($inquiry->reference_image)) {
            abort(404);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->response($inquiry->reference_image);
    }

    private function authorizeCustomerInquiry(JewelleryInquiry $inquiry): void
    {
        $recentIds = session()->get('recent_inquiry_ids', []);
        if (in_array($inquiry->id, $recentIds, true)) {
            return;
        }

        $user = auth()->user();
        if ($user) {
            if ($inquiry->user_id === $user->id || (!empty($user->email) && $inquiry->email === $user->email) || (!empty($user->phone) && $inquiry->phone === $user->phone)) {
                return;
            }
        }

        abort(403, 'You do not have access to this inquiry chat.');
    }
}
