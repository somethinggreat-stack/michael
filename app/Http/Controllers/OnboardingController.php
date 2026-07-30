<?php

namespace App\Http\Controllers;

use App\Models\OnboardingSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OnboardingController extends Controller
{
    /** Allowed upload types / max size in KB. Mirrors the Chantal funnel. */
    private const FILE_RULES = ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'];

    private const DOC_FIELDS = ['drivers_license', 'ssn_card', 'proof_of_address'];

    /**
     * Documents are written to the local disk, which resolves to
     * storage/app/onboarding-documents. That directory is denied by both the
     * root .htaccess and storage/.htaccess, and is only ever read back through
     * an authenticated admin route.
     */
    private const DISK = 'local';

    private const DOC_DIR = 'onboarding-documents';

    public function show()
    {
        return view('onboarding', [
            'suffixes'   => OnboardingSubmission::SUFFIXES,
            'monitoring' => OnboardingSubmission::MONITORING_SERVICES,
        ]);
    }

    public function submit(Request $request)
    {
        $reference = 'GCB-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));

        // Deliberately logs no field values — this payload contains an SSN and
        // a live credit-monitoring password.
        Log::info('[onboarding] submission received', [
            'reference' => $reference,
            'ip'        => $request->ip(),
        ]);

        $validated = $request->validate([
            'first_name'      => ['required', 'string', 'max:100'],
            'middle_name'     => ['nullable', 'string', 'max:100'],
            'last_name'       => ['required', 'string', 'max:100'],
            'suffix'          => ['nullable', Rule::in(OnboardingSubmission::SUFFIXES)],
            'email'           => ['required', 'email', 'max:150'],
            'phone'           => ['required', 'string', 'max:40'],
            'date_of_birth'   => ['required', 'date_format:Y-m-d', 'before:today'],
            'ssn'             => ['required', 'string', 'max:20'],
            'current_address' => ['required', 'string', 'max:200'],
            'address_line2'   => ['nullable', 'string', 'max:200'],
            'city'            => ['required', 'string', 'max:100'],
            'state'           => ['required', 'string', 'max:60'],
            'zipcode'         => ['required', 'string', 'max:20'],

            'credit_monitoring_name'            => ['required', Rule::in(OnboardingSubmission::MONITORING_SERVICES)],
            'credit_monitoring_username'        => ['required', 'string', 'max:150'],
            'credit_monitoring_password'        => ['required', 'string', 'max:200'],
            'credit_monitoring_security_answer' => ['nullable', 'string', 'max:200'],

            'drivers_license'  => array_merge(['required'], self::FILE_RULES),
            'ssn_card'         => array_merge(['nullable'], self::FILE_RULES),
            'proof_of_address' => array_merge(['required'], self::FILE_RULES),

            'agreement_signature' => ['required', 'string', 'max:150'],
            'agree_terms'         => ['required', 'accepted'],
        ], [
            'agree_terms.accepted'       => 'You must accept the service agreement to continue.',
            'agreement_signature.required' => 'Please type your full legal name to sign.',
            'drivers_license.required'   => 'A photo of your driver\'s license or state ID is required.',
            'proof_of_address.required'  => 'A proof of address document is required.',
        ]);

        $documents = [];

        foreach (self::DOC_FIELDS as $field) {
            if (! $request->hasFile($field)) {
                continue;
            }

            $file = $request->file($field);

            // Store under a generated name — never trust the client filename on
            // disk. The original is kept in a column for display only.
            $path = $file->storeAs(
                self::DOC_DIR . '/' . $reference,
                $field . '.' . strtolower($file->getClientOriginalExtension()),
                self::DISK
            );

            $documents[$field . '_path'] = $path;
            $documents[$field . '_name'] = $file->getClientOriginalName();
        }

        $submission = OnboardingSubmission::create(array_merge([
            'reference'           => $reference,
            'first_name'          => $validated['first_name'],
            'middle_name'         => $validated['middle_name'] ?? null,
            'last_name'           => $validated['last_name'],
            'suffix'              => $validated['suffix'] ?? null,
            'email'               => $validated['email'],
            'phone'               => $validated['phone'],
            'date_of_birth'       => $validated['date_of_birth'],
            'ssn'                 => $validated['ssn'],
            'current_address'     => $validated['current_address'],
            'address_line2'       => $validated['address_line2'] ?? null,
            'city'                => $validated['city'],
            'state'               => $validated['state'],
            'zipcode'             => $validated['zipcode'],

            'credit_monitoring_name'            => $validated['credit_monitoring_name'],
            'credit_monitoring_username'        => $validated['credit_monitoring_username'],
            'credit_monitoring_password'        => $validated['credit_monitoring_password'],
            'credit_monitoring_security_answer' => $validated['credit_monitoring_security_answer'] ?? null,

            'agreement_signature' => $validated['agreement_signature'],
            'agreement_signed_at' => now(),
            'agreement_ip'        => $request->ip(),

            'status'     => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
        ], $documents));

        Log::info('[onboarding] stored', [
            'reference' => $reference,
            'id'        => $submission->id,
        ]);

        return redirect()
            ->route('onboarding.thanks')
            ->with('onboarding_reference', $reference);
    }

    public function thanks()
    {
        return view('onboarding-thanks', [
            'reference' => session('onboarding_reference'),
        ]);
    }
}
