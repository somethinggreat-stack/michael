<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Authorize.Net production endpoint. There is no sandbox path in this
     * build — every transaction is live.
     */
    private const ENDPOINT = 'https://api.authorize.net/xml/v1/request.api';

    /**
     * Plan catalogue, priced from the public services page.
     *
     * `recurring` is null for one-time plans. When set, the `amount` is charged
     * today as a setup fee and `recurring` is billed monthly via Authorize.Net
     * ARB. `recurring_occurrences` of null means open-ended monthly billing.
     */
    public const PLANS = [
        'tester' => [
            'amount'    => '229.00',
            'recurring' => null,
            'label'     => 'The Tester',
            'tagline'   => 'Proof-of-process — one round, one bureau set.',
            'features'  => [
                'Single dispute round',
                'Proof of process before you commit further',
                'Full round documentation',
            ],
        ],
        'chopper' => [
            'amount'    => '375.00',
            'recurring' => '115.00',
            'recurring_occurrences' => null,
            'label'     => 'The Chopper',
            'tagline'   => 'Steady rebuild plan — $375 setup, then $115/month.',
            'features'  => [
                'Ongoing monthly dispute rounds',
                'All three bureaus worked each cycle',
                'Monthly progress reporting',
                'Cancel anytime',
            ],
        ],
        'blitz' => [
            'amount'    => '895.00',
            'recurring' => null,
            'label'     => 'All-Out Blitz',
            'tagline'   => '90-day accelerated program, flat rate.',
            'features'  => [
                '90-day accelerated dispute schedule',
                'Maximum-pressure 3-bureau campaign',
                'Priority processing',
                'Single flat payment — no recurring',
            ],
        ],
        'bankruptcy-rebuilder' => [
            'amount'    => '475.00',
            'recurring' => '135.00',
            'recurring_occurrences' => null,
            'label'     => 'Bankruptcy Rebuilder',
            'tagline'   => 'Post-bankruptcy rebuild — $475 setup, then $135/month.',
            'features'  => [
                'Post-discharge profile rebuild',
                'Bankruptcy-specific dispute strategy',
                'Monthly progress reporting',
            ],
        ],
        'business-credit' => [
            'amount'    => '249.00',
            'recurring' => null,
            'label'     => 'Business Credit Compliance Setup',
            'tagline'   => 'One-time business credit foundation build.',
            'features'  => [
                'Entity compliance review',
                'Business credit file setup',
                'Vendor tier guidance',
            ],
        ],
        'file-setup' => [
            'amount'    => '375.00',
            'recurring' => null,
            'label'     => 'GCB File Setup & Onboarding',
            'tagline'   => 'Required one-time onboarding and foundation phase.',
            'features'  => [
                'Full file setup',
                'Expedited mailing campaign included',
                'Foundation phase completed before disputes begin',
            ],
        ],

        // ── Add-ons ──
        'addon-bankruptcy' => [
            'amount'    => '115.00',
            'recurring' => null,
            'label'     => 'Bankruptcy Add-On Dispute',
            'tagline'   => 'Per round.',
            'features'  => ['One additional bankruptcy dispute round'],
        ],
        'addon-repossession' => [
            'amount'    => '85.00',
            'recurring' => null,
            'label'     => 'Repossession Add-On Dispute',
            'tagline'   => 'Per round.',
            'features'  => ['One additional repossession dispute round'],
        ],
        'addon-rush' => [
            'amount'    => '79.00',
            'recurring' => null,
            'label'     => '1-Day RUSH Processing',
            'tagline'   => 'One-time expedite.',
            'features'  => ['Your file is processed within one business day'],
        ],
    ];

    /**
     * Everything except the business service. Drives the Credit Repair Clients
     * screen and the post-payment redirect, so the two can never disagree.
     */
    public const BUSINESS_PLANS = ['business-credit'];

    public const CREDIT_REPAIR_PLANS = [
        'tester', 'chopper', 'blitz', 'bankruptcy-rebuilder', 'file-setup',
        'addon-bankruptcy', 'addon-repossession', 'addon-rush',
    ];

    public function show(string $plan = 'tester')
    {
        abort_unless(isset(self::PLANS[$plan]), 404);

        return view('checkout', [
            'planKey'   => $plan,
            'plan'      => self::PLANS[$plan],
            'plans'     => self::PLANS,
            'clientKey' => config('services.authorize_net.client_key'),
            'apiLoginId' => config('services.authorize_net.api_login_id'),
        ]);
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            // Accept.js opaque token. The raw card number never reaches this
            // server — Authorize.Net's script exchanges it in the browser for
            // this single-use nonce.
            'opaque_data_descriptor' => ['required', 'string', 'max:100'],
            'opaque_data_value'      => ['required', 'string', 'max:2000'],

            'first_name'    => ['required', 'string', 'max:100'],
            'last_name'     => ['required', 'string', 'max:100'],
            'email'         => ['required', 'email', 'max:150'],
            'phone'         => ['required', 'string', 'max:30'],
            'address'       => ['required', 'string', 'max:255'],
            'city'          => ['required', 'string', 'max:100'],
            'state'         => ['required', 'string', 'max:10'],
            'zip'           => ['required', 'string', 'max:20'],
            'selected_plan' => ['required', 'string', 'in:' . implode(',', array_keys(self::PLANS))],
            'agree_terms'   => ['required', 'accepted'],
        ]);

        $planKey  = $validated['selected_plan'];
        $planMeta = self::PLANS[$planKey];

        $apiLoginId = config('services.authorize_net.api_login_id');
        $txKey      = config('services.authorize_net.transaction_key');

        if (empty($apiLoginId) || empty($txKey)) {
            Log::error('[checkout] Authorize.Net credentials are not configured');

            return response()->json([
                'success' => false,
                'message' => 'Payments are not configured yet. Please call us to complete your order.',
            ], 503);
        }

        $invoiceNumber = 'GCB-' . time() . '-' . strtoupper(Str::random(4));

        $payload = [
            'createTransactionRequest' => [
                'merchantAuthentication' => [
                    'name'           => $apiLoginId,
                    'transactionKey' => $txKey,
                ],
                'refId' => substr((string) Str::uuid(), 0, 20),
                'transactionRequest' => [
                    'transactionType' => 'authCaptureTransaction',
                    'amount'          => $planMeta['amount'],
                    'payment' => [
                        'opaqueData' => [
                            'dataDescriptor' => $validated['opaque_data_descriptor'],
                            'dataValue'      => $validated['opaque_data_value'],
                        ],
                    ],
                    'order' => [
                        'invoiceNumber' => $invoiceNumber,
                        'description'   => Str::limit($planMeta['label'], 250, ''),
                    ],
                    'customer' => ['email' => $validated['email']],
                    'billTo' => [
                        'firstName' => $validated['first_name'],
                        'lastName'  => $validated['last_name'],
                        'address'   => $validated['address'],
                        'city'      => $validated['city'],
                        'state'     => $validated['state'],
                        'zip'       => $validated['zip'],
                        'country'   => 'USA',
                    ],
                    'customerIP' => $request->ip(),
                ],
            ],
        ];

        try {
            $response = Http::timeout(45)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post(self::ENDPOINT, $payload);
        } catch (\Throwable $e) {
            Log::error('[checkout] could not reach Authorize.Net', [
                'invoice' => $invoiceNumber,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'We could not reach the payment processor. Please try again.',
            ], 502);
        }

        $data = $this->decode($response->body());

        $resultCode   = data_get($data, 'messages.resultCode');
        $responseCode = data_get($data, 'transactionResponse.responseCode');
        $transId      = data_get($data, 'transactionResponse.transId');
        $authCode     = data_get($data, 'transactionResponse.authCode');

        $message = data_get($data, 'transactionResponse.messages.0.description')
            ?? data_get($data, 'transactionResponse.errors.0.errorText')
            ?? data_get($data, 'messages.message.0.text')
            ?? 'Payment could not be completed.';

        // responseCode 1 = approved. Anything else is a decline or an error.
        if ($resultCode !== 'Ok' || $responseCode !== '1') {
            Log::warning('[checkout] payment declined', [
                'invoice'      => $invoiceNumber,
                'resultCode'   => $resultCode,
                'responseCode' => $responseCode,
                'message'      => $message,
            ]);

            Payment::create([
                'invoice_number'   => $invoiceNumber,
                'transaction_id'   => $transId,
                'plan_key'         => $planKey,
                'plan_label'       => $planMeta['label'],
                'amount'           => $planMeta['amount'],
                'first_name'       => $validated['first_name'],
                'last_name'        => $validated['last_name'],
                'email'            => $validated['email'],
                'phone'            => $validated['phone'],
                'address'          => $validated['address'],
                'city'             => $validated['city'],
                'state'            => $validated['state'],
                'zip'              => $validated['zip'],
                'card_last_four'   => $this->lastFour($data),
                'card_type'        => data_get($data, 'transactionResponse.accountType'),
                'status'           => 'declined',
                'response_code'    => $responseCode,
                'response_message' => $message,
                'ip_address'       => $request->ip(),
            ]);

            return response()->json(['success' => false, 'message' => $message], 422);
        }

        $payment = Payment::create([
            'invoice_number'   => $invoiceNumber,
            'transaction_id'   => $transId,
            'auth_code'        => $authCode,
            'plan_key'         => $planKey,
            'plan_label'       => $planMeta['label'],
            'amount'           => $planMeta['amount'],
            'first_name'       => $validated['first_name'],
            'last_name'        => $validated['last_name'],
            'email'            => $validated['email'],
            'phone'            => $validated['phone'],
            'address'          => $validated['address'],
            'city'             => $validated['city'],
            'state'            => $validated['state'],
            'zip'              => $validated['zip'],
            'card_last_four'   => $this->lastFour($data),
            'card_type'        => data_get($data, 'transactionResponse.accountType'),
            'status'           => 'approved',
            'response_code'    => $responseCode,
            'response_message' => $message,
            'ip_address'       => $request->ip(),
        ]);

        // Recurring plans: turn the approved transaction into a stored customer
        // profile, then start the monthly ARB subscription from it.
        if (! empty($planMeta['recurring'])) {
            $subscription = $this->startRecurring($planKey, $planMeta, $validated, $transId, $invoiceNumber);

            if ($subscription) {
                $payment->update(['subscription_id' => $subscription->id]);
            }
        }

        session()->put('gcb_last_invoice', $invoiceNumber);

        // Straight to onboarding — the client is warm right now, and the file
        // cannot be worked until they complete it. Both onboarding pages show a
        // payment receipt banner off the session so nothing is lost.
        return response()->json([
            'success'  => true,
            'message'  => 'Payment approved.',
            'invoice'  => $invoiceNumber,
            'redirect' => $this->onboardingRouteFor($planKey),
        ]);
    }

    /**
     * Business services collect an EIN and formation documents; credit repair
     * collects an SSN, a photo ID and a monitoring login. Sending a business
     * client to the personal form would ask for all the wrong things, so the
     * plan decides which intake they land on.
     */
    private function onboardingRouteFor(string $planKey): string
    {
        return in_array($planKey, self::BUSINESS_PLANS, true)
            ? route('business-onboarding.show')
            : route('onboarding.show');
    }

    // ─────────────────────────────────────────────────────────────

    /**
     * Create a CIM profile from the approved transaction, then open the ARB
     * subscription. Failure here must never fail the checkout — the client has
     * already been charged the setup fee successfully, so we record the error
     * for the dashboard and return.
     */
    private function startRecurring(
        string $planKey,
        array $planMeta,
        array $validated,
        ?string $transId,
        string $invoiceNumber
    ): ?Subscription {
        $apiLoginId = config('services.authorize_net.api_login_id');
        $txKey      = config('services.authorize_net.transaction_key');

        $subscription = Subscription::create([
            'plan_key'              => $planKey,
            'plan_label'            => $planMeta['label'],
            'initial_amount'        => $planMeta['amount'],
            'recurring_amount'      => $planMeta['recurring'],
            'recurring_occurrences' => $planMeta['recurring_occurrences'] ?? null,
            'first_name'            => $validated['first_name'],
            'last_name'             => $validated['last_name'],
            'email'                 => $validated['email'],
            'phone'                 => $validated['phone'],
            'status'                => 'pending',
        ]);

        try {
            $profileResponse = Http::timeout(45)->post(self::ENDPOINT, [
                'createCustomerProfileFromTransactionRequest' => [
                    'merchantAuthentication' => [
                        'name'           => $apiLoginId,
                        'transactionKey' => $txKey,
                    ],
                    'transId' => $transId,
                ],
            ]);

            $profileData = $this->decode($profileResponse->body());

            $customerProfileId = data_get($profileData, 'customerProfileId');
            $paymentProfileId  = data_get($profileData, 'customerPaymentProfileIdList.0');

            if (! $customerProfileId || ! $paymentProfileId) {
                throw new \RuntimeException(
                    data_get($profileData, 'messages.message.0.text', 'Customer profile was not created.')
                );
            }

            // First recurring charge lands one month after the setup fee.
            $startDate = now()->addMonth()->format('Y-m-d');
            $occurrences = $planMeta['recurring_occurrences'] ?? 9999;

            $arbResponse = Http::timeout(45)->post(self::ENDPOINT, [
                'ARBCreateSubscriptionRequest' => [
                    'merchantAuthentication' => [
                        'name'           => $apiLoginId,
                        'transactionKey' => $txKey,
                    ],
                    'subscription' => [
                        'name' => Str::limit($planMeta['label'], 50, ''),
                        'paymentSchedule' => [
                            'interval' => [
                                'length' => '1',
                                'unit'   => 'months',
                            ],
                            'startDate'        => $startDate,
                            'totalOccurrences' => (string) $occurrences,
                        ],
                        'amount'  => $planMeta['recurring'],
                        'profile' => [
                            'customerProfileId'        => $customerProfileId,
                            'customerPaymentProfileId' => $paymentProfileId,
                        ],
                    ],
                ],
            ]);

            $arbData = $this->decode($arbResponse->body());

            if (data_get($arbData, 'messages.resultCode') !== 'Ok') {
                throw new \RuntimeException(
                    data_get($arbData, 'messages.message.0.text', 'ARB subscription was rejected.')
                );
            }

            $subscription->update([
                'authorize_net_subscription_id' => data_get($arbData, 'subscriptionId'),
                'customer_profile_id'           => $customerProfileId,
                'customer_payment_profile_id'   => $paymentProfileId,
                'status'                        => 'active',
                'start_date'                    => $startDate,
                'next_billing_date'             => $startDate,
            ]);

            return $subscription;
        } catch (\Throwable $e) {
            // The setup fee succeeded but recurring billing did not start.
            // Surface it loudly — this needs a human to finish by hand.
            Log::error('[checkout] recurring setup failed after a successful charge', [
                'invoice'      => $invoiceNumber,
                'plan'         => $planKey,
                'subscription' => $subscription->id,
                'message'      => $e->getMessage(),
            ]);

            $subscription->update([
                'status'     => 'pending',
                'last_error' => $e->getMessage(),
            ]);

            return $subscription;
        }
    }

    /** Authorize.Net prefixes its JSON with a UTF-8 BOM. */
    private function decode(string $body): array
    {
        $clean = preg_replace('/^\xEF\xBB\xBF/', '', $body);

        return json_decode(trim($clean), true) ?: [];
    }

    private function lastFour(array $data): ?string
    {
        $account = (string) data_get($data, 'transactionResponse.accountNumber', '');

        return $account !== '' ? substr($account, -4) : null;
    }
}
