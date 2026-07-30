@php
    $map = [
        'new'        => 'badge-new',
        'contacted'  => 'badge-progress',
        'read'       => 'badge-progress',
        'in_review'  => 'badge-progress',
        'pending'    => 'badge-progress',
        'qualified'  => 'badge-progress',
        'won'        => 'badge-good',
        'active'     => 'badge-good',
        'approved'   => 'badge-good',
        'replied'    => 'badge-good',
        'completed'  => 'badge-good',
        'lost'       => 'badge-bad',
        'rejected'   => 'badge-bad',
        'declined'   => 'badge-bad',
        'error'      => 'badge-bad',
        'cancelled'  => 'badge-bad',
        'terminated' => 'badge-bad',
        'voided'     => 'badge-bad',
    ];
    $class = $map[$status] ?? 'badge-neutral';
@endphp
<span class="badge {{ $class }}">{{ str_replace('_', ' ', $status) }}</span>
