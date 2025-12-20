{{-- resources/views/admin/partials/all-requests-content.blade.php --}}

{{-- Search and Filter Section --}}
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
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select" id="dateFilter">
                    <option value="all">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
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
        $groupedRequests = $requests->groupBy('teacher_id');
    @endphp

    @if ($groupedRequests->isEmpty())
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox fs-1 text-muted mb-3"></i>
                <p class="text-muted">No pending requests at this time</p>
            </div>
        </div>
    @else
        @foreach ($groupedRequests as $teacherId => $teacherRequests)
            @php
                $teacher = $teacherRequests->first()->teacher;
                $hasPriority = $teacherRequests->where('is_priority', true)->count() > 0;
            @endphp

            <div class="card shadow-lg border-0 rounded-4 mb-4 teacher-card {{ $hasPriority ? 'border-warning border-3' : '' }}"
                data-teacher-name="{{ strtolower($teacher->fname . ' ' . $teacher->lname) }}"
                data-teacher-email="{{ strtolower($teacher->email ?? '') }}" data-teacher-id="{{ $teacherId }}">

                {{-- Teacher Header --}}
                <div class="card-header bg-gradient {{ $hasPriority ? 'bg-warning text-dark' : 'bg-primary text-white' }} py-3 cursor-pointer"
                    data-bs-toggle="collapse" data-bs-target="#collapse{{ $teacherId }}" aria-expanded="true">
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
                                <i class="fas fa-clipboard-list me-1"></i>{{ $teacherRequests->count() }} Total
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Requests List --}}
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
                                        <tr class="{{ $req->is_priority ? 'table-priority' : '' }}" data-request-id="{{ $req->id }}"
                                            data-request-date="{{ \Carbon\Carbon::parse($req->requested_at)->format('Y-m-d') }}"
                                            data-teacher-id="{{ $teacherId }}">
                                            <td class="text-center fw-semibold">
                                                {{ $index + 1 }}
                                                @if ($req->is_priority)
                                                    <i class="fas fa-star text-warning ms-1" title="Priority Request"></i>
                                                @endif
                                            </td>

                                            <td>
                                                <ul class="list-unstyled mb-0">
                                                    @foreach ($req->items as $item)
                                                        <li class="mb-2">
                                                            @if ($item->supply)
                                                                <span
                                                                    class="fw-semibold text-dark item-name">{{ $item->supply->item_name }}</span>
                                                                <span class="badge bg-secondary ms-2 item-quantity">×
                                                                    {{ $item->quantity }}</span>
                                                                <div class="small text-muted mt-1">
                                                                    <i class="fas fa-box me-1"></i>Stock:
                                                                    <span
                                                                        class="item-stock {{ $item->supply->quantity >= $item->quantity ? 'text-success' : 'text-danger' }}">
                                                                        {{ $item->supply->quantity }}
                                                                    </span>
                                                                </div>
                                                                <div class="small text-muted mt-1">
                                                                    <i class="fas fa-barcode me-1"></i>SKU:
                                                                    <span class="item-sku">{{ $item->supply->sku ?? 'N/A' }}</span>
                                                                </div>
                                                            @elseif ($item->custom_item_name)
                                                                <span
                                                                    class="fw-semibold text-dark item-name">{{ $item->custom_item_name }}</span>
                                                                <span class="badge bg-info ms-2">Custom</span>
                                                                <span class="badge bg-secondary ms-2 item-quantity">×
                                                                    {{ $item->quantity }}</span>
                                                                <span class="item-sku" style="display:none;">N/A</span>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </td>

                                            <td class="text-center">
                                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">
                                                    <i class="fas fa-hourglass-half me-1"></i> Pending
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                <div class="fw-semibold text-dark">
                                                    {{ \Carbon\Carbon::parse($req->requested_at)->format('M d, Y') }}
                                                </div>
                                                <div class="small text-muted">
                                                    {{ \Carbon\Carbon::parse($req->requested_at)->format('h:i A') }}
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-sm btn-success px-3" data-bs-toggle="modal"
                                                        data-bs-target="#approveModal{{ $req->id }}">
                                                        <i class="fas fa-check me-1"></i> Approve
                                                    </button>
                                                    <button class="btn btn-sm btn-danger px-3" data-bs-toggle="modal"
                                                        data-bs-target="#denyModal{{ $req->id }}">
                                                        <i class="fas fa-times me-1"></i> Deny
                                                    </button>
                                                </div>
                                                <div class="mt-2">
                                                    @if (!$req->is_priority)
                                                        <form action="{{ route('admin.requests.addToPriority', $req->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            <button class="btn btn-sm btn-warning px-3">
                                                                <i class="fas fa-star me-1"></i> Priority
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('admin.requests.removeFromPriority', $req->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            <button class="btn btn-sm btn-outline-warning px-3">
                                                                <i class="fas fa-star-half-alt me-1"></i> Remove
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Include modals --}}
            @foreach ($teacherRequests as $req)
                @include('admin.partials.request-modals', ['req' => $req])
            @endforeach
        @endforeach
    @endif
</div>

<script>
    $(document).ready(function () {
        // Search functionality
        $('#searchTeacher').on('keyup', function () {
            const searchTerm = $(this).val().toLowerCase();

            $('.teacher-card').each(function () {
                const teacherName = $(this).data('teacher-name');
                const teacherEmail = $(this).data('teacher-email');

                if (teacherName.includes(searchTerm) || teacherEmail.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Clear filters
        $('#clearFilters').on('click', function () {
            $('#searchTeacher').val('');
            $('#statusFilter').val('all');
            $('#dateFilter').val('all');
            $('.teacher-card').show();
        });

        // Expand/Collapse all
        $('#expandAllBtn').on('click', function () {
            $('.collapse').collapse('show');
        });

        $('#collapseAllBtn').on('click', function () {
            $('.collapse').collapse('hide');
        });
    });
</script>

<style>
    .avatar {
        background-color: #eef4ff;
    }

    .border-warning.border-3 {
        border-left: 5px solid #ffc107 !important;
    }

    .table-priority {
        background-color: #fff9e6 !important;
    }
</style>