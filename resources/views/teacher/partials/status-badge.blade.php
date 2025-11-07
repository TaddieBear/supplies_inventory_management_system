@php
    // Normalize status for safety
    $status = strtolower($status ?? '');
    $remarks = $remarks ?? null;

    switch ($status) {
        case 'pending':
            $badgeClass = 'bg-warning text-dark';
            $icon = 'fa-hourglass-half';
            $label = 'Pending';
            break;
        case 'approved':
            $badgeClass = 'bg-success';
            $icon = 'fa-circle-check';
            $label = 'Approved';
            break;
        case 'denied':
            $badgeClass = 'bg-danger';
            $icon = 'fa-circle-xmark';
            $label = 'Denied';
            break;
        case 'cancelled':
            $badgeClass = 'bg-secondary';
            $icon = 'fa-ban';
            $label = 'Cancelled';
            break;
        default:
            $badgeClass = 'bg-light text-dark';
            $icon = 'fa-question-circle';
            $label = ucfirst($status);
            break;
    }
@endphp

<span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill d-inline-flex align-items-center">
    <i class="fa-solid {{ $icon }} me-1"></i>
    {{ $label }}
</span>

@if ($remarks)
    <div class="small text-muted mt-1">
        <i class="fa-solid fa-comment-dots me-1"></i>{{ $remarks }}
    </div>
@endif
