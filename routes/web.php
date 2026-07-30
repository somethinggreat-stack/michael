<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthorizeNetWebhookController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\OnboardingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public marketing pages
|--------------------------------------------------------------------------
*/

Route::get('/BusinessLoans', function () {
    return view('Business');
})->name('Business');

Route::get('/FreeDownloads', function () {
    return view('FreeD');
})->name('FreeD');

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/faq', function () {
    return view('faq-new');
})->name('faq');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/team', function () {
    return view('team');
})->name('team');

Route::get('/vlog', function () {
    return view('vlog');
})->name('vlog');

/*
|--------------------------------------------------------------------------
| Form capture
|--------------------------------------------------------------------------
*/

Route::post('/lead',    [LeadController::class, 'submit'])->name('lead.submit');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

/*
|--------------------------------------------------------------------------
| Client onboarding — the single link sent to a new client
|--------------------------------------------------------------------------
*/

Route::get('/onboarding',           [OnboardingController::class, 'show'])->name('onboarding.show');
Route::post('/onboarding',          [OnboardingController::class, 'submit'])->name('onboarding.submit');
Route::get('/onboarding/thank-you', [OnboardingController::class, 'thanks'])->name('onboarding.thanks');

/*
|--------------------------------------------------------------------------
| Checkout — Authorize.Net Accept.js (production)
|--------------------------------------------------------------------------
| The literal /checkout/... routes are declared before the {plan?} wildcard
| so "thank-you" and "process" are never swallowed as a plan slug.
*/

Route::get('/checkout/thank-you', [CheckoutController::class, 'thanks'])->name('checkout.thanks');
Route::post('/checkout/process',  [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/{plan?}',   [CheckoutController::class, 'show'])->name('checkout.show');

// Authorize.Net posts here server-to-server. CSRF-exempt in VerifyCsrfToken;
// authenticity is proven by the X-ANET-Signature HMAC instead.
Route::post('/authorize-net/webhook', [AuthorizeNetWebhookController::class, 'handle'])
    ->name('authorize-net.webhook');

/*
|--------------------------------------------------------------------------
| Admin dashboard
|--------------------------------------------------------------------------
| URL prefix comes from config/admin.php (ADMIN_PREFIX in .env).
*/

Route::prefix(config('admin.prefix', 'gcb-admin'))->name('admin.')->group(function () {

    Route::get('/login',   [AuthController::class, 'show'])->name('login.show');
    Route::post('/login',  [AuthController::class, 'login'])->name('login');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('admin')->name('logout');

    Route::middleware('admin')->group(function () {

        Route::get('/',       [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/search', [DashboardController::class, 'search'])->name('search');

        // ── Leads ──
        Route::get('/leads',          [DashboardController::class, 'leads'])->name('leads');
        Route::get('/leads/{lead}',   [DashboardController::class, 'leadShow'])->name('leads.show');
        Route::patch('/leads/{lead}', [DashboardController::class, 'leadUpdate'])->name('leads.update');

        // ── Messages ──
        Route::get('/contacts',             [DashboardController::class, 'contacts'])->name('contacts');
        Route::get('/contacts/{contact}',   [DashboardController::class, 'contactShow'])->name('contacts.show');
        Route::patch('/contacts/{contact}', [DashboardController::class, 'contactUpdate'])->name('contacts.update');

        // ── Client files ──
        Route::get('/client-files',                [DashboardController::class, 'onboarding'])->name('onboarding');
        Route::get('/client-files/{onboarding}',   [DashboardController::class, 'onboardingShow'])->name('onboarding.show');
        Route::patch('/client-files/{onboarding}', [DashboardController::class, 'onboardingUpdate'])->name('onboarding.update');
        Route::get('/client-files/{onboarding}/document/{field}', [DashboardController::class, 'onboardingDocument'])
            ->name('onboarding.document');

        // ── Billing ──
        Route::get('/payments',           [DashboardController::class, 'payments'])->name('payments');
        Route::get('/payments/{payment}', [DashboardController::class, 'paymentShow'])->name('payments.show');

        Route::get('/subscriptions',                  [DashboardController::class, 'subscriptions'])->name('subscriptions');
        Route::get('/subscriptions/{subscription}',   [DashboardController::class, 'subscriptionShow'])->name('subscriptions.show');
        Route::patch('/subscriptions/{subscription}', [DashboardController::class, 'subscriptionUpdate'])->name('subscriptions.update');

        Route::get('/webhooks',           [DashboardController::class, 'webhooks'])->name('webhooks');
        Route::get('/webhooks/{webhook}', [DashboardController::class, 'webhookShow'])->name('webhooks.show');
    });
});
