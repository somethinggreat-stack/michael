<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessOnboardingSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'business_name', 'dba_name', 'entity_type', 'formation_state',
        'year_formed', 'industry', 'website', 'ein', 'duns_number',
        'business_address', 'address_line2', 'city', 'state', 'zipcode', 'business_phone',
        'owner_first_name', 'owner_last_name', 'owner_title', 'email', 'phone',
        'ownership_percentage', 'funding_goal', 'notes',
        'ein_letter_path', 'ein_letter_name',
        'formation_docs_path', 'formation_docs_name',
        'owner_id_path', 'owner_id_name',
        'status', 'admin_notes', 'ip_address', 'user_agent',
    ];

    protected $casts = [
        'ein' => 'encrypted',
    ];

    protected $hidden = ['ein'];

    public const STATUSES = ['new', 'in_review', 'active', 'completed', 'rejected'];

    public const ENTITY_TYPES = [
        'LLC', 'Corporation (C-Corp)', 'Corporation (S-Corp)',
        'Partnership', 'Sole Proprietorship', 'Non-Profit', 'Other',
    ];

    public const FUNDING_GOALS = [
        'Under $50,000', '$50,000 – $100,000', '$100,000 – $250,000',
        '$250,000 – $500,000', 'Over $500,000', 'Not sure yet',
    ];

    public const DOCUMENT_FIELDS = [
        'ein_letter'     => 'EIN Letter (CP-575 / 147C)',
        'formation_docs' => 'Articles of Incorporation / Organization',
        'owner_id'       => 'Owner Photo ID',
    ];

    public function getOwnerNameAttribute(): string
    {
        return trim($this->owner_first_name . ' ' . $this->owner_last_name);
    }

    public function getMaskedEinAttribute(): string
    {
        $digits = preg_replace('/\D/', '', (string) $this->ein);

        return strlen($digits) >= 4 ? '••-•••' . substr($digits, -4) : '—';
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
            $q->where('business_name', 'like', $like)
                ->orWhere('dba_name', 'like', $like)
                ->orWhere('owner_first_name', 'like', $like)
                ->orWhere('owner_last_name', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('reference', 'like', $like);
        });
    }
}
