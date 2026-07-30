<?php

namespace App\Http\Controllers;

use App\Models\BusinessOnboardingSubmission;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BusinessOnboardingController extends Controller
{
    private const FILE_RULES = ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'];

    private const DOC_FIELDS = ['ein_letter', 'formation_docs', 'owner_id'];

    private const DISK = 'local';

    private const DOC_DIR = 'business-onboarding-documents';

    public function show()
    {
        $invoice = session('gcb_last_invoice');

        return view('business-onboarding', [
            'entityTypes'  => BusinessOnboardingSubmission::ENTITY_TYPES,
            'fundingGoals' => BusinessOnboardingSubmission::FUNDING_GOALS,
            'payment'      => $invoice ? Payment::where('invoice_number', $invoice)->first() : null,
        ]);
    }

    public function submit(Request $request)
    {
        $reference = 'GCB-B-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));

        Log::info('[business-onboarding] submission received', [
            'reference' => $reference,
            'ip'        => $request->ip(),
        ]);

        $validated = $request->validate([
            'business_name'    => ['required', 'string', 'max:200'],
            'dba_name'         => ['nullable', 'string', 'max:200'],
            'entity_type'      => ['required', Rule::in(BusinessOnboardingSubmission::ENTITY_TYPES)],
            'formation_state'  => ['required', 'string', 'max:60'],
            'year_formed'      => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'industry'         => ['nullable', 'string', 'max:150'],
            'website'          => ['nullable', 'string', 'max:200'],
            'ein'              => ['nullable', 'string', 'max:20'],
            'duns_number'      => ['nullable', 'string', 'max:30'],

            'business_address' => ['required', 'string', 'max:200'],
            'address_line2'    => ['nullable', 'string', 'max:200'],
            'city'             => ['required', 'string', 'max:100'],
            'state'            => ['required', 'string', 'max:60'],
            'zipcode'          => ['required', 'string', 'max:20'],
            'business_phone'   => ['nullable', 'string', 'max:40'],

            'owner_first_name' => ['required', 'string', 'max:100'],
            'owner_last_name'  => ['required', 'string', 'max:100'],
            'owner_title'      => ['nullable', 'string', 'max:100'],
            'email'            => ['required', 'email', 'max:150'],
            'phone'            => ['required', 'string', 'max:40'],
            'ownership_percentage' => ['nullable', 'integer', 'min:1', 'max:100'],

            'funding_goal'     => ['nullable', Rule::in(BusinessOnboardingSubmission::FUNDING_GOALS)],
            'notes'            => ['nullable', 'string', 'max:5000'],

            'ein_letter'       => array_merge(['nullable'], self::FILE_RULES),
            'formation_docs'   => array_merge(['nullable'], self::FILE_RULES),
            'owner_id'         => array_merge(['required'], self::FILE_RULES),
        ], [
            'owner_id.required' => 'A photo ID for the owner is required.',
        ]);

        $documents = [];

        foreach (self::DOC_FIELDS as $field) {
            if (! $request->hasFile($field)) {
                continue;
            }

            $file = $request->file($field);

            $path = $file->storeAs(
                self::DOC_DIR . '/' . $reference,
                $field . '.' . strtolower($file->getClientOriginalExtension()),
                self::DISK
            );

            $documents[$field . '_path'] = $path;
            $documents[$field . '_name'] = $file->getClientOriginalName();
        }

        BusinessOnboardingSubmission::create(array_merge($validated, $documents, [
            'reference'  => $reference,
            'status'     => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
        ]));

        return redirect()
            ->route('business-onboarding.thanks')
            ->with('onboarding_reference', $reference);
    }

    public function thanks()
    {
        return view('onboarding-thanks', [
            'reference' => session('onboarding_reference'),
        ]);
    }
}
