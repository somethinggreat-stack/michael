<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\DisputeFox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    /**
     * Free consultation form on /contact.
     *
     * Saves to our own dashboard first, then hands the lead to DisputeFox. The
     * order matters: if the CRM is down we still keep the lead.
     */
    public function consultation(Request $request, DisputeFox $crm)
    {
        $validated = $request->validate([
            'first_name'          => ['required', 'string', 'max:100'],
            'last_name'           => ['required', 'string', 'max:100'],
            'email'               => ['required', 'email', 'max:150'],
            'phone'               => ['nullable', 'string', 'max:40'],
            'monitoring_agency'   => ['required', Rule::in(array_keys(Lead::MONITORING_AGENCIES))],
            'monitoring_password' => ['required', 'string', 'max:200'],
            'ssn_last4'           => ['required', 'digits:4'],
            'message'             => ['nullable', 'string', 'max:5000'],
            'sms_consent'         => ['required', 'accepted'],
        ], [
            'ssn_last4.digits'     => 'Please enter exactly the last 4 digits of your Social Security number.',
            'sms_consent.accepted' => 'Please agree to be contacted so we can reach you.',
        ]);

        // Deliberately logs no field values.
        Log::info('[lead] consultation submitted', ['ip' => $request->ip()]);

        $lead = Lead::create([
            'source'              => Lead::SOURCE_CONTACT,
            'first_name'          => $validated['first_name'],
            'last_name'           => $validated['last_name'],
            'email'               => $validated['email'],
            'phone'               => $validated['phone'] ?? null,
            'monitoring_agency'   => $validated['monitoring_agency'],
            'monitoring_password' => $validated['monitoring_password'],
            'ssn_last4'           => $validated['ssn_last4'],
            'sms_consent'         => true,
            'message'             => $validated['message'] ?? null,
            'service_interest'    => 'Free Credit Consultation',
            'source_page'         => '/contact',
            'status'              => 'new',
            'ip_address'          => $request->ip(),
            'user_agent'          => Str::limit((string) $request->userAgent(), 500, ''),
        ]);

        $crm->send($lead);

        return redirect()
            ->route('contact')
            ->with('lead_success', true)
            ->withFragment('consultation');
    }

    /**
     * Sitewide popup. Deliberately asks for far less than the consultation
     * form — no password, no SSN — because it interrupts the visitor.
     */
    public function popup(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:150'],
            'phone'      => ['nullable', 'string', 'max:40'],
            'message'    => ['nullable', 'string', 'max:2000'],
        ]);

        $lead = Lead::create([
            'source'           => Lead::SOURCE_POPUP,
            'first_name'       => $validated['first_name'],
            'email'            => $validated['email'],
            'phone'            => $validated['phone'] ?? null,
            'message'          => $validated['message'] ?? null,
            'service_interest' => 'Popup — free consultation offer',
            'source_page'      => Str::limit((string) $request->input('source_page', '/'), 140, ''),
            'referrer'         => Str::limit((string) $request->headers->get('referer'), 250, ''),
            'utm_source'       => $request->input('utm_source'),
            'utm_medium'       => $request->input('utm_medium'),
            'utm_campaign'     => $request->input('utm_campaign'),
            'status'           => 'new',
            'ip_address'       => $request->ip(),
            'user_agent'       => Str::limit((string) $request->userAgent(), 500, ''),
        ]);

        return response()->json([
            'ok'      => true,
            'id'      => $lead->id,
            'message' => 'Thanks! We\'ll reach out shortly.',
        ]);
    }

    /**
     * Free Downloads opt-in. The page still opens WhatsApp with the request
     * prefilled — that is the existing behaviour and clients expect it — but
     * the lead is captured here first so it also reaches the dashboard.
     */
    public function freeDownload(Request $request)
    {
        $validated = $request->validate([
            'first_name'  => ['required', 'string', 'max:100'],
            'last_name'   => ['nullable', 'string', 'max:100'],
            'email'       => ['required', 'email', 'max:150'],
            'phone'       => ['nullable', 'string', 'max:40'],
            'credit_goal' => ['nullable', 'string', 'max:100'],
        ]);

        $lead = Lead::create([
            'source'           => Lead::SOURCE_DOWNLOAD,
            'first_name'       => $validated['first_name'],
            'last_name'        => $validated['last_name'] ?? null,
            'email'            => $validated['email'],
            'phone'            => $validated['phone'] ?? null,
            'service_interest' => $validated['credit_goal'] ?? null,
            'source_page'      => '/FreeDownloads',
            'status'           => 'new',
            'ip_address'       => $request->ip(),
            'user_agent'       => Str::limit((string) $request->userAgent(), 500, ''),
        ]);

        return response()->json(['ok' => true, 'id' => $lead->id]);
    }
}
