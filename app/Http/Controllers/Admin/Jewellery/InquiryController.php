<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    /**
     * List all customer inquiries & custom requests
     */
    public function index(Request $request): View
    {
        $query = JewelleryInquiry::with(['item', 'collaborator.area'])->withCount('messages')->latest();

        $user = auth()->user();
        if ($user && $user->isCollaborator()) {
            $collabId = $user->collaboratorProfile?->id ?? 0;
            $query->where('collaborator_id', $collabId);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $inquiries = $query->paginate(20)->withQueryString();

        return view('admin.jewellery.inquiries.index', compact('inquiries'));
    }

    /**
     * Update inquiry status and admin notes
     */
    public function update(Request $request, JewelleryInquiry $inquiry): RedirectResponse
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $inquiry->collaborator_id !== $user->collaboratorProfile?->id) {
            abort(403, 'You can only manage inquiries for your own shop.');
        }

        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,responded,closed',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $inquiry->update($validated);

        return redirect()->back()->with('success', 'Inquiry updated successfully.');
    }

    /**
     * Serve the uploaded custom design reference image to Super Admin (or owning shop).
     */
    public function designImage(JewelleryInquiry $inquiry): StreamedResponse
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $inquiry->collaborator_id !== $user->collaboratorProfile?->id) {
            abort(403, 'You can only view design images for your own shop.');
        }

        if (!$inquiry->reference_image || !Storage::disk('public')->exists($inquiry->reference_image)) {
            abort(404);
        }

        return Storage::disk('public')->response($inquiry->reference_image);
    }

    /**
     * Show In-House Chat thread for an inquiry (with WhatsApp option).
     */
    public function chat(JewelleryInquiry $inquiry): View
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $inquiry->collaborator_id !== $user->collaboratorProfile?->id) {
            abort(403, 'You can only view inquiries for your own shop.');
        }

        $inquiry->load(['item', 'collaborator.area', 'messages']);

        return view('admin.jewellery.inquiries.chat', compact('inquiry'));
    }

    /**
     * Send an In-House Chat reply from Admin/Seller to the customer.
     */
    public function reply(Request $request, JewelleryInquiry $inquiry): RedirectResponse
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $inquiry->collaborator_id !== $user->collaboratorProfile?->id) {
            abort(403, 'You can only reply to inquiries for your own shop.');
        }

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $senderName = $user?->isCollaborator()
            ? ($user->collaboratorProfile?->shop_name ?? $user->name)
            : ($user?->name ?? 'Super Admin');

        $inquiry->messages()->create([
            'sender_type' => 'admin',
            'sender_name' => $senderName,
            'message' => trim($validated['message']),
        ]);

        if (in_array($inquiry->status, ['new', 'in_progress'], true)) {
            $inquiry->update(['status' => 'responded']);
        }

        return redirect()->back()->with('success', 'Reply sent in In-House Chat.');
    }
}
