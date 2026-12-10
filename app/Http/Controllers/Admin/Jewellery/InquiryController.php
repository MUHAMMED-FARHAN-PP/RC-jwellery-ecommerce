<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    /**
     * List all customer inquiries & custom requests
     */
    public function index(Request $request): View
    {
        $query = JewelleryInquiry::with(['item', 'collaborator.area'])->latest();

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
}
