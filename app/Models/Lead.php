<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'source',
        'first_name', 'last_name', 'email', 'phone',
        'service_interest', 'monitoring_agency',
        'monitoring_password', 'ssn_last4', 'sms_consent',
        'message',
        'source_page', 'referrer', 'utm_source', 'utm_medium', 'utm_campaign',
        'status', 'admin_notes', 'forwarded_to_crm', 'crm_response',
        'ip_address', 'user_agent',
    ];

    /**
     * The consultation form collects a live credit-monitoring password and the
     * last four of the client's SSN. Both are encrypted at rest with APP_KEY
     * and revealed in the dashboard only on request.
     */
    protected $casts = [
        'monitoring_password' => 'encrypted',
        'ssn_last4'           => 'encrypted',
        'sms_consent'         => 'boolean',
        'forwarded_to_crm'    => 'boolean',
    ];

    /** Keep these out of logs, exception reports and JSON. */
    protected $hidden = ['monitoring_password', 'ssn_last4'];

    public const STATUSES = ['new', 'contacted', 'qualified', 'won', 'lost'];

    public const SOURCE_CONTACT  = 'contact_form';
    public const SOURCE_POPUP    = 'popup';
    public const SOURCE_DOWNLOAD = 'free_download';

    public const SOURCE_LABELS = [
        self::SOURCE_CONTACT  => 'Contact page',
        self::SOURCE_POPUP    => 'Popup',
        self::SOURCE_DOWNLOAD => 'Free downloads',
    ];

    /**
     * Monitoring agencies, keyed by the id DisputeFox expects in
     * `monitoringAgency1`. Taken from the generated form snippet.
     */
    public const MONITORING_AGENCIES = [
        '1'  => 'Identity IQ',
        '6'  => 'Smart Credit',
        '7'  => 'Privacy Guard',
        '8'  => 'MyScoreIQ',
        '9'  => 'MyFreeScoreNow',
        '11' => 'ScoreFusion 3B Reports',
    ];

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getMaskedSsnAttribute(): string
    {
        return $this->ssn_last4 ? '•••-••-' . $this->ssn_last4 : '—';
    }

    public function scopeSource($query, string $source)
    {
        return $query->where('source', $source);
    }

    public function scopeStatus($query, ?string $status)
    {
        return $status && in_array($status, self::STATUSES, true)
            ? $query->where('status', $status)
            : $query;
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $like = '%' . $term . '%';
            $q->where('first_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('phone', 'like', $like);
        });
    }
}
