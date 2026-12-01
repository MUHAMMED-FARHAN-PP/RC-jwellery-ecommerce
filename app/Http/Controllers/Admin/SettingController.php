<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'site_name' => Setting::get('site_name', 'RC JEWELLERY'),
            'site_tagline' => Setting::get('site_tagline', 'Exquisite Craftsmanship • Transparent Daily Gold Pricing'),
            'gst_rate' => Setting::get('gst_rate', '3.0'),
            'site_email' => Setting::get('site_email', 'contact@rcjewellery.com'),
            'site_phone' => Setting::get('site_phone', '+91 98765 43210'),
            'store_address' => Setting::get('store_address', '402, Gold Souk Plaza, Zaveri Bazaar, Mumbai, Maharashtra 400002'),
            'whatsapp_number' => Setting::get('whatsapp_number', '919876543210'),
            'currency_symbol' => Setting::get('currency_symbol', '₹'),
            'currency_code' => Setting::get('currency_code', 'INR'),
            'upi_id' => Setting::get('upi_id', 'rcjewellery@okhdfcbank'),
            'bank_details' => Setting::get('bank_details', "RC Jewellery Works Pvt Ltd\nBank: HDFC Bank\nAccount: 50200012345678\nIFSC: HDFC0000123\nBranch: Zaveri Bazaar"),
            'site_logo' => Setting::get('site_logo', ''),
            'site_favicon' => Setting::get('site_favicon', ''),
            'upi_qr' => Setting::get('upi_qr', ''),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_tagline' => 'nullable|string|max:500',
            'gst_rate' => 'required|numeric|min:0|max:100',
            'site_email' => 'nullable|email|max:255',
            'site_phone' => 'nullable|string|max:50',
            'store_address' => 'nullable|string|max:500',
            'whatsapp_number' => 'nullable|string|max:50',
            'currency_symbol' => 'nullable|string|max:10',
            'currency_code' => 'nullable|string|max:10',
            'upi_id' => 'nullable|string|max:100',
            'bank_details' => 'nullable|string',
            'site_logo' => 'nullable|image|max:3072',
            'site_favicon' => 'nullable|image|max:1024',
            'upi_qr' => 'nullable|image|max:2048',
        ]);

        foreach (['site_name', 'site_tagline', 'gst_rate', 'site_email', 'site_phone', 'store_address', 'whatsapp_number', 'currency_symbol', 'currency_code', 'upi_id', 'bank_details'] as $field) {
            if (isset($validated[$field])) {
                Setting::set($field, $validated[$field]);
            }
        }

        if ($request->hasFile('site_logo')) {
            $file = $request->file('site_logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            Setting::set('site_logo', 'uploads/' . $filename);
        }

        if ($request->hasFile('site_favicon')) {
            $file = $request->file('site_favicon');
            $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            Setting::set('site_favicon', 'uploads/' . $filename);
        }

        if ($request->hasFile('upi_qr')) {
            $file = $request->file('upi_qr');
            $filename = 'upi_qr_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            Setting::set('upi_qr', 'uploads/' . $filename);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Store settings and GST configuration updated successfully.');
    }
}
