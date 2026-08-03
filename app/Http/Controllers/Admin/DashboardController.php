<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Controller;
use App\Models\BusinessOnboardingSubmission;
use App\Models\Lead;
use App\Models\OnboardingSubmission;
use App\Models\Payment;
use App\Models\ReportReview;
use App\Models\Subscription;
use App\Models\WebhookEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    private const PER_PAGE = 25;

    /**
     * Overview — the "everything in one place" screen.
     */
    /** The business runs on Eastern time, so "today" must mean today in NY. */
    private const TZ = 'America/New_York';

    public function index()
    {
        // Timestamps are stored in UTC. Work out the Eastern day and month
        // boundaries, then convert them back to UTC for the queries — using
        // UTC midnight would roll "today" over five hours early in New York.
        $nowEst      = now()->setTimezone(self::TZ);
        $dayStart    = $nowEst->copy()->startOfDay()->utc();
        $dayEnd      = $nowEst->copy()->endOfDay()->utc();
        $monthStart  = $nowEst->copy()->startOfMonth()->startOfDay()->utc();
        $monthEnd    = $nowEst->copy()->endOfMonth()->endOfDay()->utc();

        $today = fn ($query) => $query->whereBetween('created_at', [$dayStart, $dayEnd]);

        $leadCounts = fn (string $source) => [
            'total' => Lead::source($source)->count(),
            'new'   => Lead::source($source)->where('status', 'new')->count(),
            'today' => $today(Lead::source($source))->count(),
        ];

        $submissionsTotal = Lead::count()
            + OnboardingSubmission::count()
            + BusinessOnboardingSubmission::count()
            + ReportReview::count();

        $submissionsToday = $today(Lead::query())->count()
            + $today(OnboardingSubmission::query())->count()
            + $today(BusinessOnboardingSubmission::query())->count()
            + $today(ReportReview::query())->count();

        return view('admin.dashboard', [
            'nowEst'           => $nowEst,
            'submissionsTotal' => $submissionsTotal,
            'submissionsToday' => $submissionsToday,

            'money' => [
                'gross'      => Payment::approved()->sum('amount'),
                'refunded'   => Payment::whereIn('status', ['refunded', 'voided'])->sum('amount'),
                'today'      => $today(Payment::approved())->sum('amount'),
                'month'      => Payment::approved()->whereBetween('created_at', [$monthStart, $monthEnd])->sum('amount'),
                'mrr'        => Subscription::where('status', 'active')->sum('recurring_amount'),
                'subs_active'=> Subscription::where('status', 'active')->count(),
                'subs_stuck' => Subscription::where('status', 'pending')->whereNotNull('last_error')->count(),
                'payments'   => Payment::approved()->count(),
                'declined'   => Payment::where('status', 'declined')->count(),
                'webhooks'   => \App\Models\WebhookEvent::count(),
                'webhooks_today' => $today(\App\Models\WebhookEvent::query())->count(),
            ],

            'forms' => [
                'credit_clients' => [
                    'total' => Payment::approved()->whereIn('plan_key', CheckoutController::CREDIT_REPAIR_PLANS)
                        ->distinct('email')->count('email'),
                    'today' => $today(Payment::approved()->whereIn('plan_key', CheckoutController::CREDIT_REPAIR_PLANS))
                        ->distinct('email')->count('email'),
                    'new'   => null,
                ],
                'client_files' => [
                    'total' => OnboardingSubmission::count(),
                    'new'   => OnboardingSubmission::where('status', 'new')->count(),
                    'today' => $today(OnboardingSubmission::query())->count(),
                ],
                'business_files' => [
                    'total' => BusinessOnboardingSubmission::count(),
                    'new'   => BusinessOnboardingSubmission::where('status', 'new')->count(),
                    'today' => $today(BusinessOnboardingSubmission::query())->count(),
                ],
                'report_reviews' => [
                    'total' => ReportReview::count(),
                    'new'   => ReportReview::where('status', 'new')->count(),
                    'today' => $today(ReportReview::query())->count(),
                ],
                'contact_leads'  => $leadCounts(Lead::SOURCE_CONTACT),
                'popup_leads'    => $leadCounts(Lead::SOURCE_POPUP),
                'download_leads' => $leadCounts(Lead::SOURCE_DOWNLOAD),
            ],

            'recentLeads'      => Lead::latest()->limit(6)->get(),
            'recentOnboarding' => OnboardingSubmission::latest()->limit(6)->get(),
            'recentPayments'   => Payment::latest()->limit(6)->get(),
        ]);
    }

    // ─────────────────── Credit repair clients ───────────────────

    /**
     * Everyone who has actually paid for a credit repair program, one row per
     * person rather than one per transaction. Answers "who are my clients"
     * instead of "what payments came in", and shows at a glance whether each
     * one has completed onboarding and whether they are on a monthly plan.
     */
    public function creditClients(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $rows = Payment::approved()
            ->whereIn('plan_key', CheckoutController::CREDIT_REPAIR_PLANS)
            ->when($q, fn ($query) => $query->search($q))
            ->selectRaw('
                email,
                MAX(first_name) as first_name,
                MAX(last_name)  as last_name,
                MAX(phone)      as phone,
                SUM(amount)     as total_paid,
                COUNT(*)        as payment_count,
                MIN(created_at) as first_paid_at,
                MAX(created_at) as last_paid_at
            ')
            ->groupBy('email')
            ->orderByRaw('MAX(created_at) DESC')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        // One extra query each rather than N per row.
        $emails = $rows->pluck('email')->all();

        $onboarded = OnboardingSubmission::whereIn('email', $emails)
            ->get(['email', 'id', 'status'])->keyBy('email');

        $subscribed = Subscription::whereIn('email', $emails)
            ->whereIn('status', ['active', 'pending'])
            ->get(['email', 'id', 'status', 'recurring_amount', 'next_billing_date'])
            ->keyBy('email');

        $plansByEmail = Payment::approved()
            ->whereIn('email', $emails)
            ->whereIn('plan_key', CheckoutController::CREDIT_REPAIR_PLANS)
            ->get(['email', 'plan_label'])
            ->groupBy('email')
            ->map(fn ($g) => $g->pluck('plan_label')->unique()->values()->all());

        return view('admin.credit-clients', [
            'rows'         => $rows,
            'onboarded'    => $onboarded,
            'subscribed'   => $subscribed,
            'plansByEmail' => $plansByEmail,
            'q'            => $q,
        ]);
    }

    // ───────────────────────── Leads ─────────────────────────

    public function contactLeads(Request $request)
    {
        return $this->leadIndex($request, Lead::SOURCE_CONTACT, 'Contact Page Leads');
    }

    public function popupLeads(Request $request)
    {
        return $this->leadIndex($request, Lead::SOURCE_POPUP, 'Popup Leads');
    }

    public function downloadLeads(Request $request)
    {
        return $this->leadIndex($request, Lead::SOURCE_DOWNLOAD, 'Free Download Leads');
    }

    private function leadIndex(Request $request, string $source, string $heading)
    {
        return view('admin.leads', [
            'rows' => Lead::source($source)
                ->search($request->query('q'))
                ->status($request->query('status'))
                ->latest()
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'statuses' => Lead::STATUSES,
            'heading'  => $heading,
            'source'   => $source,
        ]);
    }

    public function leadShow(Request $request, Lead $lead)
    {
        return view('admin.lead-show', [
            'row'      => $lead,
            'statuses' => Lead::STATUSES,
            'reveal'   => $request->boolean('reveal'),
        ]);
    }

    public function leadUpdate(Request $request, Lead $lead)
    {
        $lead->update($this->statusPayload($request, Lead::STATUSES));

        return back()->with('success', 'Lead updated.');
    }

    public function leadDestroy(Lead $lead)
    {
        $name   = $lead->full_name ?: $lead->email;
        $source = $lead->source;

        $lead->delete();

        return redirect()
            ->route($source === Lead::SOURCE_CONTACT ? 'admin.contact-leads'
                : ($source === Lead::SOURCE_POPUP ? 'admin.popup-leads' : 'admin.download-leads'))
            ->with('success', 'Deleted ' . $name . '.');
    }

    /**
     * Bulk delete, so a run of spam can be cleared in one go rather than one
     * row at a time.
     */
    public function leadBulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $deleted = Lead::whereIn('id', $validated['ids'])->delete();

        return back()->with('success', $deleted . ' lead' . ($deleted === 1 ? '' : 's') . ' deleted.');
    }

    // ─────────────────────── Onboarding ───────────────────────

    public function onboarding(Request $request)
    {
        return view('admin.onboarding', [
            'rows'     => OnboardingSubmission::search($request->query('q'))
                ->status($request->query('status'))
                ->latest()
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'statuses' => OnboardingSubmission::STATUSES,
        ]);
    }

    public function onboardingShow(Request $request, OnboardingSubmission $onboarding)
    {
        // Sensitive values stay masked unless explicitly asked for, so a
        // shoulder-surfer or a screenshare doesn't expose an SSN by default.
        return view('admin.onboarding-show', [
            'row'      => $onboarding,
            'statuses' => OnboardingSubmission::STATUSES,
            'reveal'   => $request->boolean('reveal'),
        ]);
    }

    public function onboardingUpdate(Request $request, OnboardingSubmission $onboarding)
    {
        $onboarding->update($this->statusPayload($request, OnboardingSubmission::STATUSES));

        return back()->with('success', 'Client file updated.');
    }

    /**
     * Stream an uploaded document. This is the only way those files are ever
     * readable — they sit on a disk the web server denies directly.
     */
    public function onboardingDocument(OnboardingSubmission $onboarding, string $field)
    {
        abort_unless(
            array_key_exists($field, OnboardingSubmission::DOCUMENT_FIELDS),
            404
        );

        $path = $onboarding->{$field . '_path'};

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path));
    }

    // ─────────────────── Report reviews ───────────────────

    public function reportReviews(Request $request)
    {
        return view('admin.report-reviews', [
            'rows' => ReportReview::search($request->query('q'))
                ->status($request->query('status'))
                ->latest()
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'statuses' => ReportReview::STATUSES,
        ]);
    }

    public function reportReviewShow(ReportReview $review)
    {
        return view('admin.report-review-show', [
            'row'      => $review,
            'statuses' => ReportReview::STATUSES,
        ]);
    }

    public function reportReviewUpdate(Request $request, ReportReview $review)
    {
        $review->update($this->statusPayload($request, ReportReview::STATUSES));

        return back()->with('success', 'Review request updated.');
    }

    public function reportReviewDownload(ReportReview $review)
    {
        abort_unless($review->report_path && Storage::disk('local')->exists($review->report_path), 404);

        return response()->file(Storage::disk('local')->path($review->report_path));
    }

    // ─────────────────── Business onboarding ───────────────────

    public function businessFiles(Request $request)
    {
        return view('admin.business-files', [
            'rows' => BusinessOnboardingSubmission::search($request->query('q'))
                ->status($request->query('status'))
                ->latest()
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'statuses' => BusinessOnboardingSubmission::STATUSES,
        ]);
    }

    public function businessShow(Request $request, BusinessOnboardingSubmission $business)
    {
        return view('admin.business-file-show', [
            'row'      => $business,
            'statuses' => BusinessOnboardingSubmission::STATUSES,
            'reveal'   => $request->boolean('reveal'),
        ]);
    }

    public function businessUpdate(Request $request, BusinessOnboardingSubmission $business)
    {
        $business->update($this->statusPayload($request, BusinessOnboardingSubmission::STATUSES));

        return back()->with('success', 'Business file updated.');
    }

    public function businessDocument(BusinessOnboardingSubmission $business, string $field)
    {
        abort_unless(
            array_key_exists($field, BusinessOnboardingSubmission::DOCUMENT_FIELDS),
            404
        );

        $path = $business->{$field . '_path'};

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path));
    }

    // ──────────────────── Payments / billing ────────────────────

    public function payments(Request $request)
    {
        return view('admin.payments', [
            'rows'     => Payment::search($request->query('q'))
                ->status($request->query('status'))
                ->latest()
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'statuses' => Payment::STATUSES,
            'total'    => Payment::approved()->sum('amount'),
        ]);
    }

    public function paymentShow(Payment $payment)
    {
        return view('admin.payment-show', ['row' => $payment]);
    }

    public function subscriptions(Request $request)
    {
        return view('admin.subscriptions', [
            'rows'     => Subscription::search($request->query('q'))
                ->status($request->query('status'))
                ->latest()
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'statuses' => Subscription::STATUSES,
            'mrr'      => Subscription::where('status', 'active')->sum('recurring_amount'),
        ]);
    }

    public function subscriptionShow(Subscription $subscription)
    {
        return view('admin.subscription-show', [
            'row'      => $subscription->load('payments'),
            'statuses' => Subscription::STATUSES,
        ]);
    }

    public function subscriptionUpdate(Request $request, Subscription $subscription)
    {
        $subscription->update($this->statusPayload($request, Subscription::STATUSES));

        return back()->with('success', 'Subscription updated.');
    }

    public function webhooks(Request $request)
    {
        return view('admin.webhooks', [
            'rows' => WebhookEvent::search($request->query('q'))
                ->latest()
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
        ]);
    }

    public function webhookShow(WebhookEvent $webhook)
    {
        return view('admin.webhook-show', ['row' => $webhook]);
    }

    // ───────────────────────── Search ─────────────────────────

    /**
     * Cross-table search — one box that finds a client whether they came in
     * through onboarding or through a payment.
     */
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q'));

        return view('admin.search', [
            'q'          => $q,
            'leads'      => $q ? Lead::search($q)->latest()->limit(25)->get() : collect(),
            'onboarding' => $q ? OnboardingSubmission::search($q)->latest()->limit(25)->get() : collect(),
            'payments'   => $q ? Payment::search($q)->latest()->limit(25)->get() : collect(),
        ]);
    }

    // ─────────────────────────────────────────────────────────

    private function statusPayload(Request $request, array $statuses): array
    {
        return $request->validate([
            'status'      => ['required', 'string', 'in:' . implode(',', $statuses)],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
