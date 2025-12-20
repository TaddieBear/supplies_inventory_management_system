@extends('layouts.teacher-app')

@section('title', 'My Requests')

@section('content')
<<<<<<< HEAD
@section('content')
=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
<div class="container-fluid py-4">
    {{-- Page Header with Enhanced Styling --}}
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="header-content">
                    <div class="icon-wrapper mb-2">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <h2 class="fw-bold text-white mb-2">My Supply Requests</h2>
                    <p class="text-white-50 mb-0 fs-6">Track, manage, and monitor all your supply requests in one place</p>
                </div>
            </div>
            <div class="col-lg-6 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('teacher.supplies') }}" class="btn btn-light btn-lg rounded-pill px-5 shadow-lg btn-hover">
                    <i class="fa-solid fa-plus me-2"></i>Create New Request
                </a>
            </div>
        </div>
<<<<<<< HEAD
=======
    </div>

    {{-- Enhanced Statistics Cards with Animation --}}
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-pending">
                <div class="stat-icon">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Pending Review</p>
                    <h2 class="stat-value">{{ $requests->where('status', 'pending')->count() }}</h2>
                    <div class="stat-progress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-approved">
                <div class="stat-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Approved</p>
                    <h2 class="stat-value">{{ $requests->where('status', 'approved')->count() }}</h2>
                    <div class="stat-progress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-denied">
                <div class="stat-icon">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Denied</p>
                    <h2 class="stat-value">{{ $requests->where('status', 'denied')->count() }}</h2>
                    <div class="stat-progress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-cancelled">
                <div class="stat-icon">
                    <i class="fa-solid fa-ban"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Cancelled</p>
                    <h2 class="stat-value">{{ $requests->where('status', 'cancelled')->count() }}</h2>
                    <div class="stat-progress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modern Filters Section --}}
    <div class="filters-card mb-4">
        <div class="row g-3">
            <div class="col-lg-5">
                <div class="search-wrapper">
                    <i class="fa-solid fa-search search-icon"></i>
                    <input type="text" id="searchRequests" class="form-control search-input" 
                           placeholder="Search by item name...">
                </div>
            </div>
            <div class="col-lg-2">
                <select class="form-select filter-select" id="statusFilter">
                    <option value="all">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="denied">Denied</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-lg-2">
                <select class="form-select filter-select" id="dateFilter">
                    <option value="all">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
            </div>
            <div class="col-lg-3 d-flex justify-content-end">
                <button class="btn btn-outline-light rounded-pill px-4" id="clearFilters">
                    <i class="fa-solid fa-rotate-right me-2"></i>Reset Filters
                </button>
            </div>
        </div>
    </div>

    {{-- Requests Cards Grid (replaces table) --}}
    <div class="requests-grid">
        @forelse ($requests as $index => $req)
            <div class="request-card" 
                 data-status="{{ $req->status }}"
                 data-date="{{ \Carbon\Carbon::parse($req->requested_at)->format('Y-m-d') }}"
                 data-items="{{ strtolower(collect($req->items)->map(function($item) {
                     if ($item->supply_id && $item->supply) {
                         return $item->supply->item_name;
                     } elseif (!empty($item->custom_item_name)) {
                         return $item->custom_item_name;
                     }
                     return 'unknown item';
                 })->join(' ')) }}">
                
                <div class="request-card-header">
                    <div class="request-number">
                        <span>#{{ str_pad($index + 1, 3, '0', STR_PAD_LEFT) }}</span>
                        @if ($req->is_priority)
                            <i class="fa-solid fa-star priority-star" title="Priority Request"></i>
                        @endif
                    </div>
                    @switch($req->status)
                        @case('pending')
                            <span class="status-badge status-pending">
                                <i class="fa-solid fa-hourglass-half"></i> Pending
                            </span>
                            @break
                        @case('approved')
                            <span class="status-badge status-approved">
                                <i class="fa-solid fa-circle-check"></i> Approved
                            </span>
                            @break
                        @case('denied')
                            <span class="status-badge status-denied">
                                <i class="fa-solid fa-circle-xmark"></i> Denied
                            </span>
                            @break
                        @case('cancelled')
                            <span class="status-badge status-cancelled">
                                <i class="fa-solid fa-ban"></i> Cancelled
                            </span>
                            @break
                    @endswitch
                </div>

                <div class="request-card-body">
                    <div class="request-date">
                        <i class="fa-solid fa-calendar-days me-2"></i>
                        {{ \Carbon\Carbon::parse($req->requested_at)->format('M d, Y') }} at 
                        {{ \Carbon\Carbon::parse($req->requested_at)->format('h:i A') }}
                    </div>

                    <div class="request-items">
                        <h6 class="items-title">Requested Items</h6>
                        <ul class="items-list">
                            @foreach ($req->items as $item)
                                @php
                                    $itemName = 'Unknown Item';
                                    $isCustom = false;
                                    $itemDescription = '';
                                    $approvedQty = $item->approved_quantity ?? null;
                                    
                                    if ($item->supply_id && $item->supply) {
                                        $itemName = $item->supply->item_name;
                                    } elseif (!empty($item->custom_item_name)) {
                                        $itemName = $item->custom_item_name;
                                        $itemDescription = $item->custom_item_description ?? '';
                                        $isCustom = true;
                                    }
                                @endphp
                                
                                <li class="item-entry">
                                    <div class="item-info">
                                        <i class="fa-solid fa-box item-icon"></i>
                                        <span class="item-name">{{ $itemName }}</span>
                                        @if ($isCustom)
                                            <span class="badge bg-info ms-1">Custom</span>
                                        @endif
                                    </div>
                                    <div class="item-quantities">
                                        <span class="qty-badge">× {{ $item->quantity }}</span>
                                        @if ($req->status == 'approved' && $approvedQty !== null)
                                            <span class="qty-badge approved">✓ {{ $approvedQty }}</span>
                                        @endif
                                    </div>
                                    @if ($isCustom && $itemDescription)
                                        <div class="item-description">
                                            {{ $itemDescription }}
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    @if ($req->remarks)
                        <div class="request-remarks">
                            <i class="fa-solid fa-comment-dots me-2"></i>
                            <span>{{ Str::limit($req->remarks, 80) }}</span>
                        </div>
                    @endif
                </div>

                <div class="request-card-footer">
                    @if ($req->status == 'pending')
                        <button class="btn btn-action btn-cancel"
                                data-bs-toggle="modal"
                                data-bs-target="#cancelModal{{ $req->id }}">
                            <i class="fa-solid fa-ban me-2"></i>Cancel Request
                        </button>
                    @else
                        <button class="btn btn-action btn-view"
                                data-bs-toggle="modal"
                                data-bs-target="#viewModal{{ $req->id }}">
                            <i class="fa-solid fa-eye me-2"></i>View Details
                        </button>
                    @endif
                </div>
            </div>

            {{-- Modals remain the same --}}
            @if ($req->status == 'pending')
            <div class="modal fade" id="cancelModal{{ $req->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">
                                <i class="fa-solid fa-ban me-2"></i>Cancel Request
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('teacher.my-requests.cancel', $req->id) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="alert alert-warning">
                                    <i class="fa-solid fa-exclamation-triangle me-2"></i>
                                    Are you sure you want to cancel this request?
                                </div>
                                <p class="mb-2 fw-bold">Requested Items:</p>
                                <ul class="list-unstyled mb-0">
                                    @foreach ($req->items as $item)
                                        @php
                                            $itemName = 'Unknown Item';
                                            if ($item->supply_id && $item->supply) {
                                                $itemName = $item->supply->item_name;
                                            } elseif (!empty($item->custom_item_name)) {
                                                $itemName = $item->custom_item_name;
                                            }
                                        @endphp
                                        <li class="mb-1">
                                            <i class="fa-solid fa-box me-2"></i>
                                            <strong>{{ $itemName }}</strong> × {{ $item->quantity }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Keep It</button>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fa-solid fa-ban me-2"></i>Yes, Cancel Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <div class="modal fade" id="viewModal{{ $req->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="fa-solid fa-file-lines me-2"></i>Request Details
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted">Request Date</p>
                                    <p class="fw-semibold">{{ \Carbon\Carbon::parse($req->requested_at)->format('F d, Y - h:i A') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted">Status</p>
                                    @switch($req->status)
                                        @case('approved')
                                            <span class="badge bg-success px-3 py-2">Approved</span>
                                            @break
                                        @case('denied')
                                            <span class="badge bg-danger px-3 py-2">Denied</span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge bg-secondary px-3 py-2">Cancelled</span>
                                            @break
                                    @endswitch
                                </div>
                            </div>

                            @if ($req->remarks)
                                <div class="alert alert-info mb-3">
                                    <p class="mb-1 fw-bold"><i class="fa-solid fa-comment me-2"></i>Admin Remarks</p>
                                    <p class="mb-0">{{ $req->remarks }}</p>
                                </div>
                            @endif

                            <p class="mb-2 fw-bold">Requested Items:</p>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item Name</th>
                                            <th class="text-center">Requested Qty</th>
                                            @if ($req->status == 'approved')
                                                <th class="text-center">Approved Qty</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($req->items as $item)
                                            @php
                                                $itemName = 'Unknown Item';
                                                $isCustom = false;
                                                if ($item->supply_id && $item->supply) {
                                                    $itemName = $item->supply->item_name;
                                                } elseif (!empty($item->custom_item_name)) {
                                                    $itemName = $item->custom_item_name;
                                                    $isCustom = true;
                                                }
                                            @endphp
                                            <tr>
                                                <td>
                                                    <strong>{{ $itemName }}</strong>
                                                    @if ($isCustom)
                                                        <span class="badge bg-info ms-1">Custom</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-secondary">{{ $item->quantity }}</span>
                                                </td>
                                                @if ($req->status == 'approved')
                                                    <td class="text-center">
                                                        <span class="badge bg-success">{{ $item->approved_quantity ?? $item->quantity }}</span>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

        @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fa-solid fa-inbox"></i>
                </div>
                <h4 class="empty-title">No Requests Yet</h4>
                <p class="empty-text">You haven't created any supply requests. Start by creating your first request!</p>
                <a href="{{ route('teacher.supplies') }}" class="btn btn-primary btn-lg rounded-pill px-5 mt-3">
                    <i class="fa-solid fa-plus me-2"></i>Create Your First Request
                </a>
            </div>
        @endforelse
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    </div>

    {{-- Enhanced Statistics Cards with Animation --}}
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-pending">
                <div class="stat-icon">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Pending Review</p>
                    <h2 class="stat-value">{{ $requests->where('status', 'pending')->count() }}</h2>
                    <div class="stat-progress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-approved">
                <div class="stat-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Approved (Not yet Released)</p>
                    <h2 class="stat-value">{{ $requests->where('status', 'approved')->where('is_released', false)->count() }}</h2>
                    <div class="stat-progress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6">
            <div class="stat-card stat-released">
                <div class="stat-icon">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Released</p>
                    <h2 class="stat-value">{{ $requests->where('is_released', true)->count() }}</h2>
                    <div class="stat-progress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6">
            <div class="stat-card stat-denied">
                <div class="stat-icon">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Denied</p>
                    <h2 class="stat-value">{{ $requests->where('status', 'denied')->count() }}</h2>
                    <div class="stat-progress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6">
            <div class="stat-card stat-cancelled">
                <div class="stat-icon">
                    <i class="fa-solid fa-ban"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Cancelled</p>
                    <h2 class="stat-value">{{ $requests->where('status', 'cancelled')->count() }}</h2>
                    <div class="stat-progress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modern Filters Section --}}
    <div class="filters-card mb-4">
        <div class="row g-3">
            <div class="col-lg-5">
                <div class="search-wrapper">
                    <i class="fa-solid fa-search search-icon"></i>
                    <input type="text" id="searchRequests" class="form-control search-input"
                        placeholder="Search by item name...">
                </div>
            </div>
            <div class="col-lg-2">
                <select class="form-select filter-select" id="statusFilter">
                    <option value="all">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="denied">Denied</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-lg-2">
                <select class="form-select filter-select" id="dateFilter">
                    <option value="all">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
            </div>
            <div class="col-lg-3 d-flex justify-content-end">
                <button class="btn btn-outline-light rounded-pill px-4" id="clearFilters">
                    <i class="fa-solid fa-rotate-right me-2"></i>Reset Filters
                </button>
            </div>
        </div>
    </div>

    {{-- Requests Cards Grid --}}
    <div class="requests-grid">
        @forelse ($requests as $index => $req)
        <div class="request-card"
            data-status="{{ $req->status }}"
            data-date="{{ \Carbon\Carbon::parse($req->requested_at)->format('Y-m-d') }}"
            data-items="{{ strtolower(collect($req->items)->map(function($item) {
                     if ($item->supply_id && $item->supply) {
                         return $item->supply->item_name;
                     } elseif (!empty($item->custom_item_name)) {
                         return $item->custom_item_name;
                     }
                     return 'unknown item';
                 })->join(' ')) }}">

            <div class="request-card-header">
                <div class="request-number">
                    <span>#{{ str_pad($index + 1, 3, '0', STR_PAD_LEFT) }}</span>
                    @if ($req->is_priority)
                    <i class="fa-solid fa-star priority-star" title="Priority Request"></i>
                    @endif
                </div>
                <div class="d-flex flex-column align-items-end gap-2">
                    @switch($req->status)
                    @case('pending')
                    <span class="status-badge status-pending">
                        <i class="fa-solid fa-hourglass-half"></i> Pending
                    </span>
                    @break
                    @case('approved')
                    @if($req->is_released)
                    <span class="status-badge status-released">
                        <i class="fa-solid fa-box-open"></i> Released
                    </span>
                    @else
                    <span class="status-badge status-approved">
                        <i class="fa-solid fa-circle-check"></i> Approved
                    </span>
                    <span class="badge bg-info text-white" style="font-size: 0.75rem;">
                        <i class="fa-solid fa-qrcode me-1"></i>Ready for Pickup
                    </span>
                    @endif
                    @break
                    @case('denied')
                    <span class="status-badge status-denied">
                        <i class="fa-solid fa-circle-xmark"></i> Denied
                    </span>
                    @break
                    @case('cancelled')
                    <span class="status-badge status-cancelled">
                        <i class="fa-solid fa-ban"></i> Cancelled
                    </span>
                    @break
                    @endswitch
                </div>
            </div>

            {{-- Add released date if applicable --}}
            <!-- @if($req->is_released && $req->released_at)
            <div class="alert alert-success mt-2 mb-0">
                <i class="fa-solid fa-calendar-check me-2"></i>
                <strong>Released:</strong> {{ \Carbon\Carbon::parse($req->released_at)->format('M d, Y h:i A') }}
            </div>
            @endif -->

            <div class="request-card-body">
                {{-- Date Information Section with Clear Labels --}}
                <div class="date-info-section mb-3">
                    {{-- Request Date --}}
                    <div class="date-item">
                        <i class="fa-solid fa-calendar-plus text-primary me-2"></i>
                        <span class="date-label">Requested:</span>
                        <span class="date-value">{{ \Carbon\Carbon::parse($req->requested_at)->format('M d, Y h:i A') }}</span>
                    </div>

                    {{-- Approved Date (only show if approved) --}}
                    @if($req->status == 'approved' && $req->approved_at)
                    <div class="date-item">
                        <i class="fa-solid fa-calendar-check text-success me-2"></i>
                        <span class="date-label">Approved:</span>
                        <span class="date-value">{{ \Carbon\Carbon::parse($req->approved_at)->format('M d, Y h:i A') }}</span>
                    </div>
                    @endif

                    {{-- Released Date (only show if released) --}}
                    @if($req->is_released && $req->released_at)
                    <div class="date-item">
                        <i class="fa-solid fa-box-open text-info me-2"></i>
                        <span class="date-label">Released:</span>
                        <span class="date-value">{{ \Carbon\Carbon::parse($req->released_at)->format('M d, Y h:i A') }}</span>
                    </div>
                    @endif

                    {{-- Denied Date (only show if denied) --}}
                    @if($req->status == 'denied' && $req->approved_at)
                    <div class="date-item">
                        <i class="fa-solid fa-calendar-xmark text-danger me-2"></i>
                        <span class="date-label">Denied:</span>
                        <span class="date-value">{{ \Carbon\Carbon::parse($req->approved_at)->format('M d, Y h:i A') }}</span>
                    </div>
                    @endif

                    {{-- Cancelled Date (only show if cancelled) --}}
                    @if($req->status == 'cancelled' && $req->updated_at)
                    <div class="date-item">
                        <i class="fa-solid fa-ban text-secondary me-2"></i>
                        <span class="date-label">Cancelled:</span>
                        <span class="date-value">{{ \Carbon\Carbon::parse($req->updated_at)->format('M d, Y h:i A') }}</span>
                    </div>
                    @endif
                </div>

                {{-- ✅ Display QR Code Inline for Approved, Not Released Requests --}}
                @if ($req->status == 'approved' && !$req->is_released && $req->qr_code_svg)
                <div class="qr-code-inline-container">
                    <div class="qr-code-header">
                        <i class="fa-solid fa-qrcode me-2"></i>
                        <strong>Show this QR code for pickup</strong>
                    </div>
                    <div class="qr-code-display">
                        {!! $req->qr_code_svg !!}
                    </div>
                    <div class="qr-code-actions">
                        <button class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#qrModal{{ $req->id }}">
                            <i class="fa-solid fa-expand me-1"></i>View Full Size
                        </button>
                        <button class="btn btn-sm btn-outline-success" onclick="printQR({{ $req->id }})">
                            <i class="fa-solid fa-print me-1"></i>Print
                        </button>
                    </div>
                </div>
                @endif

                {{-- Requested Items Section --}}
                <div class="request-items">
                    <h6 class="items-title">Requested Items</h6>
                    <ul class="items-list">
                        @foreach ($req->items as $item)
                        @php
                        $itemName = 'Unknown Item';
                        $isCustom = false;
                        $itemDescription = '';
                        $approvedQty = $item->approved_quantity ?? null;

                        if ($item->supply_id && $item->supply) {
                        $itemName = $item->supply->item_name;
                        } elseif (!empty($item->custom_item_name)) {
                        $itemName = $item->custom_item_name;
                        $itemDescription = $item->custom_item_description ?? '';
                        $isCustom = true;
                        }
                        @endphp

                        <li class="item-entry">
                            <div class="item-info">
                                <i class="fa-solid fa-box item-icon"></i>
                                <span class="item-name">{{ $itemName }}</span>
                                @if ($isCustom)
                                <span class="badge bg-info ms-1">Custom</span>
                                @endif
                            </div>
                            <div class="item-quantities">
                                <span class="qty-badge">× {{ $item->quantity }}</span>
                                @if ($req->status == 'approved' && $approvedQty !== null)
                                <span class="qty-badge approved">✓ {{ $approvedQty }}</span>
                                @endif
                            </div>
                            @if ($isCustom && $itemDescription)
                            <div class="item-description">
                                {{ $itemDescription }}
                            </div>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Admin Remarks Section --}}
                @if ($req->remarks)
                <div class="request-remarks">
                    <i class="fa-solid fa-comment-dots me-2"></i>
                    <strong>Admin Remarks:</strong>
                    <span>{{ $req->remarks }}</span>
                </div>
                @endif
            </div>

            <div class="request-card-footer">
                @if ($req->status == 'pending')
                <button class="btn btn-action btn-cancel"
                    data-bs-toggle="modal"
                    data-bs-target="#cancelModal{{ $req->id }}">
                    <i class="fa-solid fa-ban me-2"></i>Cancel Request
                </button>
                @elseif ($req->status == 'approved' && !$req->is_released)
                {{-- No button needed - QR is already displayed in the card --}}
                <div class="text-center py-2">
                    <span class="badge bg-success px-3 py-2" style="font-size: 0.9rem;">
                        <i class="fa-solid fa-check-circle me-2"></i>Ready for Pickup - Show QR Code Above
                    </span>
                </div>
                @else
                <button class="btn btn-action btn-view"
                    data-bs-toggle="modal"
                    data-bs-target="#viewModal{{ $req->id }}">
                    <i class="fa-solid fa-eye me-2"></i>View Details
                </button>
                @endif
            </div>
        </div>

        {{-- QR Code Modal for Approved Requests --}}
        @if ($req->status == 'approved' && !$req->is_released && $req->qr_code_svg)
        <div class="modal fade" id="qrModal{{ $req->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">
                            <i class="fa-solid fa-qrcode me-2"></i>My Pickup QR Code
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center py-4">
                        <div class="alert alert-info mb-4">
                            <i class="fa-solid fa-info-circle me-2"></i>
                            <strong>Instructions:</strong> Show this QR code to the custodian to collect your supplies.
                        </div>

                        <h6 class="mb-3">Request #{{ $req->id }}</h6>

                        {{-- Display Server-Generated SVG QR Code --}}
                        <div class="qr-code-container mb-4">
                            {!! $req->qr_code_svg !!}
                        </div>

                        <div class="approved-items mb-3">
                            <h6 class="text-muted mb-2">Items to Collect:</h6>
                            <ul class="list-unstyled">
                                @foreach ($req->items as $item)
                                @if($item->approved_quantity > 0)
                                <li class="mb-2">
                                    <i class="fa-solid fa-check-circle text-success me-2"></i>
                                    <strong>
                                        @if ($item->supply)
                                        {{ $item->supply->item_name }}
                                        @else
                                        {{ $item->custom_item_name }}
                                        @endif
                                    </strong>
                                    <span class="badge bg-success ms-2">× {{ $item->approved_quantity }}</span>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                        </div>

                        <div class="text-muted small">
                            <i class="fa-solid fa-calendar-check me-1"></i>
                            Approved: {{ $req->approved_at ? $req->approved_at->format('M d, Y h:i A') : 'N/A' }}
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="printQR({{ $req->id }})">
                            <i class="fa-solid fa-print me-2"></i>Print QR Code
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Cancel Modal --}}
        @if ($req->status == 'pending')
        <div class="modal fade" id="cancelModal{{ $req->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fa-solid fa-ban me-2"></i>Cancel Request
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('teacher.my-requests.cancel', $req->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <i class="fa-solid fa-exclamation-triangle me-2"></i>
                                Are you sure you want to cancel this request?
                            </div>
                            <p class="mb-2 fw-bold">Requested Items:</p>
                            <ul class="list-unstyled mb-0">
                                @foreach ($req->items as $item)
                                @php
                                $itemName = 'Unknown Item';
                                if ($item->supply_id && $item->supply) {
                                $itemName = $item->supply->item_name;
                                } elseif (!empty($item->custom_item_name)) {
                                $itemName = $item->custom_item_name;
                                }
                                @endphp
                                <li class="mb-1">
                                    <i class="fa-solid fa-box me-2"></i>
                                    <strong>{{ $itemName }}</strong> × {{ $item->quantity }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Keep It</button>
                            <button type="submit" class="btn btn-danger">
                                <i class="fa-solid fa-ban me-2"></i>Yes, Cancel Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        {{-- View Details Modal --}}
        <div class="modal fade" id="viewModal{{ $req->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fa-solid fa-file-lines me-2"></i>Request Details
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1 text-muted">Request Date</p>
                                <p class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($req->requested_at)->format('F d, Y - h:i A') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1 text-muted">Status</p>
                                @switch($req->status)
                                @case('approved')
                                <span class="badge bg-success px-3 py-2">Approved</span>
                                @break
                                @case('denied')
                                <span class="badge bg-danger px-3 py-2">Denied</span>
                                @break
                                @case('cancelled')
                                <span class="badge bg-secondary px-3 py-2">Cancelled</span>
                                @break
                                @endswitch
                            </div>
                        </div>

                        @if ($req->remarks)
                        <div class="alert alert-info mb-3">
                            <p class="mb-1 fw-bold"><i class="fa-solid fa-comment me-2"></i>Admin Remarks</p>
                            <p class="mb-0">{{ $req->remarks }}</p>
                        </div>
                        @endif

                        <p class="mb-2 fw-bold">Requested Items:</p>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item Name</th>
                                        <th class="text-center">Requested Qty</th>
                                        @if ($req->status == 'approved')
                                        <th class="text-center">Approved Qty</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($req->items as $item)
                                    @php
                                    $itemName = 'Unknown Item';
                                    $isCustom = false;
                                    if ($item->supply_id && $item->supply) {
                                    $itemName = $item->supply->item_name;
                                    } elseif (!empty($item->custom_item_name)) {
                                    $itemName = $item->custom_item_name;
                                    $isCustom = true;
                                    }
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $itemName }}</strong>
                                            @if ($isCustom)
                                            <span class="badge bg-info ms-1">Custom</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $item->quantity }}</span>
                                        </td>
                                        @if ($req->status == 'approved')
                                        <td class="text-center">
                                            <span class="badge bg-success">{{ $item->approved_quantity ?? $item->quantity }}</span>
                                        </td>
                                        @endif
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        @empty
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fa-solid fa-inbox"></i>
            </div>
            <h4 class="empty-title">No Requests Yet</h4>
            <p class="empty-text">You haven't created any supply requests. Start by creating your first request!</p>
            <a href="{{ route('teacher.supplies') }}" class="btn btn-primary btn-lg rounded-pill px-5 mt-3">
                <i class="fa-solid fa-plus me-2"></i>Create Your First Request
            </a>
        </div>
        @endforelse
    </div>
</div>

<<<<<<< HEAD
{<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

=======
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
<script>
    $(document).ready(function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
<<<<<<< HEAD
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
=======
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Filter function
        function applyFilters() {
            const searchTerm = $('#searchRequests').val().toLowerCase();
            const statusFilter = $('#statusFilter').val();
            const dateFilter = $('#dateFilter').val();
<<<<<<< HEAD

            let filterFromDate, filterToDate;
            const today = new Date();

=======
            
            let filterFromDate, filterToDate;
            const today = new Date();
            
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            switch (dateFilter) {
                case 'today':
                    filterFromDate = new Date(today.setHours(0, 0, 0, 0));
                    filterToDate = new Date(today.setHours(23, 59, 59, 999));
                    break;
                case 'week':
                    filterFromDate = new Date(today.setDate(today.getDate() - today.getDay()));
                    filterToDate = new Date();
                    break;
                case 'month':
                    filterFromDate = new Date(today.getFullYear(), today.getMonth(), 1);
                    filterToDate = new Date();
                    break;
                default:
                    filterFromDate = null;
                    filterToDate = null;
            }

            $('.request-card').each(function() {
                let visible = true;
<<<<<<< HEAD

=======
                
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                // Search filter
                if (searchTerm) {
                    const items = $(this).data('items');
                    if (!items.includes(searchTerm)) {
                        visible = false;
                    }
                }
<<<<<<< HEAD

=======
                
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                // Status filter
                if (statusFilter !== 'all') {
                    const status = $(this).data('status');
                    if (status !== statusFilter) {
                        visible = false;
                    }
                }
<<<<<<< HEAD

=======
                
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                // Date filter
                if (dateFilter !== 'all' && filterFromDate && filterToDate) {
                    const requestDate = new Date($(this).data('date'));
                    if (requestDate < filterFromDate || requestDate > filterToDate) {
                        visible = false;
                    }
                }
<<<<<<< HEAD

=======
                
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                if (visible) {
                    $(this).fadeIn(300);
                } else {
                    $(this).fadeOut(300);
                }
            });
        }

        // Event listeners
        $('#searchRequests').on('keyup', applyFilters);
        $('#statusFilter').on('change', applyFilters);
        $('#dateFilter').on('change', applyFilters);
<<<<<<< HEAD

=======
        
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        $('#clearFilters').on('click', function() {
            $('#searchRequests').val('');
            $('#statusFilter').val('all');
            $('#dateFilter').val('all');
            $('.request-card').fadeIn(300);
        });

        // Animate stat cards on load
        setTimeout(function() {
            $('.stat-card').each(function(index) {
                $(this).css({
                    'animation-delay': (index * 0.1) + 's',
                    'animation': 'slideUp 0.5s ease forwards'
                });
            });
        }, 100);
    });

    // Print SVG QR Code Function
    function printQR(requestId) {
        const modal = document.getElementById('qrModal' + requestId);

        if (!modal) {
            alert('QR code modal not found');
            return;
        }

        // Get the SVG QR code from the modal
        const qrContainer = modal.querySelector('.qr-code-container');
        const svgElement = qrContainer.querySelector('svg');

        if (!svgElement) {
            alert('QR code not found. Please try again.');
            return;
        }

        // Clone the SVG to avoid modifying the original
        const svgClone = svgElement.cloneNode(true);

        // Convert SVG to string
        const serializer = new XMLSerializer();
        const svgString = serializer.serializeToString(svgClone);

        // Create a data URL for the SVG
        const svgDataUrl = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svgString);

        // Get request details from modal
        const modalBody = modal.querySelector('.modal-body');
        const requestNumber = modal.querySelector('h6').textContent;
        const itemsList = modal.querySelector('.approved-items ul').innerHTML;
        const approvedDate = modal.querySelector('.text-muted.small').textContent;

        // Create print window
        const printWindow = window.open('', '_blank', 'width=800,height=600');

        // Write print content
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Print QR Code - ${requestNumber}</title>
                <style>
                    @media print {
                        @page {
                            size: A4;
                            margin: 2cm;
                        }
                        body {
                            margin: 0;
                            padding: 0;
                        }
                    }
                    
                    body {
                        font-family: Arial, sans-serif;
                        padding: 20px;
                        max-width: 800px;
                        margin: 0 auto;
                    }
                    
                    .header {
                        text-align: center;
                        margin-bottom: 30px;
                        border-bottom: 3px solid #28a745;
                        padding-bottom: 20px;
                    }
                    
                    .header h1 {
                        color: #28a745;
                        margin-bottom: 10px;
                        font-size: 28px;
                    }
                    
                    .header p {
                        color: #666;
                        font-size: 16px;
                        margin: 5px 0;
                    }
                    
                    .qr-section {
                        text-align: center;
                        margin: 40px 0;
                        padding: 30px;
                        background: #f8f9fa;
                        border-radius: 10px;
                    }
                    
                    .qr-section svg,
                    .qr-section img {
                        max-width: 300px;
                        height: auto;
                        border: 5px solid #28a745;
                        padding: 15px;
                        background: white;
                        border-radius: 10px;
                    }
                    
                    .items-section {
                        margin: 30px 0;
                        padding: 20px;
                        background: #fff;
                        border: 2px solid #dee2e6;
                        border-radius: 10px;
                    }
                    
                    .items-section h3 {
                        color: #333;
                        margin-top: 0;
                        border-bottom: 2px solid #28a745;
                        padding-bottom: 10px;
                    }
                    
                    .items-section ul {
                        list-style: none;
                        padding: 0;
                    }
                    
                    .items-section li {
                        padding: 10px;
                        margin: 5px 0;
                        background: #f8f9fa;
                        border-left: 4px solid #28a745;
                        font-size: 16px;
                    }
                    
                    .footer {
                        margin-top: 40px;
                        text-align: center;
                        color: #666;
                        font-size: 14px;
                        border-top: 2px solid #dee2e6;
                        padding-top: 20px;
                    }
                    
                    .instructions {
                        background: #d1ecf1;
                        border: 1px solid #bee5eb;
                        border-radius: 5px;
                        padding: 15px;
                        margin: 20px 0;
                        color: #0c5460;
                    }
                    
                    .instructions strong {
                        display: block;
                        margin-bottom: 10px;
                        font-size: 16px;
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <h1>Supply Pickup QR Code</h1>
                    <p><strong>${requestNumber}</strong></p>
                    <p>${approvedDate}</p>
                </div>
                
                <div class="instructions">
                    <strong>📋 Instructions:</strong>
                    Show this QR code to the custodian to collect your approved supplies.
                </div>
                
                <div class="qr-section">
                    ${svgString}
                </div>
                
                <div class="items-section">
                    <h3>Items to Collect:</h3>
                    <ul>${itemsList}</ul>
                </div>
                
                <div class="footer">
                    <p>Generated on: ${new Date().toLocaleString()}</p>
                    <p>Please present this QR code to the supply custodian for verification.</p>
                </div>
            </body>
            </html>
        `);

        printWindow.document.close();

        // Wait for content to load, then print
        printWindow.onload = function() {
            setTimeout(function() {
                printWindow.print();
                // Don't close immediately to allow user to save as PDF
                setTimeout(function() {
                    printWindow.close();
                }, 1000);
            }, 250);
        };
    }
</script>

<style>
    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, rgba(233, 30, 99, 0.1) 0%, rgba(156, 39, 176, 0.1) 100%);
        padding: 2rem;
        border-radius: 20px;
        backdrop-filter: blur(10px);
    }

    .icon-wrapper {
        display: inline-block;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #e91e63 0%, #9c27b0 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-wrapper i {
        color: white;
        font-size: 24px;
    }

    .btn-hover {
        transition: all 0.3s ease;
    }

    .btn-hover:hover {
        transform: translateY(-2px);
<<<<<<< HEAD
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2) !important;
    }

    /* QR Code Modal Styling */
    .qr-code-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 15px;
        border: 3px dashed #28a745;
        min-height: 320px;
    }

    .qr-code-container svg {
        max-width: 280px;
        height: auto;
        background: white;
        padding: 10px;
        border-radius: 8px;
    }

    .approved-items {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
    }

    .approved-items ul li {
        padding: 8px;
        border-bottom: 1px solid #dee2e6;
    }

    .approved-items ul li:last-child {
        border-bottom: none;
=======
        box-shadow: 0 10px 25px rgba(0,0,0,0.2) !important;
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    }

    /* Enhanced Stat Cards */
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 1.8rem;
        position: relative;
        overflow: hidden;
<<<<<<< HEAD
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
=======
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        transition: all 0.3s ease;
        opacity: 0;
    }

    .stat-card:hover {
        transform: translateY(-8px);
<<<<<<< HEAD
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
=======
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }

<<<<<<< HEAD
    .stat-pending::before {
        background: linear-gradient(90deg, #ffc107, #ff9800);
    }

    .stat-approved::before {
        background: linear-gradient(90deg, #28a745, #20c997);
    }

    .stat-released::before {
        background: linear-gradient(90deg, #17a2b8, #138496);
    }

    .stat-denied::before {
        background: linear-gradient(90deg, #dc3545, #c82333);
    }

    .stat-cancelled::before {
        background: linear-gradient(90deg, #6c757d, #5a6268);
    }
=======
    .stat-pending::before { background: linear-gradient(90deg, #ffc107, #ff9800); }
    .stat-approved::before { background: linear-gradient(90deg, #28a745, #20c997); }
    .stat-denied::before { background: linear-gradient(90deg, #dc3545, #c82333); }
    .stat-cancelled::before { background: linear-gradient(90deg, #6c757d, #5a6268); }
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 1rem;
    }

<<<<<<< HEAD
    .stat-pending .stat-icon {
        background: linear-gradient(135deg, #fff3cd, #ffc107);
        color: #856404;
    }

    .stat-approved .stat-icon {
        background: linear-gradient(135deg, #d4edda, #28a745);
        color: #155724;
    }

    .stat-released .stat-icon {
        background: linear-gradient(135deg, #d1ecf1, #17a2b8);
        color: #0c5460;
    }

    .stat-denied .stat-icon {
        background: linear-gradient(135deg, #f8d7da, #dc3545);
        color: #721c24;
    }

    .stat-cancelled .stat-icon {
        background: linear-gradient(135deg, #e2e3e5, #6c757d);
        color: #383d41;
    }
=======
    .stat-pending .stat-icon { background: linear-gradient(135deg, #fff3cd, #ffc107); color: #856404; }
    .stat-approved .stat-icon { background: linear-gradient(135deg, #d4edda, #28a745); color: #155724; }
    .stat-denied .stat-icon { background: linear-gradient(135deg, #f8d7da, #dc3545); color: #721c24; }
    .stat-cancelled .stat-icon { background: linear-gradient(135deg, #e2e3e5, #6c757d); color: #383d41; }
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075

    .stat-label {
        font-size: 0.9rem;
        color: #6c757d;
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, #2d3748, #1a202c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .stat-progress {
        height: 6px;
        background: #f0f0f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .stat-progress .progress-bar {
        height: 100%;
        width: 0;
        border-radius: 10px;
        animation: loadProgress 1.5s ease forwards;
        animation-delay: 0.5s;
    }

<<<<<<< HEAD
    .stat-pending .progress-bar {
        background: linear-gradient(90deg, #ffc107, #ff9800);
    }

    .stat-approved .progress-bar {
        background: linear-gradient(90deg, #28a745, #20c997);
    }

    .stat-released .progress-bar {
        background: linear-gradient(90deg, #17a2b8, #138496);
    }

    .stat-denied .progress-bar {
        background: linear-gradient(90deg, #dc3545, #c82333);
    }

    .stat-cancelled .progress-bar {
        background: linear-gradient(90deg, #6c757d, #5a6268);
    }

    .status-released {
        background: linear-gradient(135deg, #d1f2eb, #20c997);
        color: #0c5e47;
    }

    @keyframes loadProgress {
        to {
            width: 100%;
        }
=======
    .stat-pending .progress-bar { background: linear-gradient(90deg, #ffc107, #ff9800); }
    .stat-approved .progress-bar { background: linear-gradient(90deg, #28a745, #20c997); }
    .stat-denied .progress-bar { background: linear-gradient(90deg, #dc3545, #c82333); }
    .stat-cancelled .progress-bar { background: linear-gradient(90deg, #6c757d, #5a6268); }

    @keyframes loadProgress {
        to { width: 100%; }
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
<<<<<<< HEAD

=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Filters Card */
    .filters-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .search-wrapper {
        position: relative;
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.6);
        font-size: 1rem;
    }

    .search-input {
        padding-left: 2.8rem;
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: 12px;
        height: 48px;
    }

    .search-input::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    .search-input:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.4);
        color: white;
        box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.1);
    }

    .filter-select {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: 12px;
        height: 48px;
    }

    .filter-select:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.4);
        color: white;
        box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.1);
    }

    .filter-select option {
        background: #2d3748;
        color: white;
    }

    /* Requests Grid */
    .requests-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 1.5rem;
    }

    .request-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
<<<<<<< HEAD
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
=======
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        transition: all 0.3s ease;
    }

    .request-card:hover {
        transform: translateY(-5px);
<<<<<<< HEAD
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
=======
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    }

    .request-card-header {
        padding: 1.3rem 1.5rem;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #dee2e6;
    }

    .request-number {
        font-weight: 700;
        font-size: 1.1rem;
        color: #495057;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .priority-star {
        color: #ffc107;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
<<<<<<< HEAD

        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: 0.7;
            transform: scale(1.1);
        }
=======
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.1); }
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .status-pending {
        background: linear-gradient(135deg, #fff3cd, #ffc107);
        color: #856404;
    }

    .status-approved {
        background: linear-gradient(135deg, #d4edda, #28a745);
        color: #155724;
    }

    .status-denied {
        background: linear-gradient(135deg, #f8d7da, #dc3545);
        color: #721c24;
    }

    .status-cancelled {
        background: linear-gradient(135deg, #e2e3e5, #6c757d);
        color: #383d41;
    }

    .request-card-body {
        padding: 1.5rem;
    }

    .request-date {
        font-size: 0.9rem;
        color: #6c757d;
        margin-bottom: 1.2rem;
        display: flex;
        align-items: center;
    }

    .items-title {
        font-size: 0.95rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .items-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .item-entry {
        padding: 0.8rem;
        background: #f8f9fa;
        border-radius: 10px;
        margin-bottom: 0.6rem;
        transition: all 0.2s ease;
    }

    .item-entry:hover {
        background: #e9ecef;
        transform: translateX(5px);
    }

    .item-info {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        margin-bottom: 0.4rem;
    }

    .item-icon {
        color: #e91e63;
        font-size: 0.9rem;
    }

    .item-name {
        font-weight: 600;
        color: #2d3748;
        flex: 1;
    }

    .item-quantities {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    .qty-badge {
        padding: 0.25rem 0.75rem;
        background: #6c757d;
        color: white;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .qty-badge.approved {
        background: linear-gradient(135deg, #28a745, #20c997);
    }

    .item-description {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 0.4rem;
        padding-left: 1.5rem;
        font-style: italic;
    }

<<<<<<< HEAD

    .date-info-section {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 1rem;
        border-radius: 12px;
        border-left: 4px solid #e91e63;
    }

    .date-item {
        display: flex;
        align-items: center;
        padding: 0.4rem 0;
        font-size: 0.9rem;
    }

    .date-item:not(:last-child) {
        border-bottom: 1px solid #dee2e6;
        margin-bottom: 0.4rem;
        padding-bottom: 0.6rem;
    }

    .date-item i {
        font-size: 1rem;
        min-width: 20px;
    }

    .date-label {
        font-weight: 600;
        color: #495057;
        margin-right: 0.5rem;
        min-width: 85px;
    }

    .date-value {
        color: #6c757d;
        font-weight: 500;
    }

    /* Icon Colors Based on Status */
    .date-item .text-primary {
        color: #0d6efd !important;
    }

    .date-item .text-success {
        color: #28a745 !important;
    }

    .date-item .text-info {
        color: #17a2b8 !important;
    }

    .date-item .text-danger {
        color: #dc3545 !important;
    }

    .date-item .text-secondary {
        color: #6c757d !important;
    }

    /* Responsive Design for Date Section */
    @media (max-width: 576px) {
        .date-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .date-label {
            margin-bottom: 0.2rem;
        }

        .date-value {
            padding-left: 28px;
            /* Align with icon */
        }
    }

    /* Update request-remarks to match new style */
    .request-remarks {
        margin-top: 1rem;
        padding: 0.8rem;
        background: linear-gradient(135deg, #fff3cd, #ffeeba);
        border-radius: 10px;
        border-left: 4px solid #ffc107;
        font-size: 0.9rem;
        color: #856404;
        display: flex;
        align-items: flex-start;
        flex-direction: column;
    }

    .request-remarks strong {
        display: inline-block;
        margin-bottom: 0.3rem;
    }


=======
    .request-remarks {
        margin-top: 1rem;
        padding: 0.8rem;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        border-radius: 10px;
        font-size: 0.9rem;
        color: #1565c0;
        display: flex;
        align-items: flex-start;
    }

>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    .request-card-footer {
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
    }

    .btn-action {
        width: 100%;
        padding: 0.7rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-cancel {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
    }

    .btn-cancel:hover {
        background: linear-gradient(135deg, #c82333, #bd2130);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        color: white;
    }

<<<<<<< HEAD
    /* QR Code Inline Display in Card */
    .qr-code-inline-container {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        border: 3px dashed #28a745;
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        animation: pulseGlow 3s infinite;
    }

    .qr-code-header {
        color: #155724;
        font-size: 1rem;
        margin-bottom: 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .qr-code-display {
        background: white;
        padding: 15px;
        border-radius: 12px;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 1rem;
    }

    .qr-code-display svg {
        max-width: 200px;
        height: auto;
        display: block;
    }

    .qr-code-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .qr-code-actions .btn {
        font-size: 0.85rem;
        padding: 0.4rem 1rem;
        border-radius: 50px;
    }

    @keyframes pulseGlow {

        0%,
        100% {
            box-shadow: 0 0 10px rgba(40, 167, 69, 0.3);
        }

        50% {
            box-shadow: 0 0 25px rgba(40, 167, 69, 0.6);
        }
    }

    /* Adjust QR Modal for larger view */
    .qr-code-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 15px;
        border: 3px dashed #28a745;
        min-height: 320px;
    }

    .qr-code-container svg {
        max-width: 280px;
        height: auto;
        background: white;
        padding: 10px;
        border-radius: 8px;
    }

=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    .btn-view {
        background: linear-gradient(135deg, #e91e63, #c2185b);
        color: white;
    }

    .btn-view:hover {
        background: linear-gradient(135deg, #c2185b, #ad1457);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3);
        color: white;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        backdrop-filter: blur(10px);
    }

    .empty-icon {
        font-size: 5rem;
        color: rgba(255, 255, 255, 0.3);
        margin-bottom: 1.5rem;
    }

    .empty-title {
        color: white;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .empty-text {
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.1rem;
        max-width: 500px;
        margin: 0 auto;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .requests-grid {
            grid-template-columns: 1fr;
        }

        .stat-value {
            font-size: 2rem;
        }

        .page-header {
            text-align: center;
        }

        .col-lg-6.text-lg-end {
            text-align: center !important;
        }
    }

    /* Smooth Animations */
    .request-card {
        animation: fadeInUp 0.5s ease forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
<<<<<<< HEAD

=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
<<<<<<< HEAD

=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
@endsection