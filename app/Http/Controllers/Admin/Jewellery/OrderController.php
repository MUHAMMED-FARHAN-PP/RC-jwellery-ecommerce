<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryOrder;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * List all jewellery orders
     */
    public function index(Request $request): View
    {
        $query = JewelleryOrder::with('items.item.category')->latest();

        $user = auth()->user();
        if ($user && $user->isCollaborator()) {
            $collabId = $user->collaboratorProfile?->id ?? 0;
            $query->where('collaborator_id', $collabId);
        }

        if ($request->filled('status')) {
            $query->where('order_status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $s = ltrim(trim((string) $request->input('search')), '#');
            $query->where(function ($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
                  ->orWhere('customer_name', 'like', "%{$s}%")
                  ->orWhere('customer_phone', 'like', "%{$s}%")
                  ->orWhere('customer_email', 'like', "%{$s}%");
                if (is_numeric($s)) {
                    $q->orWhere('id', (int) $s);
                }
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        $baseCountQuery = JewelleryOrder::query();
        if ($user && $user->isCollaborator()) {
            $baseCountQuery->where('collaborator_id', $user->collaboratorProfile?->id ?? 0);
        }

        $counts = [
            'all' => (clone $baseCountQuery)->count(),
            'pending' => (clone $baseCountQuery)->where('order_status', 'pending')->count(),
            'confirmed' => (clone $baseCountQuery)->where('order_status', 'confirmed')->count(),
            'crafting' => (clone $baseCountQuery)->where('order_status', 'crafting')->count(),
            'dispatched' => (clone $baseCountQuery)->where('order_status', 'dispatched')->count(),
            'delivered' => (clone $baseCountQuery)->where('order_status', 'delivered')->count(),
        ];

        $upiId = Setting::get('upi_id', 'rcjewellery@okhdfcbank');
        $upiQr = Setting::get('upi_qr', '');

        return view('admin.jewellery.orders.index', compact('orders', 'counts', 'upiId', 'upiQr'));
    }

    /**
     * Show order details & printable invoice receipt
     */
    public function show(JewelleryOrder $order): View
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $order->collaborator_id !== ($user->collaboratorProfile?->id ?? 0)) {
            abort(403, 'You can only view orders belonging to your own shop.');
        }

        $order->load(['items.item.category', 'user']);

        return view('admin.jewellery.orders.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, JewelleryOrder $order): RedirectResponse
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $order->collaborator_id !== ($user->collaboratorProfile?->id ?? 0)) {
            abort(403, 'You can only update orders belonging to your own shop.');
        }

        $validated = $request->validate([
            'order_status' => 'required|in:pending,confirmed,crafting,dispatched,delivered,cancelled',
            'payment_status' => 'nullable|in:pending,paid,verified,failed',
        ]);

        $order->update($validated);

        return redirect()->back()->with('success', "Order #{$order->order_number} status updated to " . ucfirst($validated['order_status']));
    }

    /**
     * Manually confirm payment received by Admin for a customer order.
     */
    public function confirmPayment(JewelleryOrder $order): RedirectResponse
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $order->collaborator_id !== ($user->collaboratorProfile?->id ?? 0)) {
            abort(403, 'You can only confirm payment for orders belonging to your own shop.');
        }

        $order->update([
            'payment_status' => 'paid',
            'order_status' => $order->order_status === 'pending' ? 'confirmed' : $order->order_status,
        ]);

        return redirect()->back()->with('success', "Payment manually confirmed for Order #{$order->order_number}.");
    }

    /**
     * Save UPI ID and Payment QR Code for direct customer WhatsApp dispatch.
     */
    public function updateUpiQr(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'upi_id' => ['required', 'string', 'max:100'],
            'upi_qr' => ['nullable', 'image', 'max:2048'],
            'remove_qr' => ['nullable', 'boolean'],
        ]);

        Setting::set('upi_id', trim($validated['upi_id']));

        if ($request->boolean('remove_qr')) {
            Setting::set('upi_qr', '');
        } elseif ($request->hasFile('upi_qr')) {
            $file = $request->file('upi_qr');
            $filename = 'upi_qr_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            Setting::set('upi_qr', 'uploads/' . $filename);
        }

        return redirect()->back()->with('success', 'UPI ID and Payment QR Code updated. Ready to send to customers on WhatsApp!');
    }
}
