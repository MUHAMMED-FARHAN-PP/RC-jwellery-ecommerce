<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryOrder;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    /**
     * List all jewellery orders
     */
    public function index(Request $request): View
    {
        $query = JewelleryOrder::with(['items.item.category', 'collaborator.area'])->latest();

        $user = auth()->user();
        if ($user && $user->isCollaborator()) {
            $collabId = $user->collaboratorProfile?->id ?? 0;
            $query->where('collaborator_id', $collabId);
        }

        if ($request->filled('status')) {
            $query->where('order_status', $request->input('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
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
            'advance' => (clone $baseCountQuery)->where('payment_method', 'advance_payment')->count(),
            'payment_pending' => (clone $baseCountQuery)->where('payment_status', 'pending')->count(),
        ];

        if ($user && $user->isCollaborator() && $user->collaboratorProfile) {
            $collab = $user->collaboratorProfile;
            $upiId = (string) ($collab->upi_id ?? '');
            $upiQr = (string) ($collab->upi_qr ?? '');
            $upiQrUrl = $collab->upi_qr_url;
            $qrOwnerLabel = $collab->shop_name;
        } else {
            $upiId = (string) Setting::get('upi_id', 'rcjewellery@okhdfcbank');
            $upiQr = (string) Setting::get('upi_qr', '');
            $upiQrUrl = null;
            if (!empty($upiQr)) {
                $upiQrUrl = str_starts_with($upiQr, 'uploads/')
                    ? asset($upiQr)
                    : route('jewellery.store_qr');
            }
            $qrOwnerLabel = 'Main Store';
        }

        return view('admin.jewellery.orders.index', compact('orders', 'counts', 'upiId', 'upiQr', 'upiQrUrl', 'qrOwnerLabel'));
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

        $order->load(['items.item.category', 'user', 'collaborator.area']);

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
            'order_status' => 'nullable|in:pending,confirmed,crafting,dispatched,delivered,cancelled',
            'payment_status' => 'nullable|in:pending,paid,verified,failed',
        ]);

        $updateData = array_filter($validated, fn ($v) => $v !== null);
        if (in_array($updateData['payment_status'] ?? null, ['paid', 'verified'], true) && $order->order_status === 'pending' && empty($updateData['order_status'])) {
            $updateData['order_status'] = 'confirmed';
        }

        $order->update($updateData);

        return redirect()->back()->with('success', "Order #{$order->order_number} status updated.");
    }

    /**
     * Manually verify & confirm payment received by Admin or Seller for a customer order.
     */
    public function confirmPayment(Request $request, JewelleryOrder $order): RedirectResponse
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $order->collaborator_id !== ($user->collaboratorProfile?->id ?? 0)) {
            abort(403, 'You can only verify payment for orders belonging to your own shop.');
        }

        $validated = $request->validate([
            'payment_reference' => 'nullable|string|max:100',
        ]);

        $updateData = [
            'payment_status' => 'verified',
            'order_status' => $order->order_status === 'pending' ? 'confirmed' : $order->order_status,
        ];

        if (!empty($validated['payment_reference'])) {
            $updateData['payment_reference'] = trim($validated['payment_reference']);
        }

        $order->update($updateData);

        return redirect()->back()->with('success', "Payment verified for Order #{$order->order_number}.");
    }

    /**
     * Stream uploaded customer payment screenshot to Super Admin or owning shop.
     */
    public function paymentProof(JewelleryOrder $order): StreamedResponse
    {
        $user = auth()->user();
        if ($user && $user->isCollaborator() && $order->collaborator_id !== ($user->collaboratorProfile?->id ?? 0)) {
            abort(403, 'You can only view payment proofs for orders belonging to your own shop.');
        }

        if (!$order->payment_proof || !Storage::disk('public')->exists($order->payment_proof)) {
            abort(404);
        }

        return Storage::disk('public')->response($order->payment_proof);
    }

    /**
     * Save UPI ID and Payment QR Code per shop (or Main Store for Super Admin).
     */
    public function updateUpiQr(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'upi_id' => ['nullable', 'string', 'max:120'],
            'upi_qr' => ['nullable', 'image', 'max:4096'],
            'remove_qr' => ['nullable', 'boolean'],
        ]);

        $user = auth()->user();
        $upiId = trim((string) ($validated['upi_id'] ?? ''));

        if ($user && $user->isCollaborator() && $user->collaboratorProfile) {
            $collab = $user->collaboratorProfile;
            $updateData = ['upi_id' => $upiId ?: null];

            if ($request->boolean('remove_qr')) {
                $updateData['upi_qr'] = null;
            } elseif ($request->hasFile('upi_qr')) {
                $updateData['upi_qr'] = $request->file('upi_qr')->store('shop_qrs', 'public');
            }

            $collab->update($updateData);

            return redirect()->back()->with('success', "{$collab->shop_name} UPI ID and Payment QR updated! Ready to share on WhatsApp.");
        }

        Setting::set('upi_id', $upiId);

        if ($request->boolean('remove_qr')) {
            Setting::set('upi_qr', '');
        } elseif ($request->hasFile('upi_qr')) {
            Setting::set('upi_qr', $request->file('upi_qr')->store('shop_qrs', 'public'));
        }

        return redirect()->back()->with('success', 'Main Store UPI ID and Payment QR Code updated. Ready to send to customers on WhatsApp!');
    }
}
