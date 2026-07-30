<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\WebhookEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthorizeNetWebhookController extends Controller
{
    /**
     * Receive an Authorize.Net webhook.
     *
     * This endpoint is CSRF-exempt (see VerifyCsrfToken::$except) because
     * Authorize.Net posts server-to-server with no session. Authenticity is
     * proven by the X-ANET-Signature header instead: an HMAC-SHA512 of the
     * exact raw request body, keyed with the Signature Key from the merchant
     * portal.
     *
     * Always answer 200 once the event is stored. A non-2xx makes
     * Authorize.Net retry, and retrying will not fix a payload we could not
     * understand — the row in webhook_events is the durable record.
     */
    public function handle(Request $request)
    {
        $rawBody   = $request->getContent();
        $signature = $request->header('X-ANET-Signature', '');

        $isValid = $this->verifySignature($rawBody, $signature);
        $enforce = (bool) config('services.authorize_net.webhook_enforce_signature', true);

        if (! $isValid && $enforce) {
            Log::warning('[authnet-webhook] rejected: bad or missing signature', [
                'ip'             => $request->ip(),
                'has_signature'  => $signature !== '',
            ]);

            WebhookEvent::create([
                'event_type'      => 'rejected.invalid_signature',
                'payload'         => ['raw' => mb_substr($rawBody, 0, 2000)],
                'signature_valid' => false,
                'notes'           => 'Rejected: signature did not verify.',
            ]);

            return response()->json(['status' => 'invalid signature'], 401);
        }

        $payload   = json_decode($rawBody, true) ?: [];
        $eventId   = data_get($payload, 'notificationId');
        $eventType = data_get($payload, 'eventType');

        // Authorize.Net re-delivers on any non-2xx, so the same notificationId
        // can legitimately arrive more than once. Record it once only.
        if ($eventId && WebhookEvent::where('event_id', $eventId)->exists()) {
            return response()->json(['status' => 'duplicate ignored']);
        }

        $event = WebhookEvent::create([
            'event_id'        => $eventId,
            'event_type'      => $eventType,
            'payload'         => $payload,
            'signature_valid' => $isValid,
        ]);

        try {
            $this->apply($eventType, $payload);
            $event->update(['processed_at' => now()]);
        } catch (\Throwable $e) {
            Log::error('[authnet-webhook] handler failed', [
                'event_id'   => $eventId,
                'event_type' => $eventType,
                'message'    => $e->getMessage(),
            ]);

            $event->update(['notes' => 'Handler error: ' . $e->getMessage()]);
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Constant-time comparison of the HMAC-SHA512 of the raw body.
     */
    private function verifySignature(string $rawBody, string $header): bool
    {
        $key = (string) config('services.authorize_net.signature_key');

        if ($key === '' || $header === '') {
            return false;
        }

        // Header format: "sha512=ABCDEF0123..."
        $provided = str_contains($header, '=')
            ? substr($header, strpos($header, '=') + 1)
            : $header;

        $expected = hash_hmac('sha512', $rawBody, $key);

        return hash_equals(strtolower($expected), strtolower(trim($provided)));
    }

    /**
     * Reflect the event into our own tables.
     */
    private function apply(?string $eventType, array $payload): void
    {
        $subscriptionId = data_get($payload, 'payload.id');

        switch ($eventType) {
            // ── Recurring billing lifecycle ──
            case 'net.authorize.customer.subscription.cancelled':
                $this->setSubscriptionStatus($subscriptionId, 'cancelled', ['cancelled_at' => now()]);
                break;

            case 'net.authorize.customer.subscription.suspended':
                $this->setSubscriptionStatus($subscriptionId, 'suspended');
                break;

            case 'net.authorize.customer.subscription.terminated':
                $this->setSubscriptionStatus($subscriptionId, 'terminated');
                break;

            case 'net.authorize.customer.subscription.expiring':
                // Informational only — the plan is nearing its final occurrence.
                break;

            // ── Individual transactions ──
            case 'net.authorize.payment.authcapture.created':
            case 'net.authorize.payment.capture.created':
                $this->recordRecurringCharge($payload);
                break;

            case 'net.authorize.payment.refund.created':
                $this->markPayment($payload, 'refunded');
                break;

            case 'net.authorize.payment.void.created':
                $this->markPayment($payload, 'voided');
                break;
        }
    }

    private function setSubscriptionStatus(?string $anetId, string $status, array $extra = []): void
    {
        if (! $anetId) {
            return;
        }

        Subscription::where('authorize_net_subscription_id', $anetId)
            ->update(array_merge(['status' => $status], $extra));
    }

    /**
     * A recurring ARB charge arrives as its own transaction. If we already
     * stored it at checkout, leave it alone; otherwise record it against the
     * subscription so the dashboard shows the full payment history.
     */
    private function recordRecurringCharge(array $payload): void
    {
        $transId = (string) data_get($payload, 'payload.id');

        if ($transId === '' || Payment::where('transaction_id', $transId)->exists()) {
            return;
        }

        $anetSubId = data_get($payload, 'payload.subscription.id');

        if (! $anetSubId) {
            return; // a one-off charge we already have, or not ours
        }

        $subscription = Subscription::where('authorize_net_subscription_id', $anetSubId)->first();

        if (! $subscription) {
            return;
        }

        Payment::create([
            'invoice_number'   => 'ARB-' . $transId,
            'transaction_id'   => $transId,
            'subscription_id'  => $subscription->id,
            'plan_key'         => $subscription->plan_key,
            'plan_label'       => $subscription->plan_label,
            'amount'           => data_get($payload, 'payload.authAmount', $subscription->recurring_amount),
            'first_name'       => $subscription->first_name,
            'last_name'        => $subscription->last_name,
            'email'            => $subscription->email,
            'phone'            => $subscription->phone,
            'status'           => 'approved',
            'response_message' => 'Recurring billing charge',
            'is_recurring'     => true,
        ]);

        $subscription->update(['next_billing_date' => now()->addMonth()->toDateString()]);
    }

    private function markPayment(array $payload, string $status): void
    {
        $transId = (string) data_get($payload, 'payload.id');

        if ($transId === '') {
            return;
        }

        Payment::where('transaction_id', $transId)->update(['status' => $status]);
    }
}
