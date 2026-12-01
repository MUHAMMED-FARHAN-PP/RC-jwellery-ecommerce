<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\Jewellery as AdminJewellery;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Jewellery\CashCuttingController;
use App\Http\Controllers\Jewellery\InvestmentSchemeController;
use App\Http\Controllers\Jewellery\JewelleryCartController;
use App\Http\Controllers\Jewellery\JewelleryHomeController;
use App\Http\Controllers\Jewellery\JewelleryInquiryController;
use App\Http\Controllers\Jewellery\JewelleryProductController;
use App\Http\Controllers\Jewellery\OldGoldController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ==========================================
// CUSTOMER JEWELLERY STOREFRONT
// ==========================================

Route::get('/', [JewelleryHomeController::class, 'index'])->name('home');
Route::get('/jewellery', [JewelleryHomeController::class, 'index'])->name('jewellery.home');
Route::get('/shop', [JewelleryProductController::class, 'index'])->name('jewellery.products.index');
Route::get('/category/{slug}', [JewelleryProductController::class, 'category'])->name('jewellery.category.show');
Route::get('/product/{slug}', [JewelleryProductController::class, 'show'])->name('jewellery.products.show');

// Live Gold Price Calculator & Dynamic Pricing API
Route::get('/calculator', [JewelleryHomeController::class, 'calculator'])->name('jewellery.calculator');
Route::post('/api/calculator/estimate', [JewelleryHomeController::class, 'calculatePriceAjax'])->name('jewellery.calculator.ajax');

// Kerala Gold Rate JSON API (Standard ponn.in / AKGSMA Open Format)
Route::get('/kerala_gold_rate_today.json', [\App\Http\Controllers\Api\KeralaGoldRateApiController::class, 'today'])->name('jewellery.kerala_gold_rate_root_json');
Route::get('/api/kerala-gold-rate', [\App\Http\Controllers\Api\KeralaGoldRateApiController::class, 'today'])->name('jewellery.kerala_gold_rate_api');
Route::get('/api/kerala-gold-rate/today.json', [\App\Http\Controllers\Api\KeralaGoldRateApiController::class, 'today'])->name('jewellery.kerala_gold_rate_today_json');
Route::get('/api/gold-rates', [\App\Http\Controllers\Api\KeralaGoldRateApiController::class, 'today'])->name('jewellery.gold_rates_api');

/*
|--------------------------------------------------------------------------
| 1. GOLD INVESTMENT SCHEME (Swarna Nidhi - 11+1 Months) [PAUSED FOR FUTURE USE]
|--------------------------------------------------------------------------
| Uncomment these routes whenever you wish to re-enable investment schemes.
Route::get('/investment-scheme', [InvestmentSchemeController::class, 'index'])->name('jewellery.scheme.index');
Route::post('/investment-scheme/enroll', [InvestmentSchemeController::class, 'enroll'])->name('jewellery.scheme.enroll');
Route::get('/investment-scheme/passbook/{accountNumber}', [InvestmentSchemeController::class, 'passbook'])->name('jewellery.scheme.passbook');
Route::post('/investment-scheme/find-passbook', [InvestmentSchemeController::class, 'findPassbook'])->name('jewellery.scheme.find_passbook');
*/

// 2. 24K CASH CUTTING SCHEME
Route::get('/cash-cutting-scheme', [CashCuttingController::class, 'index'])->name('jewellery.cash_cutting.index');
Route::post('/cash-cutting-scheme/book', [CashCuttingController::class, 'book'])->name('jewellery.cash_cutting.book');
Route::get('/cash-cutting-scheme/voucher/{bookingNumber}', [CashCuttingController::class, 'voucher'])->name('jewellery.cash_cutting.voucher');
Route::post('/api/cash-cutting/estimate', [CashCuttingController::class, 'calculateAjax'])->name('jewellery.cash_cutting.ajax');

// 3. OLD GOLD RATE CALCULATION & EXCHANGE
Route::get('/old-gold-calculator', [OldGoldController::class, 'index'])->name('jewellery.old_gold.index');
Route::post('/old-gold/submit-request', [OldGoldController::class, 'submitRequest'])->name('jewellery.old_gold.submit');
Route::post('/api/old-gold/estimate', [OldGoldController::class, 'calculateAjax'])->name('jewellery.old_gold.ajax');

// Shopping Cart & Checkout
Route::get('/cart', [JewelleryCartController::class, 'index'])->name('jewellery.cart');
Route::post('/cart/add', [JewelleryCartController::class, 'add'])->name('jewellery.cart.add');
Route::post('/cart/update', [JewelleryCartController::class, 'update'])->name('jewellery.cart.update');
Route::delete('/cart/remove/{id}', [JewelleryCartController::class, 'remove'])->name('jewellery.cart.remove');
Route::get('/checkout', [JewelleryCartController::class, 'checkout'])->name('jewellery.checkout');
Route::post('/checkout/place-order', [JewelleryCartController::class, 'placeOrder'])->name('jewellery.order.place');
Route::get('/order-confirmation/{orderNumber}', [JewelleryCartController::class, 'orderConfirmation'])->name('jewellery.order.confirmation');

// Inquiries / Custom Quotes
Route::post('/inquiry/submit', [JewelleryInquiryController::class, 'store'])->name('jewellery.inquiry.store');

// ==========================================
// AUTHENTICATION
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated User Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ==========================================
// SUPER ADMIN DASHBOARD & CONTROLS
// ==========================================
Route::prefix('admin')->name('admin.')->middleware(['role:admin'])->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // 1. Live Gold & Metal Gram Rates Manager (Manual Rate Changing & Bullion Automation)
    Route::get('/metal-rates', [AdminJewellery\MetalRateController::class, 'index'])->name('metal-rates.index');
    Route::post('/metal-rates/update', [AdminJewellery\MetalRateController::class, 'update'])->name('metal-rates.update');
    Route::post('/metal-rates/switch-mode', [AdminJewellery\MetalRateController::class, 'switchMode'])->name('metal-rates.switch_mode');
    Route::post('/metal-rates/sync-bullion', [AdminJewellery\MetalRateController::class, 'syncBullion'])->name('metal-rates.sync_bullion');
    Route::post('/metal-rates/store-charges', [AdminJewellery\MetalRateController::class, 'updateStoreCharges'])->name('metal-rates.store_charges');

    // 2. Touch Categories with Making Charges Manager
    Route::post('/categories/touch-mc', [AdminJewellery\CategoryController::class, 'updateTouchMakingCharges'])->name('categories.touch_mc');
    Route::resource('categories', AdminJewellery\CategoryController::class);

    // 3. Jewellery Products Inventory Manager
    Route::resource('products', AdminJewellery\ProductController::class);

    /*
    |--------------------------------------------------------------------------
    | 4. Investment Scheme Management (Aadhaar, Nominee, Bank, Passbook) [PAUSED FOR FUTURE USE]
    |--------------------------------------------------------------------------
    | Uncomment these routes whenever you wish to re-enable investment schemes.
    Route::get('/investment-schemes', [AdminJewellery\InvestmentSchemeAdminController::class, 'index'])->name('schemes.index');
    Route::get('/investment-schemes/{account}', [AdminJewellery\InvestmentSchemeAdminController::class, 'show'])->name('schemes.show');
    Route::post('/investment-schemes/{account}/verify-enrollment', [AdminJewellery\InvestmentSchemeAdminController::class, 'verifyEnrollment'])->name('schemes.verify_enrollment');
    Route::post('/investment-schemes/{account}/reject-enrollment', [AdminJewellery\InvestmentSchemeAdminController::class, 'rejectEnrollment'])->name('schemes.reject_enrollment');
    Route::post('/investment-schemes/{account}/record-payment', [AdminJewellery\InvestmentSchemeAdminController::class, 'recordPayment'])->name('schemes.record_payment');
    Route::post('/investment-schemes/installments/{installment}/verify', [AdminJewellery\InvestmentSchemeAdminController::class, 'verifyInstallment'])->name('schemes.verify_installment');
    Route::post('/investment-schemes/{account}/status', [AdminJewellery\InvestmentSchemeAdminController::class, 'updateStatus'])->name('schemes.status');
    */

    // 5. 24K Cash Cutting Scheme Manager
    Route::get('/cash-cutting', [AdminJewellery\CashCuttingAdminController::class, 'index'])->name('cash_cutting.index');
    Route::post('/cash-cutting/rate', [AdminJewellery\CashCuttingAdminController::class, 'updateRate'])->name('cash_cutting.rate');
    Route::post('/cash-cutting/bank-settings', [AdminJewellery\CashCuttingAdminController::class, 'updateBankSettings'])->name('cash_cutting.bank_settings');
    Route::post('/cash-cutting/{booking}/verify-upi', [AdminJewellery\CashCuttingAdminController::class, 'verifyUpiPayment'])->name('cash_cutting.verify_upi');
    Route::post('/cash-cutting/{booking}/reject-upi', [AdminJewellery\CashCuttingAdminController::class, 'rejectUpiPayment'])->name('cash_cutting.reject_upi');
    Route::post('/cash-cutting/{booking}/status', [AdminJewellery\CashCuttingAdminController::class, 'updateStatus'])->name('cash_cutting.status');

    // 6. Old Gold Rate & Exchange Requests
    Route::get('/old-gold', [AdminJewellery\OldGoldAdminController::class, 'index'])->name('old_gold.index');
    Route::post('/old-gold/rate', [AdminJewellery\OldGoldAdminController::class, 'updateRate'])->name('old_gold.rate');
    Route::post('/old-gold/{evaluation}/status', [AdminJewellery\OldGoldAdminController::class, 'updateStatus'])->name('old_gold.status');

    // 7. Orders Management & Invoices
    Route::get('/orders', [AdminJewellery\OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/upi-qr', [AdminJewellery\OrderController::class, 'updateUpiQr'])->name('orders.upi_qr');
    Route::get('/orders/{order}', [AdminJewellery\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [AdminJewellery\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/confirm-payment', [AdminJewellery\OrderController::class, 'confirmPayment'])->name('orders.confirm_payment');

    // 8. Customer Inquiries & Quotes
    Route::get('/inquiries', [AdminJewellery\InquiryController::class, 'index'])->name('inquiries.index');
    Route::post('/inquiries/{inquiry}', [AdminJewellery\InquiryController::class, 'update'])->name('inquiries.update');

    // 9. Store Settings
    Route::get('/settings', [Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');

    // 10. Admin Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
