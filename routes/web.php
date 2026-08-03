<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthorizeNetWebhookController;
use App\Http\Controllers\BusinessOnboardingController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ReportReviewController;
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
| Lead capture
|--------------------------------------------------------------------------
| The consultation form saves here first, then the server forwards it on to
| DisputeFox. The popup is ours alone and does not touch the CRM.
*/

Route::post('/free-consultation', [LeadController::class, 'consultation'])->middleware('spam')->name('lead.consultation');
Route::post('/popup-lead',        [LeadController::class, 'popup'])->middleware('spam')->name('lead.popup');
Route::post('/free-download',     [LeadController::class, 'freeDownload'])->middleware('spam')->name('lead.free-download');

/*
|--------------------------------------------------------------------------
| Client onboarding — the single link sent to a new client
|--------------------------------------------------------------------------
*/

// Credit repair intake — SSN, photo ID, credit monitoring login.
Route::get('/onboarding',           [OnboardingController::class, 'show'])->name('onboarding.show');
Route::post('/onboarding',          [OnboardingController::class, 'submit'])->middleware('spam')->name('onboarding.submit');
Route::get('/onboarding/thank-you', [OnboardingController::class, 'thanks'])->name('onboarding.thanks');

// Business intake — EIN, entity details, formation documents. Different
// service, different questions, so it is a separate form and table.
Route::get('/business-onboarding',           [BusinessOnboardingController::class, 'show'])->name('business-onboarding.show');
Route::post('/business-onboarding',          [BusinessOnboardingController::class, 'submit'])->middleware('spam')->name('business-onboarding.submit');
Route::get('/business-onboarding/thank-you', [BusinessOnboardingController::class, 'thanks'])->name('business-onboarding.thanks');

/*
|--------------------------------------------------------------------------
| Credit report review — the quote-after-review programs
|--------------------------------------------------------------------------
| All-Out Blitz, The Tsunami and Debt Negotiation are quoted after a human
| reads the client's report, so those CTAs collect the report instead of
| taking a payment.
*/

Route::get('/credit-report-review/thank-you', [ReportReviewController::class, 'thanks'])->name('report-review.thanks');
Route::post('/credit-report-review',          [ReportReviewController::class, 'submit'])->middleware('spam')->name('report-review.submit');
Route::get('/credit-report-review/{plan?}',   [ReportReviewController::class, 'show'])->name('report-review.show');

/*
|--------------------------------------------------------------------------
| Checkout — Authorize.Net Accept.js (production)
|--------------------------------------------------------------------------
| The literal /checkout/... routes are declared before the {plan?} wildcard
| so "thank-you" and "process" are never swallowed as a plan slug.
*/

// A paid client is sent straight to /onboarding, so there is no separate
// checkout thank-you page — the onboarding form confirms the payment itself.
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/{plan?}',  [CheckoutController::class, 'show'])->name('checkout.show');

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
        Route::get('/system-check', [\App\Http\Controllers\Admin\DiagnosticsController::class, 'index'])->name('diagnostics');

        // ── Leads: three capture points, one table ──
        Route::get('/contact-leads',  [DashboardController::class, 'contactLeads'])->name('contact-leads');
        Route::get('/popup-leads',    [DashboardController::class, 'popupLeads'])->name('popup-leads');
        Route::get('/download-leads', [DashboardController::class, 'downloadLeads'])->name('download-leads');
        Route::post('/leads/bulk-delete', [DashboardController::class, 'leadBulkDestroy'])->name('leads.bulk-delete');
        Route::get('/leads/{lead}',    [DashboardController::class, 'leadShow'])->name('leads.show');
        Route::patch('/leads/{lead}',  [DashboardController::class, 'leadUpdate'])->name('leads.update');
        Route::delete('/leads/{lead}', [DashboardController::class, 'leadDestroy'])->name('leads.destroy');

        // ── Paying credit repair clients, one row per person ──
        Route::get('/credit-clients', [DashboardController::class, 'creditClients'])->name('credit-clients');

        // ── Client files ──
        Route::get('/client-files',                [DashboardController::class, 'onboarding'])->name('onboarding');
        Route::get('/client-files/{onboarding}',   [DashboardController::class, 'onboardingShow'])->name('onboarding.show');
        Route::patch('/client-files/{onboarding}', [DashboardController::class, 'onboardingUpdate'])->name('onboarding.update');
        Route::get('/client-files/{onboarding}/document/{field}', [DashboardController::class, 'onboardingDocument'])
            ->name('onboarding.document');

        // ── Report reviews ──
        Route::get('/report-reviews',            [DashboardController::class, 'reportReviews'])->name('report-reviews');
        Route::get('/report-reviews/{review}',   [DashboardController::class, 'reportReviewShow'])->name('report-reviews.show');
        Route::patch('/report-reviews/{review}', [DashboardController::class, 'reportReviewUpdate'])->name('report-reviews.update');
        Route::get('/report-reviews/{review}/download', [DashboardController::class, 'reportReviewDownload'])
            ->name('report-reviews.download');

        // ── Business files ──
        Route::get('/business-files',              [DashboardController::class, 'businessFiles'])->name('business-files');
        Route::get('/business-files/{business}',   [DashboardController::class, 'businessShow'])->name('business-files.show');
        Route::patch('/business-files/{business}', [DashboardController::class, 'businessUpdate'])->name('business-files.update');
        Route::get('/business-files/{business}/document/{field}', [DashboardController::class, 'businessDocument'])
            ->name('business-files.document');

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
