<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LeadController extends Controller
{
    /**
     * Lightweight lead capture used by the popups and inline CTA forms.
     * Answers JSON so the page can show its own confirmation without a reload.
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'first_name'       => ['required', 'string', 'max:100'],
            'last_name'        => ['nullable', 'string', 'max:100'],
            'email'            => ['nullable', 'email', 'max:150'],
            'phone'            => ['nullable', 'string', 'max:40'],
            'service_interest' => ['nullable', 'string', 'max:150'],
            'message'          => ['nullable', 'string', 'max:5000'],
            'source_page'      => ['nullable', 'string', 'max:150'],
        ]);

        // Require at least one way to reach them back.
        if (empty($validated['email']) && empty($validated['phone'])) {
            return response()->json([
                'ok'      => false,
                'message' => 'Please give us either an email address or a phone number.',
            ], 422);
        }

        $lead = Lead::create(array_merge($validated, [
            'source_page'  => $validated['source_page'] ?? $this->pageFromReferer($request),
            'referrer'     => Str::limit((string) $request->headers->get('referer'), 250, ''),
            'utm_source'   => $request->input('utm_source'),
            'utm_medium'   => $request->input('utm_medium'),
            'utm_campaign' => $request->input('utm_campaign'),
            'status'       => 'new',
            'ip_address'   => $request->ip(),
            'user_agent'   => Str::limit((string) $request->userAgent(), 500, ''),
        ]));

        return response()->json([
            'ok'      => true,
            'id'      => $lead->id,
            'message' => 'Thanks — we\'ll be in touch shortly.',
        ]);
    }

    private function pageFromReferer(Request $request): ?string
    {
        $referer = $request->headers->get('referer');

        if (! $referer) {
            return null;
        }

        return Str::limit(parse_url($referer, PHP_URL_PATH) ?: '/', 140, '');
    }
}
