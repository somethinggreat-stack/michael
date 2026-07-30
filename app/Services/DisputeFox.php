<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DisputeFox
{
    /**
     * Forward a consultation lead to DisputeFox.
     *
     * The generated "Custom Install" snippet posts this from the browser. We
     * post it from the server instead, which keeps the company and agreement
     * identifiers out of the page source, means an ad-blocker or a failed
     * third-party request cannot silently lose the lead, and lets us record
     * whether the hand-off actually worked.
     *
     * Never throws: the lead is already saved on our side by the time this
     * runs, so a CRM outage must not cost us the submission.
     */
    public function send(Lead $lead): bool
    {
        if (! config('services.disputefox.enabled')) {
            $lead->update([
                'forwarded_to_crm' => false,
                'crm_response'     => 'Skipped — DisputeFox forwarding is disabled.',
            ]);

            return false;
        }

        $config = config('services.disputefox');

        // Field names mirror the generated form exactly. DisputeFox matches on
        // these names, so they must not be tidied up.
        $payload = [
            'method'                 => 'addWebFormData',
            'tab_info_id'            => $config['tab_info_id'],
            'company_id'             => $config['company_id'],
            'customerAgreementIDs'   => $config['agreement_ids'],
            'cust_type'              => $config['cust_type'],
            'portalAccess'           => $config['portal_access'],
            'workflow_statusid'      => $config['workflow_statusid'],
            'folder_statusid'        => $config['folder_statusid'],
            'redirect_url'           => '',
            'add_affiliate_flag'     => '0',
            'assignedto_id'          => '-1',
            'sales_representative_id' => '-1',
            'customer_statusid'      => '-1',

            'firstName'              => (string) $lead->first_name,
            'lastName'               => (string) $lead->last_name,
            'email1'                 => (string) $lead->email,
            'mobilePhone1'           => (string) $lead->phone,
            'monitoringAgency1'      => (string) $lead->monitoring_agency,
            'password'               => (string) $lead->monitoring_password,
            'socialSecurityNumber1'  => (string) $lead->ssn_last4,
            'textArea1'              => (string) $lead->message,
            'checkbox1'              => $lead->sms_consent ? 'true' : 'false',
        ];

        try {
            $response = Http::asMultipart()
                ->timeout(30)
                ->post($config['url'] . '?method=addWebFormData', $this->multipart($payload));
        } catch (\Throwable $e) {
            // Deliberately logs no field values — this payload carries a live
            // monitoring password and part of an SSN.
            Log::error('[disputefox] could not reach the CRM', [
                'lead_id' => $lead->id,
                'message' => $e->getMessage(),
            ]);

            $lead->update([
                'forwarded_to_crm' => false,
                'crm_response'     => 'Could not reach DisputeFox: ' . $e->getMessage(),
            ]);

            return false;
        }

        $body = trim($response->body());

        // DisputeFox answers 200 with a redirect URL on success, or a message
        // containing "Account is in-activated" when the account is disabled.
        $ok = $response->successful() && ! str_contains($body, 'Account is in-activated');

        if (! $ok) {
            Log::warning('[disputefox] rejected the submission', [
                'lead_id' => $lead->id,
                'status'  => $response->status(),
            ]);
        }

        $lead->update([
            'forwarded_to_crm' => $ok,
            'crm_response'     => mb_substr($body, 0, 1000) ?: 'Empty response (HTTP ' . $response->status() . ')',
        ]);

        return $ok;
    }

    /**
     * Laravel's asMultipart() wants a list of name/contents pairs.
     */
    private function multipart(array $fields): array
    {
        return array_map(
            fn ($name, $contents) => ['name' => $name, 'contents' => $contents],
            array_keys($fields),
            array_values($fields)
        );
    }
}
