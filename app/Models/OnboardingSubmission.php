<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnboardingSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'first_name', 'middle_name', 'last_name', 'suffix',
        'email', 'phone', 'date_of_birth', 'ssn',
        'current_address', 'address_line2', 'city', 'state', 'zipcode',
        'credit_monitoring_name',
        'credit_monitoring_username',
        'credit_monitoring_password',
        'credit_monitoring_security_answer',
        'drivers_license_path', 'drivers_license_name',
        'ssn_card_path', 'ssn_card_name',
        'proof_of_address_path', 'proof_of_address_name',
        'agreement_signature', 'agreement_signed_at', 'agreement_ip',
        'status', 'admin_notes',
        'ip_address', 'user_agent',
    ];

    /**
     * The SSN and the client's credit-monitoring login are encrypted at rest
     * with APP_KEY (AES-256-CBC). They are decrypted only when an authenticated
     * admin explicitly reveals them in the dashboard.
     *
     * Rotating APP_KEY makes every existing value in these columns
     * permanently unreadable — do not regenerate it on a live database.
     */
    protected $casts = [
        'date_of_birth'                    => 'date',
        'agreement_signed_at'              => 'datetime',
        'ssn'                              => 'encrypted',
        'credit_monitoring_username'       => 'encrypted',
        'credit_monitoring_password'       => 'encrypted',
        'credit_monitoring_security_answer' => 'encrypted',
    ];

    /**
     * Never let these reach a log line, an exception report or a JSON response.
     */
    protected $hidden = [
        'ssn',
        'credit_monitoring_username',
        'credit_monitoring_password',
        'credit_monitoring_security_answer',
    ];

    public const STATUSES = ['new', 'in_review', 'active', 'completed', 'rejected'];

    public const SUFFIXES = ['None', 'Jr.', 'Sr.', 'I', 'II', 'III', 'IV', 'V'];

    /** Monitoring services GCB pulls reports from. */
    public const MONITORING_SERVICES = [
        'IdentityIQ',
        'MyScoreIQ',
        'Smart Credit',
        'MyFreeScoreNow',
        'Credit Karma',
        'Other',
    ];

    public const DOCUMENT_FIELDS = [
        'drivers_license'  => 'Driver\'s License / State ID',
        'ssn_card'         => 'Social Security Card',
        'proof_of_address' => 'Proof of Address',
    ];

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
            $this->suffix === 'None' ? null : $this->suffix,
        ])));
    }

    /** Last four only — what the dashboard shows until "reveal" is clicked. */
    public function getMaskedSsnAttribute(): string
    {
        $digits = preg_replace('/\D/', '', (string) $this->ssn);

        return strlen($digits) >= 4
            ? '•••-••-' . substr($digits, -4)
            : '•••••••••';
    }

    public function hasDocument(string $field): bool
    {
        return ! empty($this->{$field . '_path'});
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
                ->orWhere('phone', 'like', $like)
                ->orWhere('reference', 'like', $like);
        });
    }
}
