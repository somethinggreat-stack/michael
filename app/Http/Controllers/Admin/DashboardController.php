<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\OnboardingSubmission;
use App\Models\Payment;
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
    public function index()
    {
        $revenueThisMonth = Payment::approved()
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');

        return view('admin.dashboard', [
            'stats' => [
                'leads_new'        => Lead::where('status', 'new')->count(),
                'leads_total'      => Lead::count(),
                'contacts_new'     => Contact::where('status', 'new')->count(),
                'contacts_total'   => Contact::count(),
                'onboarding_new'   => OnboardingSubmission::where('status', 'new')->count(),
                'onboarding_total' => OnboardingSubmission::count(),
                'clients_active'   => OnboardingSubmission::where('status', 'active')->count(),
                'subs_active'      => Subscription::where('status', 'active')->count(),
                'revenue_month'    => $revenueThisMonth,
                'revenue_total'    => Payment::approved()->sum('amount'),
                'payments_total'   => Payment::approved()->count(),
                'mrr'              => Subscription::where('status', 'active')->sum('recurring_amount'),
            ],

            // One combined, chronological feed of everything that came in.
            'recentLeads'      => Lead::latest()->limit(8)->get(),
            'recentContacts'   => Contact::latest()->limit(8)->get(),
            'recentOnboarding' => OnboardingSubmission::latest()->limit(8)->get(),
            'recentPayments'   => Payment::latest()->limit(8)->get(),
        ]);
    }

    // ───────────────────────── Leads ─────────────────────────

    public function leads(Request $request)
    {
        return view('admin.leads', [
            'rows'     => Lead::search($request->query('q'))
                ->status($request->query('status'))
                ->latest()
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'statuses' => Lead::STATUSES,
        ]);
    }

    public function leadShow(Lead $lead)
    {
        return view('admin.lead-show', ['row' => $lead, 'statuses' => Lead::STATUSES]);
    }

    public function leadUpdate(Request $request, Lead $lead)
    {
        $lead->update($this->statusPayload($request, Lead::STATUSES));

        return back()->with('success', 'Lead updated.');
    }

    // ──────────────────────── Contacts ────────────────────────

    public function contacts(Request $request)
    {
        return view('admin.contacts', [
            'rows'     => Contact::search($request->query('q'))
                ->status($request->query('status'))
                ->latest()
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'statuses' => Contact::STATUSES,
        ]);
    }

    public function contactShow(Contact $contact)
    {
        // Opening an unread message marks it read.
        if ($contact->status === 'new') {
            $contact->update(['status' => 'read']);
        }

        return view('admin.contact-show', ['row' => $contact, 'statuses' => Contact::STATUSES]);
    }

    public function contactUpdate(Request $request, Contact $contact)
    {
        $contact->update($this->statusPayload($request, Contact::STATUSES));

        return back()->with('success', 'Message updated.');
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
     * Cross-table search — one box that finds a person wherever they landed.
     */
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q'));

        return view('admin.search', [
            'q'          => $q,
            'leads'      => $q ? Lead::search($q)->latest()->limit(25)->get() : collect(),
            'contacts'   => $q ? Contact::search($q)->latest()->limit(25)->get() : collect(),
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
