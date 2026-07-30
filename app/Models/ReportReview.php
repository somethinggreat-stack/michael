<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'plan_key', 'plan_label',
        'first_name', 'last_name', 'email', 'phone', 'message',
        'report_path', 'report_name',
        'status', 'admin_notes', 'ip_address', 'user_agent',
    ];

    public const STATUSES = ['new', 'reviewing', 'quoted', 'converted', 'declined'];

    /**
     * The programs quoted after a review rather than sold at a fixed price.
     * Keys are the slugs used in the /credit-report-review/{plan} URL.
     */
    public const PLANS = [
        'blitz' => [
            'label'   => 'All-Out Blitz',
            'tagline' => '90-day accelerated program — $895 flat rate.',
            'blurb'   => 'Send us your report and we\'ll confirm the Blitz is the right fit before you pay a penny.',
        ],
        'tsunami' => [
            'label'   => 'The Tsunami',
            'tagline' => 'Custom file program — priced to your situation.',
            'blurb'   => 'Tsunami files are quoted individually. Upload your report and we\'ll come back with a plan and a price.',
        ],
        'debt-negotiation' => [
            'label'   => 'Debt Negotiation & Settlement',
            'tagline' => '10% of the savings we create for you.',
            'blurb'   => 'Send your report and we\'ll tell you what we believe we can settle, and what that saves you.',
        ],
    ];

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function hasReport(): bool
    {
        return ! empty($this->report_path);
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
