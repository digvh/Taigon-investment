<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryZoneController as AdminDeliveryZoneController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\Admin\QuotationController as AdminQuotationController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\ServiceRequestController as AdminServiceRequestController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\Customer\AddressController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\WishlistController;

// ============================================
// PUBLIC ROUTES
// ============================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home.alt');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/category/{categorySlug}', [ProductController::class, 'category'])->name('products.category');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/about', function () { return view('pages.about'); })->name('about');
Route::get('/terms', function () {
    return view('pages.terms');
})->name('terms');
Route::get('/privacy', function () {
    return view('pages.privacy');
})->name('privacy');

// =========================================================
// ✅ FIXED CONTACT ROUTES
// =========================================================
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1');
// =========================================================
Route::get('/search', [ProductController::class, 'search'])->name('products.search');

// Public Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

// Public Product Comparison (up to 4 products)
Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::post('/compare/add', [CompareController::class, 'add'])->name('compare.add');
Route::delete('/compare/{product}', [CompareController::class, 'remove'])->name('compare.remove');
Route::delete('/compare', [CompareController::class, 'clear'])->name('compare.clear');

// Public Wishlist (guest session + synced on auth)
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
Route::delete('/wishlist/{product}', [WishlistController::class, 'remove'])->name('wishlist.remove');
Route::post('/wishlist/{product}/move-to-cart', [WishlistController::class, 'moveToCart'])->name('wishlist.move-to-cart');

// Public Order Tracking
Route::get('/track', [OrderController::class, 'track'])->name('orders.track');
Route::post('/track', [OrderController::class, 'track'])->middleware('throttle:20,1')->name('orders.track.post');

// Verified Product Reviews & Reports
Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->middleware(['auth', 'throttle:10,1'])->name('reviews.store');
Route::post('/reviews/{review}/report', [ReviewController::class, 'report'])->middleware('throttle:10,1')->name('reviews.report');

// Business Quotations (RFQ) & Bulk Orders
Route::get('/quotations/request', [QuotationController::class, 'create'])->name('quotations.create');
Route::get('/bulk-orders', [QuotationController::class, 'create'])->name('bulk-orders.create');
Route::post('/quotations', [QuotationController::class, 'store'])->middleware('throttle:10,1')->name('quotations.store');
Route::post('/quotations/lookup', [QuotationController::class, 'lookup'])->middleware('throttle:20,1')->name('quotations.lookup');
Route::get('/quotations/{quotation}', [QuotationController::class, 'show'])->name('quotations.show');
Route::get('/quotations/{quotation}/pdf', [QuotationController::class, 'pdf'])->name('quotations.pdf');
Route::post('/quotations/{quotation}/accept', [QuotationController::class, 'accept'])->name('quotations.accept');
Route::post('/quotations/{quotation}/reject', [QuotationController::class, 'reject'])->name('quotations.reject');

// IT Services Booking & Tracking
Route::get('/services', [ServiceRequestController::class, 'create'])->name('services.create');
Route::post('/services', [ServiceRequestController::class, 'store'])->middleware('throttle:10,1')->name('services.store');
Route::post('/services/lookup', [ServiceRequestController::class, 'lookup'])->middleware('throttle:20,1')->name('services.lookup');
Route::get('/services/{serviceRequest}', [ServiceRequestController::class, 'show'])->name('services.show');

// Payment Provider Webhook (CSRF-exempt, HMAC signature verified)
Route::post('/webhooks/payments/{provider}', [PaymentController::class, 'webhook'])
    ->middleware('throttle:60,1')
    ->name('webhooks.payments');

// ============================================
// AUTH ROUTES (guest only)
// ============================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:15,1');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');

    // Google OAuth
    Route::get('/auth/google', [RegisterController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('/auth/google/callback', [RegisterController::class, 'handleGoogleCallback'])->name('google.callback');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ============================================
// CUSTOMER ROUTES (authenticated)
// ============================================
// ============================================
// CUSTOMER ROUTES (authenticated)
// ============================================
Route::middleware(['auth', 'customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'customerDashboard'])->name('dashboard');

    // ✅ Changed: Now includes both 'profile' (GET) and 'profile.update' (PUT)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Saved Delivery Addresses & Quotations (customer)
    Route::get('/quotations', [QuotationController::class, 'customerIndex'])->name('quotations.index');
    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('addresses.default');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');

    // Order routes (customer)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/reorder', [OrderController::class, 'reorder'])->name('orders.reorder');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/confirm-delivery', [OrderController::class, 'confirmDelivery'])->name('orders.confirm-delivery');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success');

    // Returns & Refunds (customer)
    Route::get('/returns', [ReturnController::class, 'customerIndex'])->name('returns.index');
    Route::post('/orders/{order}/returns', [ReturnController::class, 'store'])->name('orders.returns.store');

    // IT Services Bookings (customer)
    Route::get('/services', [ServiceRequestController::class, 'customerIndex'])->name('services.index');

    // Payments & Receipts (customer)
    Route::get('/payments', [PaymentController::class, 'history'])->name('payments.index');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/orders/{order}/pay', [PaymentController::class, 'initiate'])->name('payments.initiate');
    Route::post('/payments/{payment}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
    Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
});

// ============================================
// COURIER ROUTES (authenticated)
// ============================================
Route::middleware(['auth', 'courier'])->prefix('courier')->name('courier.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'courierDashboard'])->name('dashboard');
    Route::get('/orders', [OrderController::class, 'courierOrders'])->name('orders');
    Route::put('/orders/{order}/status', [OrderController::class, 'updateCourierStatus'])->name('orders.update-status');
});

// ============================================
// ADMIN ROUTES (authenticated)
// ============================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Order Management
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/assign-courier', [AdminOrderController::class, 'assignCourier'])->name('orders.assign-courier');
    Route::post('/orders/{order}/delivery-estimate', [AdminOrderController::class, 'updateEstimate'])->name('orders.update-estimate');
    Route::post('/orders/bulk-action', [AdminOrderController::class, 'bulkAction'])->name('orders.bulk-action');

    // Delivery Zones & Location Fees
    Route::get('/delivery-zones', [AdminDeliveryZoneController::class, 'index'])->name('delivery-zones.index');
    Route::post('/delivery-zones', [AdminDeliveryZoneController::class, 'store'])->name('delivery-zones.store');
    Route::put('/delivery-zones/{deliveryZone}', [AdminDeliveryZoneController::class, 'update'])->name('delivery-zones.update');
    Route::put('/delivery-zones/{deliveryZone}/toggle', [AdminDeliveryZoneController::class, 'toggle'])->name('delivery-zones.toggle');
    Route::delete('/delivery-zones/{deliveryZone}', [AdminDeliveryZoneController::class, 'destroy'])->name('delivery-zones.destroy');

    // Order Returns & Refunds Workflow
    Route::get('/returns', [ReturnController::class, 'adminIndex'])->name('returns.index');
    Route::put('/returns/{orderReturn}', [ReturnController::class, 'update'])->name('returns.update');

    // IT Services Management
    Route::get('/services', [AdminServiceRequestController::class, 'index'])->name('services.index');
    Route::get('/services/{serviceRequest}', [AdminServiceRequestController::class, 'show'])->name('services.show');
    Route::put('/services/{serviceRequest}', [AdminServiceRequestController::class, 'update'])->name('services.update');

    // Notifications & Communication Channels
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::put('/notifications', [AdminNotificationController::class, 'update'])->name('notifications.update');

    // Product Management
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/low-stock', [AdminProductController::class, 'lowStock'])->name('products.low-stock');
    Route::get('/products/{product}', [AdminProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/restock', [AdminProductController::class, 'restock'])->name('products.restock');

    // User Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::put('/users/{user}/activate', [AdminUserController::class, 'activate'])->name('users.activate');
    Route::put('/users/{user}/deactivate', [AdminUserController::class, 'deactivate'])->name('users.deactivate');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Quotations & Bulk RFQ Management
    Route::get('/quotations', [AdminQuotationController::class, 'index'])->name('quotations.index');
    Route::get('/quotations/{quotation}', [AdminQuotationController::class, 'show'])->name('quotations.show');
    Route::put('/quotations/{quotation}', [AdminQuotationController::class, 'update'])->name('quotations.update');
    Route::post('/quotations/{quotation}/convert', [AdminQuotationController::class, 'convertToOrder'])->name('quotations.convert');

    // Promotions & Coupons
    Route::get('/promotions', [AdminPromotionController::class, 'index'])->name('promotions.index');
    Route::get('/promotions/create', [AdminPromotionController::class, 'create'])->name('promotions.create');
    Route::post('/promotions', [AdminPromotionController::class, 'store'])->name('promotions.store');
    Route::get('/promotions/{promotion}/edit', [AdminPromotionController::class, 'edit'])->name('promotions.edit');
    Route::put('/promotions/{promotion}', [AdminPromotionController::class, 'update'])->name('promotions.update');
    Route::put('/promotions/{promotion}/toggle', [AdminPromotionController::class, 'toggle'])->name('promotions.toggle');
    Route::delete('/promotions/{promotion}', [AdminPromotionController::class, 'destroy'])->name('promotions.destroy');

    // Review Moderation
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::put('/reviews/{review}/moderate', [AdminReviewController::class, 'moderate'])->name('reviews.moderate');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    // Payments & Refunds
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{payment}/confirm', [AdminPaymentController::class, 'confirm'])->name('payments.confirm');
    Route::post('/payments/{payment}/fail', [AdminPaymentController::class, 'fail'])->name('payments.fail');
    Route::post('/payments/{payment}/refund', [AdminPaymentController::class, 'refund'])->name('payments.refund');

    // Reports
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/stock', [AdminReportController::class, 'stock'])->name('reports.stock');
    Route::post('/reports/export', [AdminReportController::class, 'export'])->name('reports.export');
});
