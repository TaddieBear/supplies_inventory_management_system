@extends('layouts.teacher-app')

@section('title', 'My Requests')

@section('content')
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
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Filter function
        function applyFilters() {
            const searchTerm = $('#searchRequests').val().toLowerCase();
            const statusFilter = $('#statusFilter').val();
            const dateFilter = $('#dateFilter').val();
            
            let filterFromDate, filterToDate;
            const today = new Date();
            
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
                
                // Search filter
                if (searchTerm) {
                    const items = $(this).data('items');
                    if (!items.includes(searchTerm)) {
                        visible = false;
                    }
                }
                
                // Status filter
                if (statusFilter !== 'all') {
                    const status = $(this).data('status');
                    if (status !== statusFilter) {
                        visible = false;
                    }
                }
                
                // Date filter
                if (dateFilter !== 'all' && filterFromDate && filterToDate) {
                    const requestDate = new Date($(this).data('date'));
                    if (requestDate < filterFromDate || requestDate > filterToDate) {
                        visible = false;
                    }
                }
                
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
        box-shadow: 0 10px 25px rgba(0,0,0,0.2) !important;
    }

    /* Enhanced Stat Cards */
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 1.8rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        opacity: 0;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }

    .stat-pending::before { background: linear-gradient(90deg, #ffc107, #ff9800); }
    .stat-approved::before { background: linear-gradient(90deg, #28a745, #20c997); }
    .stat-denied::before { background: linear-gradient(90deg, #dc3545, #c82333); }
    .stat-cancelled::before { background: linear-gradient(90deg, #6c757d, #5a6268); }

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

    .stat-pending .stat-icon { background: linear-gradient(135deg, #fff3cd, #ffc107); color: #856404; }
    .stat-approved .stat-icon { background: linear-gradient(135deg, #d4edda, #28a745); color: #155724; }
    .stat-denied .stat-icon { background: linear-gradient(135deg, #f8d7da, #dc3545); color: #721c24; }
    .stat-cancelled .stat-icon { background: linear-gradient(135deg, #e2e3e5, #6c757d); color: #383d41; }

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

    .stat-pending .progress-bar { background: linear-gradient(90deg, #ffc107, #ff9800); }
    .stat-approved .progress-bar { background: linear-gradient(90deg, #28a745, #20c997); }
    .stat-denied .progress-bar { background: linear-gradient(90deg, #dc3545, #c82333); }
    .stat-cancelled .progress-bar { background: linear-gradient(90deg, #6c757d, #5a6268); }

    @keyframes loadProgress {
        to { width: 100%; }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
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
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .request-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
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
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.1); }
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
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection