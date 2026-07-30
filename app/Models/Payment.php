<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number', 'transaction_id', 'auth_code', 'subscription_id',
        'plan_key', 'plan_label', 'amount',
        'first_name', 'last_name', 'email', 'phone',
        'address', 'city', 'state', 'zip',
        'card_last_four', 'card_type',
        'status', 'response_code', 'response_message',
        'is_recurring', 'ip_address',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'is_recurring' => 'boolean',
    ];

    public const STATUSES = ['approved', 'declined', 'error', 'refunded', 'voided'];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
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
                ->orWhere('invoice_number', 'like', $like)
                ->orWhere('transaction_id', 'like', $like);
        });
    }
}
