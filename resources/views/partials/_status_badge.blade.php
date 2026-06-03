@php
    $status = $status ?? '';
    $class = match(strtolower($status)) {
        'active', 'confirmed', 'completed', 'paid', 'approved' => 'success',
        'pending', 'booked', 'waiting', 'processing' => 'warning',
        'cancelled', 'inactive', 'refunded', 'rejected' => 'danger',
        'scheduled', 'on-hold' => 'info',
        default => 'secondary'
    };
@endphp

<span class="badge bg-{{ $class }}">
    {{ ucfirst($status) }}
</span>
