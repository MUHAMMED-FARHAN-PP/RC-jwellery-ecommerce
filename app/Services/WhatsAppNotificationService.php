<?php

namespace App\Services;

use App\Models\CashCuttingBooking;
use App\Models\Collaborator;
use App\Models\JewelleryInquiry;
use App\Models\JewelleryOrder;
use App\Models\KeralaArea;
use App\Models\OldGoldEvaluation;
use App\Models\Setting;

class WhatsAppNotificationService
{
    private const DIVIDER = '━━━━━━━━━━━━━━━━━━━━━━━━';

    public static function sanitizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (strlen($digits) === 10) {
            return '91' . $digits;
        }

        return $digits ?: '919876543210';
    }

    public static function adminNumber(): string
    {
        return self::sanitizePhone(Setting::get('whatsapp_number', '919876543210'));
    }

    /**
     * Resolve the nearest active Collaborator Shop from explicit ID, live coordinates, or session.
     */
    public static function resolveNearestCollaborator(?int $collaboratorId = null, ?float $lat = null, ?float $lng = null): ?Collaborator
    {
        if ($collaboratorId) {
            $collab = Collaborator::where('is_active', true)->find($collaboratorId);
            if ($collab) {
                return $collab;
            }
        }

        if ($lat !== null && $lng !== null) {
            $nearest = KeralaArea::findNearestCollaborators($lat, $lng);
            $match = $nearest->firstWhere('within_radius', true) ?? $nearest->first();
            if ($match) {
                return $match;
            }
        }

        if (session('selected_collaborator_id')) {
            $sessionCollab = Collaborator::where('is_active', true)->find(session('selected_collaborator_id'));
            if ($sessionCollab) {
                return $sessionCollab;
            }
        }

        $sessLat = session('user_lat');
        $sessLng = session('user_lng');
        if ($sessLat !== null && $sessLng !== null) {
            $nearest = KeralaArea::findNearestCollaborators((float) $sessLat, (float) $sessLng);
            $match = $nearest->firstWhere('within_radius', true) ?? $nearest->first();
            if ($match) {
                return $match;
            }
        }

        return Collaborator::where('is_active', true)->first();
    }

    /**
     * Resolve the WhatsApp number of the nearest Collaborator Shop (never routes customer enquiries to Super Admin when a shop exists).
     */
    public static function resolveTargetNumber(?int $collaboratorId = null, ?float $lat = null, ?float $lng = null): string
    {
        $collab = self::resolveNearestCollaborator($collaboratorId, $lat, $lng);
        if ($collab) {
            $phone = $collab->whatsapp_number ?: $collab->phone;
            if (!empty($phone)) {
                return self::sanitizePhone($phone);
            }
        }

        return self::adminNumber();
    }

    public static function upiPayDeepLink(float $amount, string $refNumber): string
    {
        $upiId = Setting::get('upi_id', 'rcjewellery@okhdfcbank');
        $holder = Setting::get('cash_receiving_account_holder', Setting::get('site_name', 'RC JEWELLERY'));

        return sprintf(
            'upi://pay?pa=%s&pn=%s&am=%s&cu=INR&tn=%s',
            rawurlencode($upiId),
            rawurlencode($holder),
            number_format($amount, 2, '.', ''),
            rawurlencode($refNumber)
        );
    }

    public static function qrCodeImageUrl(float $amount, string $refNumber): string
    {
        $uploadedQr = Setting::get('upi_qr', '');
        if (!empty($uploadedQr) && file_exists(public_path($uploadedQr))) {
            return asset($uploadedQr);
        }

        return 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&data='
            . rawurlencode(self::upiPayDeepLink($amount, $refNumber));
    }

    /**
     * Format key-value pairs into a pixel-aligned WhatsApp monospace block.
     *
     * @param array<string, string> $rows
     */
    private static function formatAlignedBlock(array $rows): string
    {
        $maxLen = 0;
        foreach (array_keys($rows) as $label) {
            $len = mb_strlen((string) $label);
            if ($len > $maxLen) {
                $maxLen = $len;
            }
        }

        $lines = ['```'];
        foreach ($rows as $label => $value) {
            $padded = str_pad((string) $label, $maxLen, ' ');
            $lines[] = "{$padded} : {$value}";
        }
        $lines[] = '```';

        return implode("\n", $lines);
    }

    /**
     * Customer -> Admin WhatsApp Template for a Product Order (with aligned receipt blocks & item images).
     */
    public static function adminOrderAlertUrl(JewelleryOrder $order): string
    {
        $order->loadMissing('items.item.category');
        $siteName = strtoupper((string) Setting::get('site_name', 'RC JEWELLERY'));

        $lines = [
            "✨ *{$siteName}* ✨",
            '_New Jewellery Order Request_',
            self::DIVIDER,
            '',
            '📋 *ORDER & CUSTOMER DETAILS*',
            self::formatAlignedBlock([
                'Order No' => $order->order_number,
                'Date' => $order->created_at->format('d M Y, h:i A'),
                'Customer' => $order->customer_name,
                'Mobile' => $order->customer_phone,
                'Delivery' => "{$order->shipping_address}, {$order->city}, {$order->state} - {$order->pincode}",
            ]),
            '',
            '💎 *ORDERED ITEMS (' . $order->items->count() . ')*',
        ];

        foreach ($order->items as $index => $orderItem) {
            $num = $index + 1;
            $imageUrl = $orderItem->item?->image_url;

            $lines[] = "*{$num}. {$orderItem->item_name}*";
            $lines[] = self::formatAlignedBlock([
                'SKU' => $orderItem->sku,
                'Purity' => $orderItem->purity,
                'Net Gold' => number_format((float) $orderItem->net_gold_weight, 3) . ' g',
                'Quantity' => (string) $orderItem->quantity,
                'Item Total' => '₹' . number_format((float) $orderItem->total_amount),
            ]);
            if ($imageUrl) {
                $lines[] = '🖼️ *Item Photo:*';
                $lines[] = $imageUrl;
            }
            $lines[] = '';
        }

        $paymentRows = [
            'Grand Total' => '₹' . number_format((float) $order->grand_total),
            'Payment Mode' => strtoupper(str_replace('_', ' ', $order->payment_method)),
        ];
        if ($order->payment_method === 'advance_payment' || (float) $order->advance_paid > 0) {
            $paymentRows['Advance Amount'] = '₹' . number_format((float) $order->advance_paid);
            $paymentRows['Balance Due'] = '₹' . number_format((float) $order->balance_due);
            if ($order->advance_due_date) {
                $paymentRows['Selected Date'] = $order->advance_due_date->format('d M Y');
            }
        }

        $lines[] = '💰 *PAYMENT SUMMARY*';
        $lines[] = self::formatAlignedBlock($paymentRows);
        $lines[] = self::DIVIDER;
        $lines[] = ($order->payment_method === 'advance_payment')
            ? '📲 _Please share your QR code or Bank Account details so I can send the advance payment._'
            : '📲 _Please confirm my order and share payment details._';

        return 'https://wa.me/' . self::resolveTargetNumber($order->collaborator_id) . '?text=' . rawurlencode(implode("\n", $lines));
    }

    /**
     * Customer -> Admin WhatsApp Template for Old Gold Selling / Exchange.
     */
    public static function adminOldGoldAlertUrl(OldGoldEvaluation $eval): string
    {
        $siteName = strtoupper((string) Setting::get('site_name', 'RC JEWELLERY'));
        $typeLabel = $eval->exchange_type === 'exchange_jewellery' ? 'New Jewellery Exchange' : 'Instant Cash Payout';

        $lines = [
            "⚖️ *{$siteName}* ⚖️",
            '_Old Gold Valuation Request_',
            self::DIVIDER,
            '',
            '📋 *CUSTOMER DETAILS*',
            self::formatAlignedBlock([
                'Ref No' => $eval->evaluation_number,
                'Customer' => $eval->customer_name,
                'Mobile' => $eval->customer_mobile,
            ]),
            '',
            '🪙 *GOLD VALUATION SUMMARY*',
            self::formatAlignedBlock([
                'Item' => $eval->item_description,
                'Gross Wt' => number_format((float) $eval->gross_weight, 2) . ' g',
                'Touch' => number_format((float) $eval->touch_purity, 1) . '%',
                'Fine 24K' => number_format((float) $eval->fine_gold_grams, 3) . ' g',
                'Mode' => $typeLabel,
                'Exchange Val' => '₹' . number_format((float) $eval->total_exchange_value),
                'Cash Payout' => '₹' . number_format((float) $eval->cash_payout_value),
            ]),
            self::DIVIDER,
            '📲 _Please verify & schedule my old gold evaluation._',
        ];

        return 'https://wa.me/' . self::resolveTargetNumber($eval->collaborator_id) . '?text=' . rawurlencode(implode("\n", $lines));
    }

    /**
     * Customer -> Nearest Collaborator Shop WhatsApp Template for Jewellery Enquiry.
     */
    public static function adminInquiryAlertUrl(JewelleryInquiry $inquiry): string
    {
        $inquiry->loadMissing(['item', 'collaborator.area']);
        $shopName = $inquiry->collaborator?->shop_name ?? strtoupper((string) Setting::get('site_name', 'RC JEWELLERY'));

        $lines = [
            "💎 *{$shopName}* 💎",
            '_Customer Jewellery Enquiry_',
            self::DIVIDER,
            self::formatAlignedBlock([
                'Customer' => $inquiry->name,
                'Phone' => $inquiry->phone,
                'Type' => strtoupper(str_replace('_', ' ', $inquiry->inquiry_type)),
                'Item' => $inquiry->item?->name ?? 'General Jewellery Enquiry',
                'Purity' => $inquiry->preferred_purity ?? '22K',
            ]),
        ];

        if ($inquiry->message) {
            $lines[] = '';
            $lines[] = '📝 *MESSAGE*';
            $lines[] = $inquiry->message;
        }

        $lines[] = self::DIVIDER;
        $lines[] = '📲 _Sent directly to nearest partner shop._';

        return 'https://wa.me/' . self::resolveTargetNumber($inquiry->collaborator_id) . '?text=' . rawurlencode(implode("\n", $lines));
    }

    /**
     * Customer -> Admin WhatsApp Template for 24K Cash Cutting (Buy / Sell).
     */
    public static function adminCashCuttingAlertUrl(CashCuttingBooking $booking): string
    {
        $siteName = strtoupper((string) Setting::get('site_name', 'RC JEWELLERY'));
        $trade = $booking->isSell() ? 'SELL (Gold -> Cash)' : 'BUY (Cash -> Gold)';
        $rate = $booking->isSell()
            ? ($booking->payout_rate_24k ?? $booking->cash_cut_rate_24k)
            : $booking->cash_cut_rate_24k;

        $summaryRows = [
            '24K Weight' => number_format((float) $booking->gold_weight_grams, 3) . ' g',
            'Spot Bhav' => '₹' . number_format((float) $rate) . '/g',
            'Pay Mode' => strtoupper($booking->payment_method),
        ];
        if ($booking->upi_transaction_id) {
            $summaryRows['UPI UTR'] = $booking->upi_transaction_id;
        }
        $summaryRows['Total Amount'] = '₹' . number_format((float) $booking->net_payable_amount);

        $lines = [
            "🪙 *{$siteName}* 🪙",
            '_24K Cash Cutting Bullion Order_',
            self::DIVIDER,
            '',
            '📋 *BOOKING & CUSTOMER DETAILS*',
            self::formatAlignedBlock([
                'Booking No' => $booking->booking_number,
                'Trade Type' => $trade,
                'Customer' => $booking->customer_name,
                'Mobile' => $booking->customer_mobile,
                'PAN' => $booking->customer_pan,
            ]),
            '',
            '📊 *BULLION SUMMARY*',
            self::formatAlignedBlock($summaryRows),
            self::DIVIDER,
            '📲 _Please verify & confirm my 24K bullion booking._',
        ];

        return 'https://wa.me/' . self::adminNumber() . '?text=' . rawurlencode(implode("\n", $lines));
    }

    /**
     * Admin -> Customer WhatsApp Template (ordered items + images, no QR/UPI link; Admin shares payment personally).
     */
    public static function customerPaymentQrUrl(
        string $customerPhone,
        string $customerName,
        string $refNumber,
        float $amount,
        string $contextLabel = 'Order',
        ?JewelleryOrder $order = null
    ): string {
        $orderCollab = $order?->collaborator ?? null;
        $siteName = strtoupper((string) ($orderCollab?->shop_name ?: Setting::get('site_name', 'RC JEWELLERY')));
        $phone = self::sanitizePhone($customerPhone);

        $lines = [
            "✨ *{$siteName}* ✨",
            "Hello *{$customerName}* 🙏,",
            "Thank you for your {$contextLabel} (*#{$refNumber}*).",
            self::DIVIDER,
            '',
        ];

        if ($order) {
            $order->loadMissing(['items.item.category', 'collaborator']);
            $orderCollab = $order->collaborator;
            $lines[] = '💎 *YOUR ORDERED ITEMS*';
            foreach ($order->items as $index => $orderItem) {
                $num = $index + 1;
                $imageUrl = $orderItem->item?->image_url;

                $lines[] = "*{$num}. {$orderItem->item_name}*";
                $lines[] = self::formatAlignedBlock([
                    'Purity' => $orderItem->purity,
                    'Net Gold' => number_format((float) $orderItem->net_gold_weight, 3) . ' g',
                    'Qty' => (string) $orderItem->quantity,
                    'Total' => '₹' . number_format((float) $orderItem->total_amount),
                ]);
                if ($imageUrl) {
                    $lines[] = '🖼️ *Item Photo:*';
                    $lines[] = $imageUrl;
                }
                $lines[] = '';
            }
        }

        $summaryRows = [
            'Reference' => '#' . $refNumber,
            'Total Amount' => '₹' . number_format($amount),
        ];
        if ($order && (float) $order->advance_paid > 0) {
            $summaryRows['Advance Payable'] = '₹' . number_format((float) $order->advance_paid);
            $summaryRows['Balance Due'] = '₹' . number_format((float) $order->balance_due);
        }

        $shopUpiId = $orderCollab?->upi_id ?: (string) Setting::get('upi_id', '');
        $shopQrUrl = $orderCollab?->upi_qr_url;
        if (!$shopQrUrl && !$orderCollab) {
            $globalQr = (string) Setting::get('upi_qr', '');
            if (!empty($globalQr)) {
                $shopQrUrl = str_starts_with($globalQr, 'uploads/') ? asset($globalQr) : route('jewellery.store_qr');
            }
        }

        $lines[] = '💰 *ORDER SUMMARY*';
        $lines[] = self::formatAlignedBlock($summaryRows);

        if (!empty($shopUpiId) || !empty($shopQrUrl)) {
            $lines[] = '';
            $lines[] = '📲 *SHOP PAYMENT DETAILS*';
            if (!empty($shopUpiId)) {
                $lines[] = 'UPI ID: `' . $shopUpiId . '`';
            }
            if (!empty($shopQrUrl)) {
                $lines[] = 'Payment QR: ' . $shopQrUrl;
            }
        }

        $lines[] = self::DIVIDER;
        $lines[] = (!empty($shopQrUrl) || !empty($shopUpiId))
            ? 'Please pay using the shop QR / UPI above and submit your UTR on the order page. Your order will be confirmed once verified.'
            : 'We have received your order and will share our payment details with you personally to confirm.';

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode(implode("\n", $lines));
    }

    /**
     * Admin -> Customer WhatsApp Template for Old Gold Evaluation / Payout.
     */
    public static function customerOldGoldWhatsAppUrl(OldGoldEvaluation $eval): string
    {
        $siteName = strtoupper((string) Setting::get('site_name', 'RC JEWELLERY'));
        $phone = self::sanitizePhone($eval->customer_mobile);

        $lines = [
            "⚖️ *{$siteName}* ⚖️",
            "Hello *{$eval->customer_name}* 🙏,",
            "Here is your Old Gold Valuation summary (*#{$eval->evaluation_number}*):",
            self::DIVIDER,
            '',
            self::formatAlignedBlock([
                'Gross Wt' => number_format((float) $eval->gross_weight, 2) . ' g',
                'Fine 24K' => number_format((float) $eval->fine_gold_grams, 3) . ' g',
                'Exchange Val' => '₹' . number_format((float) $eval->total_exchange_value),
                'Cash Payout' => '₹' . number_format((float) $eval->cash_payout_value),
            ]),
            self::DIVIDER,
            'Our store concierge is ready to assist you with XRF verification & settlement.',
        ];

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode(implode("\n", $lines));
    }
}
