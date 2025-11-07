@extends('layouts.app')

@section('title', 'Requests')

@section('content')
    <div class="container-fluid py-4">

        {{-- Page Title --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-paper-plane text-primary fs-4 me-2"></i>
                <h4 class="fw-bold text-primary mb-0">Supply Requests</h4>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#printModal">
                    <i class="fas fa-print me-2"></i>Print Report
                </button>
                <button class="btn btn-primary" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt me-2"></i>Process Priority Queue
                </button>
            </div>
        </div>

        {{-- Tabs Navigation --}}
        <ul class="nav nav-tabs mb-3" id="requestTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all-requests"
                    type="button">
                    <i class="fas fa-list me-2"></i>All Requests
                    <span class="badge bg-secondary ms-2">{{ $requests->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="priority-tab" data-bs-toggle="tab" data-bs-target="#priority-requests"
                    type="button">
                    <i class="fas fa-star me-2"></i>Priority Queue
                    <span class="badge bg-warning text-dark ms-2">{{ $priorityRequests->count() }}</span>
                </button>
            </li>
        </ul>

        {{-- Tab Content --}}
        <div class="tab-content" id="requestTabsContent">

            {{-- All Requests Tab (Grouped by Teacher) --}}
            <div class="tab-pane fade show active" id="all-requests" role="tabpanel">
                {{-- Search Bar --}}
                {{-- <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="searchTeacher" class="form-control border-start-0" 
                                       placeholder="Search by teacher name or email...">
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-outline-secondary btn-sm" id="expandAllBtn">
                                <i class="fas fa-expand-alt me-1"></i>Expand All
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" id="collapseAllBtn">
                                <i class="fas fa-compress-alt me-1"></i>Collapse All
                            </button>
                        </div>
                    </div>
                </div>
            </div> --}}

                {{-- Enhanced Search and Filter Section (Add this before the requestsContainer) --}}
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" id="searchTeacher" class="form-control border-start-0"
                                        placeholder="Search by teacher name or email...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select" id="statusFilter">
                                    <option value="all">All Statuses</option>
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="denied">Denied</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select" id="dateFilter">
                                    <option value="all">All Time</option>
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                    <option value="custom">Custom Range</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3" id="customFilterRange" style="display: none;">
                            <div class="col-md-5">
                                <input type="date" class="form-control" id="filterFromDate" placeholder="From Date">
                            </div>
                            <div class="col-md-5">
                                <input type="date" class="form-control" id="filterToDate" placeholder="To Date">
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary w-100" id="applyDateFilter">
                                    <i class="fas fa-filter"></i> Apply
                                </button>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12 text-end">
                                <button class="btn btn-outline-secondary btn-sm me-2" id="clearFilters">
                                    <i class="fas fa-times me-1"></i>Clear Filters
                                </button>
                                <button class="btn btn-outline-secondary btn-sm me-2" id="expandAllBtn">
                                    <i class="fas fa-expand-alt me-1"></i>Expand All
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" id="collapseAllBtn">
                                    <i class="fas fa-compress-alt me-1"></i>Collapse All
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="requestsContainer">
                    @php
                        // Group requests by teacher
                        $groupedRequests = $requests->groupBy('teacher_id');
                    @endphp

                    @foreach ($groupedRequests as $teacherId => $teacherRequests)
                        @php
                            $teacher = $teacherRequests->first()->teacher;
                            $pendingCount = $teacherRequests->where('status', 'pending')->count();
                            $approvedCount = $teacherRequests->where('status', 'approved')->count();
                            $deniedCount = $teacherRequests->where('status', 'denied')->count();
                            $hasPriority = $teacherRequests->where('is_priority', true)->count() > 0;
                        @endphp

                        <div class="card shadow-lg border-0 rounded-4 mb-4 teacher-card {{ $hasPriority ? 'border-warning border-3' : '' }}"
                            data-teacher-name="{{ strtolower($teacher->fname . ' ' . $teacher->lname) }}"
                            data-teacher-email="{{ strtolower($teacher->email ?? '') }}"
                            data-teacher-id="{{ $teacherId }}">
                            {{-- Teacher Header (Collapsible) --}}
                            <div class="card-header bg-gradient {{ $hasPriority ? 'bg-warning text-dark' : 'bg-primary text-white' }} py-3 cursor-pointer"
                                data-bs-toggle="collapse" data-bs-target="#collapse{{ $teacherId }}"
                                aria-expanded="true">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-chevron-down me-2 collapse-icon"></i>
                                        <div class="avatar rounded-circle me-3 d-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px; background-color: rgba(255,255,255,0.2);">
                                            <i class="fas fa-user fs-4"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 fw-bold">
                                                {{ $teacher->fname }} {{ $teacher->lname }}
                                                @if ($hasPriority)
                                                    <i class="fas fa-star ms-2" title="Has Priority Request"></i>
                                                @endif
                                            </h5>
                                            <small class="opacity-75">{{ $teacher->email ?? 'No email' }}</small>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 align-items-center">
                                        <span class="badge bg-light text-dark px-3 py-2">
                                            <i class="fas fa-clipboard-list me-1"></i>{{ $teacherRequests->count() }}
                                            Total
                                        </span>
                                        @if ($pendingCount > 0)
                                            <span class="badge bg-warning text-dark px-3 py-2">
                                                <i class="fas fa-hourglass-half me-1"></i>{{ $pendingCount }} Pending
                                            </span>
                                        @endif
                                        @if ($approvedCount > 0)
                                            <span class="badge bg-success px-3 py-2">
                                                <i class="fas fa-check-circle me-1"></i>{{ $approvedCount }} Approved
                                            </span>
                                        @endif
                                        @if ($deniedCount > 0)
                                            <span class="badge bg-danger px-3 py-2">
                                                <i class="fas fa-times-circle me-1"></i>{{ $deniedCount }} Denied
                                            </span>
                                        @endif
                                        <button class="btn btn-sm btn-light ms-2"
                                            onclick="event.stopPropagation(); openPrintModal('{{ $teacherId }}', '{{ $teacher->fname }} {{ $teacher->lname }}')">
                                            <i class="fas fa-print"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Requests List (Collapsible) --}}
                            <div id="collapse{{ $teacherId }}" class="collapse show">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th class="text-center" style="width: 80px;">#</th>
                                                    <th>Requested Items</th>
                                                    <th class="text-center" style="width: 150px;">Status</th>
                                                    <th class="text-center" style="width: 200px;">Date Requested</th>
                                                    <th class="text-center" style="width: 250px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($teacherRequests->sortByDesc('requested_at') as $index => $req)
                                                    <tr class="{{ $req->is_priority ? 'table-priority' : '' }}"
                                                        data-request-id="{{ $req->id }}"
                                                        data-request-date="{{ \Carbon\Carbon::parse($req->requested_at)->format('Y-m-d') }}"
                                                        data-teacher-id="{{ $teacherId }}">
                                                        <td class="text-center fw-semibold">
                                                            {{ $index + 1 }}
                                                            @if ($req->is_priority)
                                                                <i class="fas fa-star text-warning ms-1"
                                                                    title="Priority Request"></i>
                                                            @endif
                                                        </td>

                                                        {{-- Items Column (for All Requests Tab) --}}
                                                        <td>
                                                            <ul class="list-unstyled mb-0">
                                                                @foreach ($req->items as $item)
                                                                    <li class="mb-2">
                                                                        <div
                                                                            class="d-flex justify-content-between align-items-start">
                                                                            <div>
                                                                                @if ($item->supply)
                                                                                    {{-- Regular Supply Item --}}
                                                                                    <span
                                                                                        class="fw-semibold text-dark item-name">{{ $item->supply->item_name }}</span>
                                                                                    <span
                                                                                        class="badge bg-secondary ms-2 item-quantity">×
                                                                                        {{ $item->quantity }}</span>
                                                                                    @if ($req->status == 'approved' && isset($item->approved_quantity))
                                                                                        <span
                                                                                            class="badge bg-success ms-1 approved-quantity">Approved:
                                                                                            {{ $item->approved_quantity }}</span>
                                                                                    @endif
                                                                                    <div class="small text-muted mt-1">
                                                                                        <i
                                                                                            class="fas fa-box me-1"></i>Current
                                                                                        Stock:
                                                                                        <span
                                                                                            class="{{ $item->supply->quantity >= $item->quantity ? 'text-success' : 'text-danger' }} item-stock">
                                                                                            {{ $item->supply->quantity }}
                                                                                        </span>
                                                                                    </div>
                                                                                @elseif ($item->custom_item_name)
                                                                                    {{-- Custom Item with Name --}}
                                                                                    <span
                                                                                        class="fw-semibold text-dark item-name">{{ $item->custom_item_name }}</span>
                                                                                    <span class="badge bg-info ms-2">Custom
                                                                                        Item</span>
                                                                                    <span
                                                                                        class="badge bg-secondary ms-2 item-quantity">×
                                                                                        {{ $item->quantity }}</span>
                                                                                    @if ($req->status == 'approved' && isset($item->approved_quantity))
                                                                                        <span
                                                                                            class="badge bg-success ms-1 approved-quantity">Approved:
                                                                                            {{ $item->approved_quantity }}</span>
                                                                                    @endif
                                                                                    @if ($item->custom_item_description)
                                                                                        <div class="small text-muted mt-1">
                                                                                            <i
                                                                                                class="fas fa-info-circle me-1"></i>{{ $item->custom_item_description }}
                                                                                        </div>
                                                                                    @endif
                                                                                @else
                                                                                    {{-- Fallback for corrupted/incomplete data --}}
                                                                                    <span
                                                                                        class="fw-semibold text-danger item-name">
                                                                                        <i
                                                                                            class="fas fa-exclamation-triangle me-1"></i>Invalid
                                                                                        Item (ID: {{ $item->id }})
                                                                                    </span>
                                                                                    <span
                                                                                        class="badge bg-secondary ms-2 item-quantity">×
                                                                                        {{ $item->quantity }}</span>
                                                                                    <div class="small text-danger mt-1">
                                                                                        <i class="fas fa-bug me-1"></i>This
                                                                                        item has missing data. Please
                                                                                        contact administrator.
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </td>

                                                        {{-- Status --}}
                                                        <td class="text-center">
                                                            @if ($req->status == 'pending')
                                                                <span
                                                                    class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm request-status">
                                                                    <i class="fas fa-hourglass-half me-1"></i> Pending
                                                                </span>
                                                            @elseif ($req->status == 'approved')
                                                                <span
                                                                    class="badge bg-success px-3 py-2 rounded-pill shadow-sm request-status">
                                                                    <i class="fas fa-check-circle me-1"></i> Approved
                                                                </span>
                                                            @else
                                                                <span
                                                                    class="badge bg-danger px-3 py-2 rounded-pill shadow-sm request-status">
                                                                    <i class="fas fa-times-circle me-1"></i> Denied
                                                                </span>
                                                            @endif
                                                            @if ($req->remarks)
                                                                <button class="btn btn-sm btn-link p-0 ms-1"
                                                                    data-bs-toggle="tooltip" title="{{ $req->remarks }}">
                                                                    <i class="fas fa-comment-alt text-muted"></i>
                                                                </button>
                                                            @endif
                                                        </td>

                                                        {{-- Date --}}
                                                        <td class="text-center">
                                                            <div class="fw-semibold text-dark request-date">
                                                                {{ \Carbon\Carbon::parse($req->requested_at)->format('M d, Y') }}
                                                            </div>
                                                            <div class="small text-muted request-time">
                                                                {{ \Carbon\Carbon::parse($req->requested_at)->format('h:i A') }}
                                                            </div>
                                                            @if ($req->is_priority && $req->priority_date)
                                                                <div class="small text-warning mt-1">
                                                                    <i class="fas fa-star"></i> Priority:
                                                                    {{ \Carbon\Carbon::parse($req->priority_date)->format('M d') }}
                                                                </div>
                                                            @endif
                                                        </td>

                                                        {{-- Action Buttons --}}
                                                        <td class="text-center">
                                                            @if ($req->status == 'pending')
                                                                <div class="btn-group" role="group">
                                                                    <button class="btn btn-sm btn-success px-3"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#approveModal{{ $req->id }}"
                                                                        title="Approve">
                                                                        <i class="fas fa-check me-1"></i> Approve
                                                                    </button>
                                                                    <button class="btn btn-sm btn-danger px-3"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#denyModal{{ $req->id }}"
                                                                        title="Deny">
                                                                        <i class="fas fa-times me-1"></i> Deny
                                                                    </button>
                                                                </div>
                                                                <div class="mt-2">
                                                                    @if (!$req->is_priority)
                                                                        <form
                                                                            action="{{ route('admin.requests.addToPriority', $req->id) }}"
                                                                            method="POST" class="d-inline">
                                                                            @csrf
                                                                            <button class="btn btn-sm btn-warning px-3"
                                                                                title="Add to Priority">
                                                                                <i class="fas fa-star me-1"></i> Priority
                                                                            </button>
                                                                        </form>
                                                                    @else
                                                                        <form
                                                                            action="{{ route('admin.requests.removeFromPriority', $req->id) }}"
                                                                            method="POST" class="d-inline">
                                                                            @csrf
                                                                            <button
                                                                                class="btn btn-sm btn-outline-warning px-3"
                                                                                title="Remove from Priority">
                                                                                <i class="fas fa-star-half-alt me-1"></i>
                                                                                Remove
                                                                            </button>
                                                                        </form>
                                                                    @endif
                                                                </div>
                                                            @else
                                                                <span class="text-muted small">
                                                                    <i class="fas fa-check-double me-1"></i>Processed
                                                                </span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Include modals for all requests from this teacher --}}
                        @foreach ($teacherRequests as $req)
                            @include('admin.partials.request-modals', ['req' => $req])
                        @endforeach
                    @endforeach
                </div>
            </div>

            {{-- Priority Queue Tab --}}
            <div class="tab-pane fade" id="priority-requests" role="tabpanel">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-star me-2"></i>Priority Queue
                            <span class="badge bg-dark ms-2">{{ $priorityRequests->count() }} Requests</span>
                        </h5>
                        <small class="text-muted">Requests are processed in order when supplies become available</small>
                    </div>
                    <div class="card-body">
                        @if ($priorityRequests->isEmpty())
                            <div class="text-center py-5">
                                <i class="fas fa-inbox fs-1 text-muted mb-3"></i>
                                <p class="text-muted">No priority requests at this time</p>
                            </div>
                        @else
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-gradient bg-warning text-dark">
                                    <tr>
                                        <th class="text-center">Queue #</th>
                                        <th>Requester</th>
                                        <th>Requested Items</th>
                                        <th>Reason</th>
                                        <th class="text-center">Priority Since</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($priorityRequests as $index => $req)
                                        <tr class="table-priority">
                                            <td class="text-center">
                                                <span class="badge bg-warning text-dark fs-6">{{ $index + 1 }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar bg-light-warning rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="fas fa-user text-warning"></i>
                                                    </div>
                                                    <div>
                                                        <span class="fw-semibold">{{ $req->teacher->fname }}
                                                            {{ $req->teacher->lname }}</span>
                                                        <div class="small text-muted">
                                                            {{ $req->teacher->email ?? 'No email' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            {{-- PRIORITY QUEUE TAB - Items Column --}}
                                            <td>
                                                <ul class="list-unstyled mb-0">
                                                    @foreach ($req->items as $item)
                                                        <li class="mb-1">
                                                            @if ($item->supply)
                                                                {{-- Regular Supply Item --}}
                                                                <span
                                                                    class="fw-semibold">{{ $item->supply->item_name }}</span>
                                                                <small class="text-muted">× {{ $item->quantity }}</small>
                                                                <small
                                                                    class="{{ $item->supply->quantity >= $item->quantity ? 'text-success' : 'text-danger' }} d-block">
                                                                    <i class="fas fa-box me-1"></i>Stock:
                                                                    {{ $item->supply->quantity }}
                                                                    @if ($item->supply->quantity >= $item->quantity)
                                                                        <i class="fas fa-check-circle ms-1"></i>
                                                                    @else
                                                                        <i class="fas fa-exclamation-triangle ms-1"></i>
                                                                    @endif
                                                                </small>
                                                            @elseif ($item->custom_item_name)
                                                                {{-- Custom Item --}}
                                                                <span
                                                                    class="fw-semibold">{{ $item->custom_item_name }}</span>
                                                                <span class="badge bg-info badge-sm ms-1">Custom</span>
                                                                <small class="text-muted">× {{ $item->quantity }}</small>
                                                                @if ($item->custom_item_description)
                                                                    <small
                                                                        class="text-muted d-block">{{ Str::limit($item->custom_item_description, 30) }}</small>
                                                                @endif
                                                            @else
                                                                {{-- Fallback --}}
                                                                <span class="fw-semibold text-danger">
                                                                    <i class="fas fa-exclamation-triangle me-1"></i>Invalid
                                                                    Item
                                                                </span>
                                                                <small class="text-muted">× {{ $item->quantity }}</small>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </td>

                                            <td>
                                                <small
                                                    class="text-muted">{{ Str::limit($req->priority_reason ?? 'N/A', 50) }}</small>
                                            </td>
                                            <td class="text-center text-muted">
                                                {{ \Carbon\Carbon::parse($req->priority_date)->format('M d, Y') }}
                                                <div class="small">
                                                    {{ \Carbon\Carbon::parse($req->priority_date)->diffForHumans() }}</div>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-success rounded-pill px-3 me-1 shadow-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#approveModal{{ $req->id }}" title="Approve">
                                                    <i class="fas fa-check me-1"></i> Approve
                                                </button>
                                                <form action="{{ route('admin.requests.removeFromPriority', $req->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    <button
                                                        class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-sm"
                                                        title="Remove from Priority">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @include('admin.partials.request-modals', ['req' => $req])
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Enhanced Print Modal --}}
    <div class="modal fade" id="printModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-print me-2"></i>Generate Report
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Report Scope</label>
                        <select class="form-select" id="reportScope">
                            <option value="all">All Teachers' Requests</option>
                            <option value="individual">Individual Teacher</option>
                        </select>
                    </div>

                    <div class="mb-3" id="teacherSelectDiv" style="display: none;">
                        <label class="form-label fw-bold">Select Teacher</label>
                        <select class="form-select" id="teacherSelect">
                            <option value="">Choose a teacher...</option>
                            @foreach ($groupedRequests as $teacherId => $teacherRequests)
                                @php $teacher = $teacherRequests->first()->teacher; @endphp
                                <option value="{{ $teacherId }}">{{ $teacher->fname }} {{ $teacher->lname }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Time Period</label>
                        <select class="form-select" id="timePeriod">
                            <option value="custom">Custom Date Range</option>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                            <option value="annually">Annually</option>
                        </select>
                    </div>

                    {{-- Custom Date Range --}}
                    <div class="mb-3" id="customDateRange" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">From Date</label>
                                <input type="date" class="form-control" id="fromDate">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">To Date</label>
                                <input type="date" class="form-control" id="toDate">
                            </div>
                        </div>
                    </div>

                    {{-- Daily Date Picker --}}
                    <div class="mb-3" id="dailyDatePicker" style="display: none;">
                        <label class="form-label fw-bold">Select Date</label>
                        <input type="date" class="form-control" id="dailyDate">
                    </div>

                    {{-- Weekly Date Range --}}
                    <div class="mb-3" id="weeklyDateRange" style="display: none;">
                        <label class="form-label fw-bold">Select Week</label>
                        <input type="week" class="form-control" id="weekSelect">
                        <small class="text-muted mt-1 d-block">Select a week to generate report</small>
                    </div>

                    {{-- Monthly Picker --}}
                    <div class="mb-3" id="monthlyPicker" style="display: none;">
                        <label class="form-label fw-bold">Select Month</label>
                        <input type="month" class="form-control" id="monthSelect">
                    </div>

                    {{-- Annual Picker --}}
                    <div class="mb-3" id="annualPicker" style="display: none;">
                        <label class="form-label fw-bold">Select Year</label>
                        <select class="form-select" id="yearSelect">
                            <option value="">Choose a year...</option>
                            @php
                                $currentYear = date('Y');
                                for ($year = $currentYear; $year >= $currentYear - 5; $year--) {
                                    echo "<option value='{$year}'>{$year}</option>";
                                }
                            @endphp
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="generatePDF()">
                        <i class="fas fa-file-pdf me-2"></i>Generate PDF
                    </button>
                </div>
            </div>
        </div>
    </div>



    {{-- jsPDF and autoTable --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

    {{-- Custom Styling --}}
    <style>
        .table-priority {
            background-color: #fff9e6 !important;
        }

        .table-priority:hover {
            background-color: #fff3cd !important;
        }

        .avatar {
            background-color: #eef4ff;
        }

        .bg-light-warning {
            background-color: #fff3cd !important;
        }

        table thead th {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td,
        th {
            vertical-align: middle !important;
        }

        .modal-content {
            border: none;
            border-radius: 15px;
        }

        .modal-header {
            border-radius: 15px 15px 0 0;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
        }

        .nav-tabs .nav-link.active {
            color: #0d6efd;
            font-weight: 600;
        }

        .card-header {
            border-radius: 1rem 1rem 0 0 !important;
        }

        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
        }

        .border-warning.border-3 {
            border-left: 5px solid #ffc107 !important;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .collapse-icon {
            transition: transform 0.3s ease;
        }

        .collapsed .collapse-icon {
            transform: rotate(-90deg);
        }

        [data-bs-toggle="collapse"]:not(.collapsed) .collapse-icon {
            transform: rotate(0deg);
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        function getItemName(item) {
            // Try to get supply item name first
            const supplyName = $(item).find('.item-name').first().text().trim();

            // If it's an invalid item, skip it or use a placeholder
            if (supplyName.includes('Invalid Item')) {
                return 'Item Data Missing';
            }

            return supplyName;
        }
        $(document).ready(function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Set default dates
            const today = new Date().toISOString().split('T')[0];
            $('#dailyDate').val(today);
            $('#fromDate').val(today);
            $('#toDate').val(today);
            $('#filterFromDate').val(today);
            $('#filterToDate').val(today);

            // Time period change handler for PDF modal
            $('#timePeriod').on('change', function() {
                const period = $(this).val();

                // Hide all date selectors
                $('#customDateRange, #dailyDatePicker, #weeklyDateRange, #monthlyPicker, #annualPicker')
                    .hide();

                // Show appropriate selector
                switch (period) {
                    case 'custom':
                        $('#customDateRange').show();
                        break;
                    case 'daily':
                        $('#dailyDatePicker').show();
                        break;
                    case 'weekly':
                        $('#weeklyDateRange').show();
                        break;
                    case 'monthly':
                        $('#monthlyPicker').show();
                        break;
                    case 'annually':
                        $('#annualPicker').show();
                        break;
                }
            });

            // Search functionality
            function applyFilters() {
                const searchTerm = $('#searchTeacher').val().toLowerCase();
                const statusFilter = $('#statusFilter').val();
                const dateFilter = $('#dateFilter').val();
                let filterFromDate, filterToDate;

                // Get date range based on filter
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
                    case 'custom':
                        filterFromDate = $('#filterFromDate').val() ? new Date($('#filterFromDate').val()) : null;
                        filterToDate = $('#filterToDate').val() ? new Date($('#filterToDate').val()) : null;
                        break;
                    default:
                        filterFromDate = null;
                        filterToDate = null;
                }

                $('.teacher-card').each(function() {
                    const teacherName = $(this).data('teacher-name');
                    const teacherEmail = $(this).data('teacher-email');
                    let teacherVisible = false;

                    // Search filter
                    if (searchTerm && !teacherName.includes(searchTerm) && !teacherEmail.includes(
                            searchTerm)) {
                        $(this).hide();
                        return;
                    }

                    // Filter requests within this teacher card
                    $(this).find('tbody tr').each(function() {
                        let visible = true;

                        // Status filter
                        if (statusFilter !== 'all') {
                            const requestStatus = $(this).find('.request-status').text().trim()
                                .toLowerCase();
                            if (!requestStatus.includes(statusFilter)) {
                                visible = false;
                            }
                        }

                        // Date filter
                        if (dateFilter !== 'all' && filterFromDate && filterToDate) {
                            const requestDate = new Date($(this).data('request-date'));
                            if (requestDate < filterFromDate || requestDate > filterToDate) {
                                visible = false;
                            }
                        }

                        if (visible) {
                            $(this).show();
                            teacherVisible = true;
                        } else {
                            $(this).hide();
                        }
                    });

                    // Show/hide teacher card based on visible requests
                    if (teacherVisible) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }

            // Search input
            $('#searchTeacher').on('keyup', applyFilters);

            // Status filter
            $('#statusFilter').on('change', applyFilters);

            // Date filter
            $('#dateFilter').on('change', function() {
                if ($(this).val() === 'custom') {
                    $('#customFilterRange').show();
                } else {
                    $('#customFilterRange').hide();
                    applyFilters();
                }
            });

            // Apply custom date filter
            $('#applyDateFilter').on('click', applyFilters);

            // Clear filters
            $('#clearFilters').on('click', function() {
                $('#searchTeacher').val('');
                $('#statusFilter').val('all');
                $('#dateFilter').val('all');
                $('#customFilterRange').hide();
                $('.teacher-card').show();
                $('.teacher-card tbody tr').show();
            });

            // Expand all
            $('#expandAllBtn').on('click', function() {
                $('.collapse').collapse('show');
            });

            // Collapse all
            $('#collapseAllBtn').on('click', function() {
                $('.collapse').collapse('hide');
            });

            // Report scope change
            $('#reportScope').on('change', function() {
                if ($(this).val() === 'individual') {
                    $('#teacherSelectDiv').show();
                } else {
                    $('#teacherSelectDiv').hide();
                }
            });
        });

        function openPrintModal(teacherId, teacherName) {
            $('#reportScope').val('individual');
            $('#teacherSelect').val(teacherId);
            $('#teacherSelectDiv').show();
            $('#printModal').modal('show');
        }

        function generatePDF() {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF('p', 'mm', 'a4');

            const reportScope = $('#reportScope').val();
            const timePeriod = $('#timePeriod').val();
            const teacherId = $('#teacherSelect').val();

            if (reportScope === 'individual' && !teacherId) {
                alert('Please select a teacher');
                return;
            }

            // --- Date Range & Labels ---
            let startDate, endDate, periodLabel;

            switch (timePeriod) {
                case 'custom':
                    const fromDate = $('#fromDate').val();
                    const toDate = $('#toDate').val();
                    if (!fromDate || !toDate) {
                        alert('Please select both from and to dates');
                        return;
                    }
                    startDate = new Date(fromDate);
                    endDate = new Date(toDate);
                    periodLabel = `${startDate.toLocaleDateString()} - ${endDate.toLocaleDateString()}`;
                    break;

                case 'daily':
                    const dailyDate = $('#dailyDate').val();
                    if (!dailyDate) {
                        alert('Please select a date');
                        return;
                    }
                    startDate = new Date(dailyDate);
                    startDate.setHours(0, 0, 0, 0);
                    endDate = new Date(dailyDate);
                    endDate.setHours(23, 59, 59, 999);
                    periodLabel = `Daily - ${startDate.toLocaleDateString()}`;
                    break;

                case 'weekly':
                    const weekValue = $('#weekSelect').val();
                    if (!weekValue) {
                        alert('Please select a week');
                        return;
                    }
                    const [year, week] = weekValue.split('-W');
                    startDate = getDateOfISOWeek(week, year);
                    endDate = new Date(startDate);
                    endDate.setDate(endDate.getDate() + 6);
                    periodLabel = `Weekly - ${startDate.toLocaleDateString()} to ${endDate.toLocaleDateString()}`;
                    break;

                case 'monthly':
                    const monthValue = $('#monthSelect').val();
                    if (!monthValue) {
                        alert('Please select a month');
                        return;
                    }
                    const [mYear, month] = monthValue.split('-');
                    startDate = new Date(mYear, month - 1, 1);
                    endDate = new Date(mYear, month, 0);
                    periodLabel = `Monthly - ${startDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}`;
                    break;

                case 'annually':
                    const yearValue = $('#yearSelect').val();
                    if (!yearValue) {
                        alert('Please select a year');
                        return;
                    }
                    startDate = new Date(yearValue, 0, 1);
                    endDate = new Date(yearValue, 11, 31);
                    periodLabel = `Annually - ${yearValue}`;
                    break;
            }

            // --- Load Logos ---
            const logo1 = new Image();
            const logo2 = new Image();

            logo1.src = "{{ asset('img/depedSeal.png') }}";
            logo2.src = "{{ asset('img/epamnhsLogo.png') }}";

            logo2.onload = () => {
                // Once logos are loaded, continue PDF generation
                const pageWidth = doc.internal.pageSize.getWidth();

                // Add logos
                doc.addImage(logo1, 'PNG', 15, 10, 20, 20); // left logo
                doc.addImage(logo2, 'PNG', pageWidth - 35, 10, 20, 20); // right logo

                // Header text
                doc.setFontSize(10);
                doc.text('EUSEBIA PAZ ARROYO MEMORIAL', pageWidth / 2, 15, {
                    align: 'center'
                });
                doc.text('NATIONAL HIGH SCHOOL', pageWidth / 2, 21, {
                    align: 'center'
                });

                // Title section
                doc.setFontSize(14);
                doc.setFont(undefined, 'bold');
                const title = reportScope === 'all' ?
                    'Supply Requests Report - All Teachers' :
                    'Supply Requests Report';
                doc.text(title, pageWidth / 2, 35, {
                    align: 'center'
                });

                doc.setFontSize(10);
                doc.setFont(undefined, 'normal');
                doc.text(`Period: ${periodLabel}`, pageWidth / 2, 41, {
                    align: 'center'
                });
                doc.text(`Generated: ${new Date().toLocaleDateString()}`, pageWidth / 2, 46, {
                    align: 'center'
                });

                let yPosition = 55;

                // --- Generate Report Content ---
                if (reportScope === 'all') {
                    generateAllTeachersReport(doc, yPosition, startDate, endDate);
                } else {
                    generateIndividualTeacherReport(doc, yPosition, teacherId, startDate, endDate);
                }

                // Open PDF in a new tab
                window.open(doc.output('bloburl'), '_blank');
                $('#printModal').modal('hide');
            };
        }


        function getDateOfISOWeek(w, y) {
            const simple = new Date(y, 0, 1 + (w - 1) * 7);
            const dow = simple.getDay();
            const ISOweekStart = simple;
            if (dow <= 4)
                ISOweekStart.setDate(simple.getDate() - simple.getDay() + 1);
            else
                ISOweekStart.setDate(simple.getDate() + 8 - simple.getDay());
            return ISOweekStart;
        }

        function generateAllTeachersReport(doc, yPosition, startDate, endDate) {
            const tableData = [];
            let rowNumber = 1;

            $('.teacher-card').each(function() {
                const teacherName = $(this).find('.card-header h5').first().text().trim().replace(/\s+/g, ' ');

                $(this).find('tbody tr').each(function() {
                    const requestDate = new Date($(this).data('request-date'));

                    if (requestDate >= startDate && requestDate <= endDate) {
                        const items = [];
                        $(this).find('.item-name').each(function(index) {
                            const itemName = $(this).text().trim();
                            const quantity = $(this).closest('li').find('.item-quantity').text()
                                .trim();
                            const approved = $(this).closest('li').find('.approved-quantity').text()
                                .trim();

                            items.push(`${itemName} ${quantity}${approved ? ' ' + approved : ''}`);
                        });

                        const status = $(this).find('.request-status').text().trim();
                        const date = $(this).find('.request-date').text().trim();

                        tableData.push([
                            rowNumber++,
                            teacherName,
                            items.join('\n'),
                            status,
                            date,
                            ''
                        ]);
                    }
                });
            });

            if (tableData.length === 0) {
                doc.setFontSize(10);
                doc.text('No requests found for the selected period.', 105, yPosition, {
                    align: 'center'
                });
                return;
            }

            doc.autoTable({
                startY: yPosition,
                head: [
                    ['#', 'Teacher', 'Items', 'Status', 'Date', 'Signatory']
                ],
                body: tableData,
                theme: 'grid',
                headStyles: {
                    fillColor: [41, 128, 185],
                    textColor: 255,
                    fontStyle: 'bold',
                    halign: 'center'
                },
                styles: {
                    fontSize: 8,
                    cellPadding: 3
                },
                columnStyles: {
                    0: {
                        halign: 'center',
                        cellWidth: 12
                    },
                    1: {
                        cellWidth: 35
                    },
                    2: {
                        cellWidth: 60
                    },
                    3: {
                        halign: 'center',
                        cellWidth: 25
                    },
                    4: {
                        halign: 'center',
                        cellWidth: 28
                    },
                    5: {
                        cellWidth: 30
                    }
                },
                margin: {
                    left: 10,
                    right: 10
                }
            });

            const finalY = doc.lastAutoTable.finalY + 15;
            doc.setFontSize(10);
            doc.text('Custodian: _________________________________', 14, finalY);
        }

        function generateIndividualTeacherReport(doc, yPosition, teacherId, startDate, endDate) {
            const teacherCard = $(`.teacher-card[data-teacher-id="${teacherId}"]`);
            const teacherName = teacherCard.find('.card-header h5').first().text().trim().replace(/\s+/g, ' ');

            doc.setFontSize(12);
            doc.setFont(undefined, 'bold');
            doc.text(`Teacher: ${teacherName}`, 14, yPosition);
            yPosition += 8;

            const tableData = [];
            let rowNumber = 1;

            teacherCard.find('tbody tr').each(function() {
                const requestDate = new Date($(this).data('request-date'));

                if (requestDate >= startDate && requestDate <= endDate) {
                    const items = [];
                    $(this).find('.item-name').each(function(index) {
                        const itemName = getItemName(this); // Use the helper function

                        // Skip invalid items in PDF
                        if (itemName === 'Item Data Missing') {
                            return;
                        }

                        const quantity = $(this).closest('li').find('.item-quantity').text().trim();
                        const approved = $(this).closest('li').find('.approved-quantity').text().trim();
                        const stockElement = $(this).closest('li').find('.item-stock');
                        const stock = stockElement.length > 0 ? stockElement.text().trim() : 'N/A';

                        items.push(
                            `${itemName} ${quantity}${approved ? ' ' + approved : ''} (Stock: ${stock})`
                        );
                    });

                    // Only add row if there are valid items
                    if (items.length > 0) {
                        const status = $(this).find('.request-status').text().trim();
                        const date = $(this).find('.request-date').text().trim();
                        const time = $(this).find('.request-time').text().trim();

                        tableData.push([
                            rowNumber++,
                            items.join('\n'),
                            status,
                            `${date}\n${time}`
                        ]);
                    }
                }
            });

            if (tableData.length === 0) {
                doc.setFontSize(10);
                doc.setFont(undefined, 'normal');
                doc.text('No valid requests found for the selected period.', 14, yPosition);
                return;
            }

            doc.autoTable({
                startY: yPosition,
                head: [
                    ['#', 'Requested Items', 'Status', 'Date & Time']
                ],
                body: tableData,
                theme: 'grid',
                headStyles: {
                    fillColor: [41, 128, 185],
                    textColor: 255,
                    fontStyle: 'bold',
                    halign: 'center'
                },
                styles: {
                    fontSize: 9,
                    cellPadding: 4
                },
                columnStyles: {
                    0: {
                        halign: 'center',
                        cellWidth: 12
                    },
                    1: {
                        cellWidth: 110
                    },
                    2: {
                        halign: 'center',
                        cellWidth: 30
                    },
                    3: {
                        halign: 'center',
                        cellWidth: 38
                    }
                },
                margin: {
                    left: 10,
                    right: 10
                }
            });

            const finalY = doc.lastAutoTable.finalY + 15;
            doc.setFontSize(10);
            doc.text('Custodian: _________________________________', 14, finalY);
        }
    </script>
@endsection
