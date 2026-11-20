<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\BranchAdminController;
use App\Http\Controllers\Admin\BranchSwitchController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\CrmController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\QuoteController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RequestController as AdminRequestController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ServiceDeskController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SupplierController as AdminSupplierController;
use App\Http\Controllers\Admin\TravelDeskController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\CancellationPolicyAdminController;
use App\Http\Controllers\Admin\CouponAdminController;
use App\Http\Controllers\Admin\CurrencyAdminController;
use App\Http\Controllers\Admin\DestinationAdminController;
use App\Http\Controllers\Admin\DepartureAdminController;
use App\Http\Controllers\Admin\BlogPostAdminController;
use App\Http\Controllers\Admin\FaqAdminController;
use App\Http\Controllers\Admin\PageAdminController;
use App\Http\Controllers\Admin\PaymentMethodAdminController;
use App\Http\Controllers\Admin\ServiceProductAdminController;
use App\Http\Controllers\Admin\SupplierAdminController;
use App\Http\Controllers\Admin\TravelPackageAdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\NotificationController as CustomerNotificationController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Public\BookingController;
use App\Http\Controllers\Public\ContentController;
use App\Http\Controllers\Public\CurrencyController;
use App\Http\Controllers\Public\DestinationController;
use App\Http\Controllers\Public\FlightController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\HotelController;
use App\Http\Controllers\Public\LanguageController;
use App\Http\Controllers\Public\LegalController;
use App\Http\Controllers\Public\PackageController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\TrackController;
use Illuminate\Support\Facades\Route;

Route::post('/language/{locale}', [LanguageController::class, 'switch'])
    ->name('language.switch')
    ->where(['locale' => 'ar|en']);

Route::post('/currency/{currency}', [CurrencyController::class, 'switch'])
    ->name('currency.switch')
    ->where(['currency' => '[A-Za-z]{3}']);

Route::prefix('{locale?}')->where(['locale' => 'ar|en'])->group(function () {
    // -------------------- Public site --------------------
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
    Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::get('/packages/{slug}', [PackageController::class, 'show'])->name('packages.show');

    Route::get('/flights', [FlightController::class, 'search'])->name('flights.search');
    Route::post('/flights', [FlightController::class, 'results'])->name('flights.results')->middleware('throttle:requests');
    Route::get('/flights/offers/{offer}', [FlightController::class, 'offer'])->name('flight-offers.show');

    Route::get('/hotels', [HotelController::class, 'search'])->name('hotels.search');
    Route::post('/hotels', [HotelController::class, 'results'])->name('hotels.results')->middleware('throttle:requests');
    Route::get('/hotels/offers/{offer}', [HotelController::class, 'show'])->name('hotels.show');

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
    Route::get('/offers', [ContentController::class, 'offers'])->name('offers.index');
    Route::get('/blog', [ContentController::class, 'blog'])->name('blog.index');
    Route::get('/blog/category/{slug}', [ContentController::class, 'blogCategory'])->name('blog.category');
    Route::get('/blog/{slug}', [ContentController::class, 'blogPost'])->name('blog.show');
    Route::get('/faq', [ContentController::class, 'faq'])->name('faq.index');
    Route::get('/contact', [ContentController::class, 'contact'])->name('contact.create');
    Route::post('/contact', [ContentController::class, 'contactStore'])->name('contact.store')->middleware('throttle:requests');
    Route::get('/pages/{slug}', [ContentController::class, 'page'])->name('pages.show');
    Route::get('/legal/{key}', [LegalController::class, 'show'])->name('legal.show')
        ->whereIn('key', ['terms', 'privacy', 'cancellation-refund']);
    Route::get('/legal/{key}/download', [LegalController::class, 'download'])->name('legal.download')
        ->whereIn('key', ['terms', 'privacy', 'cancellation-refund']);

    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store')->middleware('throttle:requests');
    Route::get('/booking/confirmation/{reference}', [BookingController::class, 'confirmation'])->name('booking.confirmation');

    Route::get('/track', [TrackController::class, 'create'])->name('track.create');
    Route::post('/track/send', [TrackController::class, 'send'])->name('track.send')->middleware('throttle:otp');
    Route::post('/track/verify', [TrackController::class, 'verify'])->name('track.verify')->middleware('throttle:otp');
    Route::get('/track/{reference}', [TrackController::class, 'show'])->name('track.show');

    // -------------------- Authentication --------------------
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.store');
        Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
        Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.store');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

    Route::middleware('auth')->group(function () {
        Route::get('/2fa/setup', [TwoFactorController::class, 'showSetup'])->name('2fa.setup');
        Route::post('/2fa/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
        Route::get('/2fa/verify', [TwoFactorController::class, 'showVerify'])->name('2fa.verify');
        Route::post('/2fa/verify', [TwoFactorController::class, 'verify'])->name('2fa.verify.post');
        Route::post('/2fa/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');
    });

    // -------------------- Customer area --------------------
    Route::middleware(['auth', 'verified:customer.dashboard'])->prefix('customer')->name('customer.')->group(function () {
        Route::get('/', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [CustomerBookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/cancel', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');
        Route::post('/quotes/{quote}/accept', [CustomerBookingController::class, 'acceptQuote'])->name('quotes.accept');
        Route::get('/bookings/{booking}/payment', [CustomerPaymentController::class, 'create'])->name('payments.create');
        Route::post('/bookings/{booking}/payment', [CustomerPaymentController::class, 'store'])->name('payments.store');
        Route::get('/notifications', [CustomerNotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notifications/{notification}', [CustomerNotificationController::class, 'read'])->name('notifications.read');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });

    // -------------------- Admin area --------------------
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/branch/switch', [BranchSwitchController::class, 'store'])->name('branch.switch');

        Route::get('/requests', [AdminRequestController::class, 'index'])->name('requests.index');
        Route::get('/requests/{request}', [AdminRequestController::class, 'show'])->name('requests.show');
        Route::post('/requests/{request}/convert', [AdminRequestController::class, 'convert'])->name('requests.convert');
        Route::post('/requests/{request}/reject', [AdminRequestController::class, 'reject'])->name('requests.reject');

        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
        Route::post('/bookings/{booking}/assign', [AdminBookingController::class, 'assign'])->name('bookings.assign');
        Route::post('/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');

        Route::get('/bookings/{booking}/quotes/create', [QuoteController::class, 'create'])->name('quotes.create');
        Route::post('/bookings/{booking}/quotes', [QuoteController::class, 'store'])->name('quotes.store');
        Route::get('/quotes', [QuoteController::class, 'index'])->name('quotes.index');
        Route::get('/quotes/{quote}', [QuoteController::class, 'show'])->name('quotes.show');
        Route::post('/quotes/{quote}/send', [QuoteController::class, 'send'])->name('quotes.send');

        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
        Route::post('/payments/{payment}/review', [AdminPaymentController::class, 'review'])->name('payments.review');

        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::post('/bookings/{booking}/invoice', [InvoiceController::class, 'store'])->name('invoices.store');

        Route::get('/refunds', [RefundController::class, 'index'])->name('refunds.index');
        Route::get('/bookings/{booking}/refund/create', [RefundController::class, 'create'])->name('refunds.create');
        Route::post('/bookings/{booking}/refund', [RefundController::class, 'store'])->name('refunds.store');

        Route::get('/customers', [CrmController::class, 'customers'])->name('customers.index');
        Route::get('/customers/{customer}', [CrmController::class, 'customer'])->name('customers.show');
        Route::get('/travelers', [CrmController::class, 'travelers'])->name('travelers.index');

        Route::get('/flight-desk', [TravelDeskController::class, 'flights'])->name('flight-desk.index');
        Route::get('/flight-desk/{search}', [TravelDeskController::class, 'flight'])->name('flight-desk.show');
        Route::get('/hotel-desk', [TravelDeskController::class, 'hotels'])->name('hotel-desk.index');
        Route::get('/hotel-desk/{search}', [TravelDeskController::class, 'hotel'])->name('hotel-desk.show');
        Route::get('/service-orders', [ServiceDeskController::class, 'index'])->name('services.index');
        Route::get('/service-orders/{order}', [ServiceDeskController::class, 'show'])->name('services.show');
        Route::post('/service-orders/{order}', [ServiceDeskController::class, 'update'])->name('services.update');

        Route::post('/supplier-requests/{supplierRequest}', [AdminSupplierController::class, 'updateRequest'])->name('supplier-requests.update');

        Route::get('/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
        Route::get('/media/{medium}/download', [MediaController::class, 'download'])->name('media.download');
        Route::delete('/media/{medium}', [MediaController::class, 'destroy'])->name('media.destroy');

        Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/create', [AdminNotificationController::class, 'create'])->name('notifications.create');
        Route::post('/notifications', [AdminNotificationController::class, 'store'])->name('notifications.store');
        Route::patch('/notifications/{notification}', [AdminNotificationController::class, 'read'])->name('notifications.read');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::patch('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::resource('users', UserAdminController::class)->except(['show']);
        Route::resource('branches', BranchAdminController::class)->except(['show']);
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::patch('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

        Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{message}', [AdminContactController::class, 'show'])->name('contacts.show');
        Route::post('/contacts/{message}', [AdminContactController::class, 'update'])->name('contacts.update');
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');

        Route::resource('destinations', DestinationAdminController::class)->except(['show']);
        Route::resource('packages', TravelPackageAdminController::class)->except(['show']);
        Route::resource('departures', DepartureAdminController::class)->except(['show']);
        Route::resource('currencies', CurrencyAdminController::class)->except(['show']);
        Route::resource('suppliers', SupplierAdminController::class)->except(['show']);
        Route::get('/suppliers/{supplier}', [AdminSupplierController::class, 'show'])->name('suppliers.show');
        Route::resource('service-products', ServiceProductAdminController::class)->except(['show']);
        Route::resource('payment-methods', PaymentMethodAdminController::class)->except(['show']);
        Route::resource('pages', PageAdminController::class)->except(['show']);
        Route::resource('blog', BlogPostAdminController::class)->except(['show']);
        Route::resource('faqs', FaqAdminController::class)->except(['show']);
        Route::resource('promotions', CouponAdminController::class)->except(['show']);
        Route::resource('policies', CancellationPolicyAdminController::class)->except(['show']);
    });
});
