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
        $query = JewelleryInquiry::with('item')->latest();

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
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,responded,closed',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $inquiry->update($validated);

        return redirect()->back()->with('success', 'Inquiry updated successfully.');
    }
}
