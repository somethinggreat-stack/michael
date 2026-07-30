<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'authorize_net_subscription_id',
        'customer_profile_id', 'customer_payment_profile_id',
        'plan_key', 'plan_label',
        'initial_amount', 'recurring_amount', 'recurring_occurrences',
        'first_name', 'last_name', 'email', 'phone',
        'status', 'start_date', 'next_billing_date', 'cancelled_at',
        'admin_notes', 'last_error',
    ];

    protected $casts = [
        'initial_amount'    => 'decimal:2',
        'recurring_amount'  => 'decimal:2',
        'start_date'        => 'date',
        'next_billing_date' => 'date',
        'cancelled_at'      => 'datetime',
    ];

    public const STATUSES = ['pending', 'active', 'suspended', 'cancelled', 'expired', 'terminated'];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    /** Total the client is contracted to pay across the whole plan. */
    public function getContractTotalAttribute(): ?float
    {
        if ($this->recurring_occurrences === null) {
            return null; // open-ended monthly — no fixed total
        }

        return (float) $this->initial_amount
            + ((float) $this->recurring_amount * $this->recurring_occurrences);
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
                ->orWhere('authorize_net_subscription_id', 'like', $like);
        });
    }
}
