{{-- COMPLETE FIXED: Admin Request Blade with Working QR Scanner --}}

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
            <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#qrScannerModal">
                <i class="fas fa-qrcode me-2"></i>Scan QR Code
            </button>
            <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#printModal">
                <i class="fas fa-print me-2"></i>Print Report
            </button>
            <form action="{{ route('admin.requests.processPriority') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sync-alt me-2"></i>Process Priority Queue
                </button>
            </form>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <ul class="nav nav-tabs mb-3" id="requestTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all-requests" type="button">
                <i class="fas fa-list me-2"></i>All Requests
                <span class="badge bg-secondary ms-2">{{ $requests->count() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="priority-tab" data-bs-toggle="tab" data-bs-target="#priority-requests" type="button">
                <i class="fas fa-star me-2"></i>Priority Queue
                <span class="badge bg-warning text-dark ms-2">{{ $priorityRequests->count() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved-requests" type="button">
                <i class="fas fa-check-circle me-2"></i>Approved (Awaiting Release)
                <span class="badge bg-success ms-2">{{ $approvedRequests->count() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="released-tab" data-bs-toggle="tab" data-bs-target="#released-requests" type="button">
                <i class="fas fa-box-open me-2"></i>Released
                <span class="badge bg-info ms-2">{{ $releasedRequests->count() }}</span>
            </button>
        </li>
    </ul>

    {{-- Tab Content --}}
    <div class="tab-content" id="requestTabsContent">

        {{-- All Requests Tab (Grouped by Teacher) --}}
        <div class="tab-pane fade show active" id="all-requests" role="tabpanel">
            {{-- Enhanced Search and Filter Section --}}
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
<<<<<<< HEAD
=======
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
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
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
<<<<<<< HEAD

                                            {{-- Items Column --}}
                                            <td>
                                                <ul class="list-unstyled mb-0">
                                                    @foreach ($req->items as $item)
                                                    <li class="mb-2">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                @if ($item->supply)
                                                                <span class="fw-semibold text-dark item-name">{{ $item->supply->item_name }}</span>
                                                                <span class="badge bg-secondary ms-2 item-quantity">× {{ $item->quantity }}</span>
                                                                @if ($req->status == 'approved' && isset($item->approved_quantity))
                                                                <span class="badge bg-success ms-1 approved-quantity">Approved: {{ $item->approved_quantity }}</span>
                                                                @endif
                                                                <div class="small text-muted mt-1">
                                                                    <i class="fas fa-box me-1"></i>Current Stock:
                                                                    <span class="{{ $item->supply->quantity >= $item->quantity ? 'text-success' : 'text-danger' }} item-stock">
                                                                        {{ $item->supply->quantity }}
                                                                    </span>
                                                                </div>
                                                                <div class="small text-muted mt-1">
                                                                    <i class="fas fa-barcode me-1"></i>SKU:
                                                                    <span class="item-sku">{{ $item->supply->sku ?? 'N/A' }}</span>
                                                                </div>
                                                                @elseif ($item->custom_item_name)
                                                                <span class="fw-semibold text-dark item-name">{{ $item->custom_item_name }}</span>
                                                                <span class="badge bg-info ms-2">Custom Item</span>
                                                                <span class="badge bg-secondary ms-2 item-quantity">× {{ $item->quantity }}</span>
                                                                @if ($req->status == 'approved' && isset($item->approved_quantity))
                                                                <span class="badge bg-success ms-1 approved-quantity">Approved: {{ $item->approved_quantity }}</span>
                                                                @endif
                                                                <span class="item-sku" style="display:none;">N/A</span>
                                                                @if ($item->custom_item_description)
                                                                <div class="small text-muted mt-1">
                                                                    <i class="fas fa-info-circle me-1"></i>{{ $item->custom_item_description }}
                                                                </div>
                                                                @endif
                                                                @else
                                                                <span class="fw-semibold text-danger item-name">
                                                                    <i class="fas fa-exclamation-triangle me-1"></i>Invalid Item (ID: {{ $item->id }})
                                                                </span>
                                                                <span class="badge bg-secondary ms-2 item-quantity">× {{ $item->quantity }}</span>
                                                                <div class="small text-danger mt-1">
                                                                    <i class="fas fa-bug me-1"></i>This item has missing data. Please contact administrator.
                                                                </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </li>
=======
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
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                                                    @endforeach
                                                </ul>
                                            </td>

<<<<<<< HEAD
                                            {{-- Status --}}
=======
                                            <td>
                                                <small
                                                    class="text-muted">{{ Str::limit($req->priority_reason ?? 'N/A', 50) }}</small>
                                            </td>
                                            <td class="text-center text-muted">
                                                {{ \Carbon\Carbon::parse($req->priority_date)->format('M d, Y') }}
                                                <div class="small">
                                                    {{ \Carbon\Carbon::parse($req->priority_date)->diffForHumans() }}</div>
                                            </td>
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                                            <td class="text-center">
                                                @if ($req->status == 'pending')
                                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm request-status">
                                                    <i class="fas fa-hourglass-half me-1"></i> Pending
                                                </span>
                                                @elseif ($req->status == 'approved')
                                                <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm request-status">
                                                    <i class="fas fa-check-circle me-1"></i> Approved
                                                </span>
                                                <!-- @if ($req->qr_token && !$req->is_released)
                                                <button class="btn btn-sm btn-info mt-2" onclick="showQRCode('{{ $req->id }}')">
                                                    <i class="fas fa-qrcode me-1"></i> Show QR
                                                </button>
                                                @endif -->
                                                @else
                                                <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm request-status">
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
                                                    <form action="{{ route('admin.requests.addToPriority', $req->id) }}" method="POST" class="d-inline priority-form">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-warning px-3" title="Add to Priority">
                                                            <i class="fas fa-star me-1"></i> Priority
                                                        </button>
                                                    </form>
                                                    @else
                                                    <form action="{{ route('admin.requests.removeFromPriority', $req->id) }}" method="POST" class="d-inline priority-form">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-warning px-3" title="Remove from Priority">
                                                            <i class="fas fa-star-half-alt me-1"></i> Remove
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
                    <div class="table-responsive">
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
                                @foreach ($priorityRequests as $req)
                                <tr class="table-priority">
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark fs-6">{{ $loop->iteration }}</span>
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
                                                    {{ $req->teacher->email ?? 'No email' }}
                                                </div>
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
                                            {{ \Carbon\Carbon::parse($req->priority_date)->diffForHumans() }}
                                        </div>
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Approved Requests (Awaiting Release) Tab --}}
        <div class="tab-pane fade" id="approved-requests" role="tabpanel">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0">
                                <i class="fas fa-check-circle me-2"></i>Approved Requests (Awaiting Release)
                                <span class="badge bg-light text-dark ms-2">{{ $approvedRequests->count() }} Requests</span>
                            </h5>
                            <small class="opacity-75">Requests approved and ready for supply release</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if ($approvedRequests->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fs-1 text-muted mb-3"></i>
                        <p class="text-muted mb-0">No approved requests awaiting release</p>
                        <small class="text-muted">Approved requests will appear here once they're ready for release</small>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Teacher</th>
                                    <th>Approved Items</th>
                                    <th class="text-center">Approved Date</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($approvedRequests as $req)
                                <tr>
                                    <td class="text-center fw-semibold">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-success bg-opacity-10 rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px;">
                                                <i class="fas fa-user text-success"></i>
                                            </div>
                                            <div>
                                                <span class="fw-semibold">{{ $req->teacher->fname }} {{ $req->teacher->lname }}</span>
                                                <div class="small text-muted">{{ $req->teacher->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <ul class="list-unstyled mb-0">
                                            @foreach ($req->items as $item)
                                            @if($item->approved_quantity > 0)
                                            <li class="mb-1">
                                                @if ($item->supply)
                                                <span class="fw-semibold">{{ $item->supply->item_name }}</span>
                                                <span class="badge bg-success ms-1">× {{ $item->approved_quantity }}</span>
                                                @elseif ($item->custom_item_name)
                                                <span class="fw-semibold">{{ $item->custom_item_name }}</span>
                                                <span class="badge bg-info ms-1">Custom</span>
                                                <span class="badge bg-success ms-1">× {{ $item->approved_quantity }}</span>
                                                @endif
                                            </li>
                                            @endif
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="text-center">
                                        @if($req->approved_at)
                                        <div class="fw-semibold">{{ $req->approved_at->format('M d, Y') }}</div>
                                        <div class="small text-muted">{{ $req->approved_at->format('h:i A') }}</div>
                                        @else
                                        <div class="text-muted">Not yet approved</div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success px-3 py-2">
                                            <i class="fas fa-clock me-1"></i>Awaiting Release
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Released Requests Tab --}}
        <div class="tab-pane fade" id="released-requests" role="tabpanel">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-box-open me-2"></i>Released Requests
                        <span class="badge bg-light text-dark ms-2">{{ $releasedRequests->count() }} Requests</span>
                    </h5>
                    <small class="opacity-75">Supplies that have been released to teachers</small>
                </div>
                <div class="card-body">
                    @if ($releasedRequests->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fs-1 text-muted mb-3"></i>
                        <p class="text-muted mb-0">No released requests yet</p>
                        <small class="text-muted">Released supplies will appear here once confirmed</small>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Teacher</th>
                                    <th>Released Items</th>
                                    <th class="text-center">Released Date</th>
                                    <th class="text-center">Released By</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($releasedRequests as $req)
                                <tr>
                                    <td class="text-center fw-semibold">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-info bg-opacity-10 rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px;">
                                                <i class="fas fa-user text-info"></i>
                                            </div>
                                            <div>
                                                <span class="fw-semibold">{{ $req->teacher->fname }} {{ $req->teacher->lname }}</span>
                                                <div class="small text-muted">{{ $req->teacher->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <ul class="list-unstyled mb-0">
                                            @foreach ($req->items as $item)
                                            @if($item->approved_quantity > 0)
                                            <li class="mb-1">
                                                @if ($item->supply)
                                                <span class="fw-semibold">{{ $item->supply->item_name }}</span>
                                                <span class="badge bg-secondary ms-1">× {{ $item->approved_quantity }}</span>
                                                @elseif ($item->custom_item_name)
                                                <span class="fw-semibold">{{ $item->custom_item_name }}</span>
                                                <span class="badge bg-info ms-1">Custom</span>
                                                <span class="badge bg-secondary ms-1">× {{ $item->approved_quantity }}</span>
                                                @endif
                                            </li>
                                            @endif
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="text-center">
                                        @if($req->released_at)
                                        <div class="fw-semibold">{{ $req->released_at->format('M d, Y') }}</div>
                                        <div class="small text-muted">{{ $req->released_at->format('h:i A') }}</div>
                                        <div class="small text-muted">{{ $req->released_at->diffForHumans() }}</div>
                                        @else
                                        <div class="text-muted">Not released</div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($req->releaser)
                                        <span class="badge bg-primary">
                                            {{ $req->releaser->fname }} {{ $req->releaser->lname }}
                                        </span>
                                        @else
                                        <span class="text-muted">Unknown</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info px-3 py-2">
                                            <i class="fas fa-check-double me-1"></i>Released
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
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

{{-- UPDATED: QR Scanner Modal with Working Implementation --}}
<div class="modal fade" id="qrScannerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg"> {{-- Changed from modal-xl to modal-lg for better fit --}}
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-qrcode me-2"></i>Scan QR Code to Confirm Release
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                {{-- Add Tabs for Camera and Manual Input --}}
                <ul class="nav nav-tabs mb-3" id="adminScanTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="admin-camera-tab" data-bs-toggle="tab" 
                                data-bs-target="#admin-camera-scan" type="button">
                            <i class="fas fa-camera me-2"></i>Camera Scan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="admin-manual-tab" data-bs-toggle="tab" 
                                data-bs-target="#admin-manual-input" type="button">
                            <i class="fas fa-keyboard me-2"></i>Manual Input
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="adminScanTabsContent">
                    {{-- Camera Scan Tab --}}
                    <div class="tab-pane fade show active" id="admin-camera-scan" role="tabpanel">
                        <div id="admin-qr-reader"></div>
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Scanning Tips:</strong> Hold the QR code 6-12 inches from the camera. Make sure there's good lighting and the QR code is clearly visible within the scanning area.
                        </div>
                    </div>

                    {{-- Manual Input Tab --}}
                    <div class="tab-pane fade" id="admin-manual-input" role="tabpanel">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            If camera scanning isn't working, you can manually enter the QR token.
                        </div>
                        <div class="mb-3">
                            <label for="adminManualToken" class="form-label fw-bold">QR Token</label>
                            <input type="text" class="form-control form-control-lg" id="adminManualToken" 
                                   placeholder="Enter QR token here">
                        </div>
                        <button class="btn btn-info btn-lg w-100" onclick="verifyAdminManualToken()">
                            <i class="fas fa-check-circle me-2"></i>Verify Token
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- QR Code Display Modal --}}
<div class="modal fade" id="qrCodeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-qrcode me-2"></i>Request QR Code
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="qrCodeDisplay"></div>
                <p class="text-muted mt-3 mb-0">Show this QR code to the admin for supply release verification</p>
                <small class="text-muted">Valid for 30 days from generation</small>
            </div>
        </div>
    </div>
</div>

<!-- dito sa baba ang script and style -->

{{-- jsPDF and autoTable --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

{{-- UPDATED: Replace jsQR with html5-qrcode --}}
<script src="https://unpkg.com/html5-qrcode"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

{{-- Add SweetAlert2 --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

    /* QR Scanner Tab Styles */
    #adminScanTabs .nav-link {
        color: #6c757d;
        font-weight: 500;
        border: none;
        border-bottom: 3px solid transparent;
        padding: 0.5rem 1rem;
    }

    #adminScanTabs .nav-link:hover {
        color: #17a2b8;
        border-color: #e9ecef;
    }

    #adminScanTabs .nav-link.active {
        color: #17a2b8;
        background: transparent;
        border-color: #17a2b8;
        font-weight: 600;
    }

    #adminManualToken {
        font-family: 'Courier New', monospace;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    /* Base QR Scanner Styles - Mobile First */
    #admin-qr-reader {
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid #17a2b8;
        width: 100%;
    }

    #admin-qr-reader video {
        border-radius: 6px;
        width: 100% !important;
    }

    #admin-qr-reader__dashboard_section {
        padding: 8px !important;
    }

    /* Hide unnecessary UI elements from html5-qrcode */
    #admin-qr-reader__dashboard_section_swaplink {
        display: none !important;
    }

    #admin-qr-reader__header_message {
        display: none !important;
    }

    /* Responsive QR Scanner Modal */
    @media (max-width: 575.98px) {
        #qrScannerModal .modal-dialog {
            margin: 0.5rem;
            max-width: calc(100% - 1rem);
        }

        #adminScanTabs .nav-link {
            padding: 0.4rem 0.6rem;
            font-size: 0.85rem;
        }

        #adminScanTabs .nav-link i {
            display: none;
        }

        #admin-camera-scan .alert {
            font-size: 0.8rem;
            padding: 0.5rem;
        }
    }

    @media (min-width: 992px) {
        #admin-qr-reader {
            border: 3px solid #17a2b8;
            border-radius: 12px;
        }

        #admin-qr-reader video {
            border-radius: 8px;
        }

        #admin-qr-reader__dashboard_section {
            padding: 10px !important;
        }

        #adminScanTabs .nav-link {
            padding: 0.75rem 1.5rem;
        }
    }
</style>

<script>
    // ========================================
    // UPDATED: QR Scanner Functions - Applied from Teacher Implementation
    // ========================================
    
    let adminHtml5QrcodeScanner = null;
    let isAdminScanning = false;

    $(document).ready(function() {
        // Setup CSRF token for all AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Verify CSRF token exists
        if (!$('meta[name="csrf-token"]').attr('content')) {
            console.error('CSRF token not found! Make sure your layout has the meta tag.');
        }
        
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

        // QR Scanner Modal Events
        $('#qrScannerModal').on('shown.bs.modal', function() {
            console.log('Admin QR Scanner Modal opened');
            // Only start scanner if on camera tab
            if ($('#admin-camera-tab').hasClass('active')) {
                startAdminQrScanner();
            }
        });

        $('#qrScannerModal').on('hidden.bs.modal', function() {
            console.log('Admin QR Scanner Modal closed');
            stopAdminQrScanner();
            $('#adminManualToken').val(''); // Clear manual input
        });

        // Handle tab changes
        $('#admin-camera-tab').on('shown.bs.tab', function() {
            console.log('Switched to camera tab');
            startAdminQrScanner();
        });

        $('#admin-manual-tab').on('shown.bs.tab', function() {
            console.log('Switched to manual tab');
            stopAdminQrScanner();
        });

        // Time period change handler for PDF modal
        $('#timePeriod').on('change', function() {
            const period = $(this).val();
            $('#customDateRange, #dailyDatePicker, #weeklyDateRange, #monthlyPicker, #annualPicker').hide();
            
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

        // Search and filter functionality
        function applyFilters() {
            const searchTerm = $('#searchTeacher').val().toLowerCase();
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

<<<<<<< HEAD
                if (searchTerm && !teacherName.includes(searchTerm) && !teacherEmail.includes(searchTerm)) {
                    $(this).hide();
                    return;
=======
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
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                }

                $(this).find('tbody tr').each(function() {
                    let visible = true;

                    if (statusFilter !== 'all') {
                        const requestStatus = $(this).find('.request-status').text().trim().toLowerCase();
                        if (!requestStatus.includes(statusFilter)) {
                            visible = false;
                        }
                    }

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

                if (teacherVisible) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }

        $('#searchTeacher').on('keyup', applyFilters);
        $('#statusFilter').on('change', applyFilters);
        $('#dateFilter').on('change', function() {
            if ($(this).val() === 'custom') {
                $('#customFilterRange').show();
            } else {
                $('#customFilterRange').hide();
                applyFilters();
            }
        });

        $('#applyDateFilter').on('click', applyFilters);

        $('#clearFilters').on('click', function() {
            $('#searchTeacher').val('');
            $('#statusFilter').val('all');
            $('#dateFilter').val('all');
            $('#customFilterRange').hide();
            $('.teacher-card').show();
            $('.teacher-card tbody tr').show();
        });

        $('#expandAllBtn').on('click', function() {
            $('.collapse').collapse('show');
        });

        $('#collapseAllBtn').on('click', function() {
            $('.collapse').collapse('hide');
        });

        $('#reportScope').on('change', function() {
            if ($(this).val() === 'individual') {
                $('#teacherSelectDiv').show();
            } else {
                $('#teacherSelectDiv').hide();
            }
        });
    });

    // ========================================
    // QR Scanner Functions - UPDATED TO MATCH TEACHER IMPLEMENTATION
    // ========================================
    
    function startAdminQrScanner() {
        if (isAdminScanning) {
            console.log('Scanner already running');
            return;
        }

        console.log('Starting admin QR scanner...');
        
        // Calculate responsive qrbox size based on viewport
        const viewportWidth = window.innerWidth;
        let qrboxSize = 250; // Default size
        
        if (viewportWidth < 480) {
            qrboxSize = 200;
        } else if (viewportWidth < 768) {
            qrboxSize = 220;
        } else {
            qrboxSize = 250;
        }
        
        const config = {
            fps: 10,
            qrbox: qrboxSize, // Use single number for square box - more compatible
            aspectRatio: 1.0,
            disableFlip: false,
            formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE],
            experimentalFeatures: {
                useBarCodeDetectorIfSupported: true
            }
        };

        adminHtml5QrcodeScanner = new Html5QrcodeScanner(
            "admin-qr-reader",
            config,
            false
        );

        adminHtml5QrcodeScanner.render(onAdminScanSuccess, onAdminScanError);
        isAdminScanning = true;
    }

    function stopAdminQrScanner() {
        console.log('Stopping admin QR scanner...');
        
        if (adminHtml5QrcodeScanner) {
            adminHtml5QrcodeScanner.clear().catch(error => {
                console.error('Error stopping scanner:', error);
            });
            adminHtml5QrcodeScanner = null;
        }
        
        isAdminScanning = false;
    }

    function onAdminScanSuccess(decodedText, decodedResult) {
        console.log('QR Code detected:', decodedText);
        
        stopAdminQrScanner();
        $('#qrScannerModal').modal('hide');

        try {
            let token;
            
            // Check if it's a full URL or just a token
            if (decodedText.includes('http')) {
                const url = new URL(decodedText);
                token = url.pathname.split('/').pop();
            } else {
                // If it's just the token
                token = decodedText;
            }
            
            console.log('Extracted token:', token);
            processAdminQRCode(token);
        } catch (error) {
            console.error('Error parsing QR code:', error);
            Swal.fire({
                icon: 'error',
                title: 'Invalid QR Code',
                text: 'The QR code format is not recognized. Please try again.',
                confirmButtonColor: '#d33'
            });
        }
    }

    function onAdminScanError(errorMessage) {
        // Only log significant errors, ignore routine scanning errors
        if (!errorMessage.includes('NotFoundException') && 
            !errorMessage.includes('No MultiFormat Readers')) {
            console.log('QR Scan error:', errorMessage);
        }
    }

    function verifyAdminManualToken() {
        const token = $('#adminManualToken').val().trim();
        
        if (!token) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Token',
                text: 'Please enter a QR token',
                confirmButtonColor: '#ffc107'
            });
            return;
        }

        $('#qrScannerModal').modal('hide');
        processAdminQRCode(token);
    }

    function processAdminQRCode(qrData) {
        console.log('Processing admin QR code:', qrData);
        
        // Get CSRF token from meta tag or hidden input
        let csrfToken = $('meta[name="csrf-token"]').attr('content');
        
        // Fallback: try to get from input field
        if (!csrfToken) {
            csrfToken = $('input[name="_token"]').val();
        }
        
        console.log('CSRF Token:', csrfToken ? 'Found' : 'Not Found');
        
        if (!csrfToken) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'CSRF token not found. Please refresh the page and try again.',
                confirmButtonColor: '#d33'
            });
            return;
        }
        
        // Show loading state
        Swal.fire({
            title: 'Processing...',
            text: 'Please wait while we verify the QR code',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: '/admin/requests/confirm-release',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                qr_token: qrData,
                _token: csrfToken
            },
            success: function(response) {
                console.log('Server response:', response);
                Swal.close();
                
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        confirmButtonColor: '#28a745'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Verification Failed',
                        text: response.message || 'Invalid QR code',
                        confirmButtonColor: '#d33'
                    });
                }
            },
            error: function(xhr) {
                console.error('AJAX error:', xhr);
                console.error('Status:', xhr.status);
                console.error('Response:', xhr.responseText);
                Swal.close();
                
                let message = 'Error processing QR code. Please try again.';
                
                if (xhr.status === 419) {
                    message = 'Session expired. Please refresh the page and try again.';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message,
                    confirmButtonColor: '#d33'
                });
            }
        });
    }

    // Show QR Code Modal (existing function)
    function showQRCode(requestId) {
        $.ajax({
            url: `/admin/requests/${requestId}/qr-code`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#qrCodeDisplay').html(response.qr_code);
                    $('#qrCodeModal').modal('show');
                } else {
                    alert(response.message || 'Failed to load QR code');
                }
            },
            error: function() {
                alert('Error loading QR code');
            }
        });
    }

    // ========================================
    // PDF Generation Functions (Keep existing)
    // ========================================
    
    function getItemName(item) {
        const supplyName = $(item).find('.item-name').first().text().trim();
        if (supplyName.includes('Invalid Item')) {
            return 'Item Data Missing';
        }
        return supplyName;
    }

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

        logo2.onload = async () => {
            // Convert images to base64
            const depedLogo = await getBase64FromUrl('{{ asset('img/depedSeal.png') }}');
            const epamnhsLogo = await getBase64FromUrl('{{ asset('img/epamnhsLogo.png') }}');
            
            // Page dimensions
            const pageWidth = doc.internal.pageSize.getWidth();
            const pageHeight = doc.internal.pageSize.getHeight();
            const centerX = pageWidth / 2;

            // ========== LOGO POSITIONING ==========
            const logoSize = 15; // Logo width and height in mm
            const logoY = 10;    // Distance from top of page in mm
            const logoInset = 65; // Distance from left/right edge
            let currentY = logoY + 5; // Starting Y position for text
            
            // Left logo (DepEd)
            doc.addImage(depedLogo, 'PNG', logoInset, logoY, logoSize, logoSize);
            
            // Right logo (EPAMNHS)
            doc.addImage(epamnhsLogo, 'PNG', pageWidth - logoInset - logoSize, logoY, logoSize, logoSize);

            // ========== TEXT CONTENT ==========
            // Header - Text (centered between logos)
            doc.setFontSize(10);
            doc.setFont('helvetica', 'normal');
            doc.text('Department of Education', centerX, currentY, { align: 'center' });
            
            currentY += 4; // Line break: 4mm space
            doc.text('Region 5', centerX, currentY, { align: 'center' });
            
            currentY += 4; // Line break: 4mm space
            doc.text('Division of Camarines Sur', centerX, currentY, { align: 'center' });

            // School Name and Address (below logos)
            currentY = logoY + logoSize + 8; // Position below logos with 8mm gap
            doc.setFontSize(14);
            doc.setFont('times', 'bold'); // Old English style approximation
            doc.text('Eusebia Paz Arroyo Memorial National High School', centerX, currentY, { align: 'center' });
            
            currentY += 5; // Line break: 5mm space
            doc.setFontSize(10);
            doc.setFont('helvetica', 'normal');
            doc.text('Buluang, Baao, Camarines Sur', centerX, currentY, { align: 'center' });
            
            currentY += 12; // Line break: 12mm space
            doc.setFontSize(11);
            doc.setFont('helvetica', 'bold');
            const title = reportScope === 'all' ?
                'Supply Request and Issue Report - All Teachers' :
                'Supply Request and Issue Report';
            doc.text(title, centerX, currentY, { align: 'center' });
            
            currentY += 5;
            doc.setFontSize(10);
            doc.setFont('helvetica', 'normal');
            doc.text(`Period: ${periodLabel}`, centerX, currentY, { align: 'center' });
            
            currentY += 4;
            doc.text(`Generated: ${new Date().toLocaleDateString()}`, centerX, currentY, { align: 'center' });

            let yPosition = currentY + 8;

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
                    const status = $(this).find('.request-status').text().trim();
                    const date = $(this).find('.request-date').text().trim();
                    
                    // Process each item as a separate row
                    $(this).find('.item-name').each(function(index) {
                        const itemName = $(this).text().trim();
                        const quantityText = $(this).closest('li').find('.item-quantity').text().trim();
                        const approvedText = $(this).closest('li').find('.approved-quantity').text().trim();
                        const sku = $(this).closest('li').find('.item-sku').text().trim() || 'N/A';
                        
                        // Extract numeric values from text (e.g., "× 5" -> "5")
                        const quantity = quantityText.replace(/[^\d]/g, '') || '-';
                        const approved = approvedText.replace(/[^\d]/g, '') || '-';

                        tableData.push([
                            rowNumber++,
                            teacherName,
                            sku,
                            itemName,
                            quantity,
                            approved,
                            status,
                            date
                        ]);
                    });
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
                ['#', 'Teacher', 'SKU', 'Item Name', 'Req Qty', 'App Qty', 'Status', 'Date']
            ],
            body: tableData,
            theme: 'grid',
            headStyles: {
                fillColor: [41, 128, 185],
                textColor: 255,
                fontStyle: 'bold',
                halign: 'center',
                fontSize: 8
            },
            styles: {
                fontSize: 8,
                cellPadding: 2
            },
            columnStyles: {
                0: {
                    halign: 'center',
                    cellWidth: 10
                },
                1: {
                    cellWidth: 30
                },
                2: {
                    cellWidth: 20,
                    halign: 'center'
                },
                3: {
                    cellWidth: 45
                },
                4: {
                    halign: 'center',
                    cellWidth: 15
                },
                5: {
                    halign: 'center',
                    cellWidth: 15
                },
                6: {
                    halign: 'center',
                    cellWidth: 22
                },
                7: {
                    halign: 'center',
                    cellWidth: 23
                }
            },
            margin: {
                left: 15,
                right: 15
            },
            tableWidth: 'auto'
        });

        const finalY = doc.lastAutoTable.finalY + 10;
        
        // 4-Column Signatory Section
        const pageWidth = doc.internal.pageSize.getWidth();
        const margin = 15;
        const tableWidth = pageWidth - (margin * 2);
        const columnWidth = tableWidth / 4;
        
        doc.setFontSize(9);
        doc.setFont(undefined, 'bold');
        
        // Column headers
        doc.text('Requested By:', margin + 2, finalY);
        doc.text('Approved By:', margin + columnWidth + 2, finalY);
        doc.text('Issued By:', margin + (columnWidth * 2) + 2, finalY);
        doc.text('Received By:', margin + (columnWidth * 3) + 2, finalY);
        
        doc.setFont(undefined, 'normal');
        doc.setFontSize(8);
        
        // Signature lines for all 4 columns
        for (let i = 0; i < 4; i++) {
            const colX = margin + (columnWidth * i);
            
            // Signature line
            doc.line(colX + 2, finalY + 12, colX + columnWidth - 2, finalY + 12);
            doc.text('(Signature over Printed Name)', colX + columnWidth / 2, finalY + 15, { align: 'center' });
            
            // Date line
            doc.line(colX + 2, finalY + 22, colX + columnWidth - 2, finalY + 22);
            doc.text('(Date)', colX + columnWidth / 2, finalY + 25, { align: 'center' });
        }
    }

    function generateIndividualTeacherReport(doc, yPosition, teacherId, startDate, endDate) {
        const teacherCard = $(`.teacher-card[data-teacher-id="${teacherId}"]`);
        const teacherName = teacherCard.find('.card-header h5').first().text().trim().replace(/\s+/g, ' ');

        doc.setFontSize(12);
        doc.setFont(undefined, 'bold');
        doc.text(`Teacher: ${teacherName}`, 14, yPosition);
        yPosition += 8;

<<<<<<< HEAD
        const tableData = [];
        let rowNumber = 1;
=======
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
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075

        teacherCard.find('tbody tr').each(function() {
            const requestDate = new Date($(this).data('request-date'));

<<<<<<< HEAD
            if (requestDate >= startDate && requestDate <= endDate) {
                const status = $(this).find('.request-status').text().trim();
                const date = $(this).find('.request-date').text().trim();
                const time = $(this).find('.request-time').text().trim();
                const dateTime = `${date}\n${time}`;
                
                // Process each item as a separate row
                $(this).find('.item-name').each(function(index) {
                    const itemName = $(this).text().trim();
                    
                    // Skip invalid items
                    if (itemName.includes('Invalid Item') || itemName === 'Item Data Missing' || !itemName) {
                        return;
                    }

                    const quantityText = $(this).closest('li').find('.item-quantity').text().trim();
                    const approvedText = $(this).closest('li').find('.approved-quantity').text().trim();
                    const stockElement = $(this).closest('li').find('.item-stock');
                    const stock = stockElement.length > 0 ? stockElement.text().trim().replace(/[^\d]/g, '') : 'N/A';
                    const sku = $(this).closest('li').find('.item-sku').text().trim() || 'N/A';
                    
                    // Extract numeric values
                    const quantity = quantityText.replace(/[^\d]/g, '') || '-';
                    const approved = approvedText.replace(/[^\d]/g, '') || '-';

                    tableData.push([
                        rowNumber++,
                        sku,
                        itemName,
                        quantity,
                        approved,
                        stock,
                        status,
                        dateTime
                    ]);
                });
=======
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
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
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
                ['#', 'SKU', 'Item Name', 'Req Qty', 'App Qty', 'Stock', 'Status', 'Date & Time']
            ],
            body: tableData,
            theme: 'grid',
            headStyles: {
                fillColor: [41, 128, 185],
                textColor: 255,
                fontStyle: 'bold',
                halign: 'center',
                fontSize: 8
            },
            styles: {
                fontSize: 8,
                cellPadding: 2
            },
            columnStyles: {
                0: {
                    halign: 'center',
                    cellWidth: 10
                },
                1: {
                    cellWidth: 20,
                    halign: 'center'
                },
                2: {
                    cellWidth: 50
                },
                3: {
                    halign: 'center',
                    cellWidth: 15
                },
                4: {
                    halign: 'center',
                    cellWidth: 15
                },
                5: {
                    halign: 'center',
                    cellWidth: 15
                },
                6: {
                    halign: 'center',
                    cellWidth: 22
                },
                7: {
                    halign: 'center',
                    cellWidth: 33
                }
            },
            margin: {
                left: 15,
                right: 15
            },
            tableWidth: 'auto'
        });


        const finalY = doc.lastAutoTable.finalY + 10;
        
        // 4-Column Signatory Section
        const pageWidth = doc.internal.pageSize.getWidth();
        const margin = 15;
        const tableWidth = pageWidth - (margin * 2);
        const columnWidth = tableWidth / 4;
        
        doc.setFontSize(9);
        doc.setFont(undefined, 'bold');
        
        // Column headers
        doc.text('Requested By:', margin + 2, finalY);
        doc.text('Approved By:', margin + columnWidth + 2, finalY);
        doc.text('Issued By:', margin + (columnWidth * 2) + 2, finalY);
        doc.text('Received By:', margin + (columnWidth * 3) + 2, finalY);
        
        doc.setFont(undefined, 'normal');
        doc.setFontSize(8);
        
        // Signature lines for all 4 columns
        for (let i = 0; i < 4; i++) {
            const colX = margin + (columnWidth * i);
            
            // Signature line
            doc.line(colX + 2, finalY + 12, colX + columnWidth - 2, finalY + 12);
            doc.text('(Signature over Printed Name)', colX + columnWidth / 2, finalY + 15, { align: 'center' });
            
            // Date line
            doc.line(colX + 2, finalY + 22, colX + columnWidth - 2, finalY + 22);
            doc.text('(Date)', colX + columnWidth / 2, finalY + 25, { align: 'center' });
        }
    }

    // Helper function to convert image URL to base64
    function getBase64FromUrl(url) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'Anonymous';
            img.onload = function() {
                const canvas = document.createElement('canvas');
                canvas.width = img.width;
                canvas.height = img.height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0);
                const dataURL = canvas.toDataURL('image/png');
                resolve(dataURL);
            };
            img.onerror = reject;
            img.src = url;
        });
    }
</script>

{{-- Request Modals - Only include once for all requests --}}
@foreach($requests as $req)
    @include('admin.partials.request-modals', ['req' => $req])
@endforeach
@endsection