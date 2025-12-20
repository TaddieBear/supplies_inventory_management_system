{{-- resources/views/admin/partials/priority-requests-content.blade.php --}}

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
                                        <span class="fw-semibold">{{ $req->teacher->fname }} {{ $req->teacher->lname }}</span>
                                        <div class="small text-muted">{{ $req->teacher->email ?? 'No email' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0">
                                    @foreach ($req->items as $item)
                                        <li class="mb-1">
                                            @if ($item->supply)
                                                <span class="fw-semibold item-name">{{ $item->supply->item_name }}</span>
                                                <small class="text-muted item-quantity">× {{ $item->quantity }}</small>
                                                <small
                                                    class="item-stock {{ $item->supply->quantity >= $item->quantity ? 'text-success' : 'text-danger' }} d-block">
                                                    <i class="fas fa-box me-1"></i>Stock: {{ $item->supply->quantity }}
                                                    @if ($item->supply->quantity >= $item->quantity)
                                                        <i class="fas fa-check-circle ms-1"></i>
                                                    @else
                                                        <i class="fas fa-exclamation-triangle ms-1"></i>
                                                    @endif
                                                </small>
                                                <small class="text-muted d-block">
                                                    <i class="fas fa-barcode me-1"></i>SKU: <span
                                                        class="item-sku">{{ $item->supply->sku ?? 'N/A' }}</span>
                                                </small>
                                            @elseif ($item->custom_item_name)
                                                <span class="fw-semibold item-name">{{ $item->custom_item_name }}</span>
                                                <span class="badge bg-info badge-sm ms-1">Custom</span>
                                                <small class="text-muted item-quantity">× {{ $item->quantity }}</small>
                                                <span class="item-sku" style="display:none;">N/A</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                <small class="text-muted">{{ Str::limit($req->priority_reason ?? 'N/A', 50) }}</small>
                            </td>
                            <td class="text-center text-muted">
                                {{ \Carbon\Carbon::parse($req->priority_date)->format('M d, Y') }}
                                <div class="small">{{ \Carbon\Carbon::parse($req->priority_date)->diffForHumans() }}</div>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-success rounded-pill px-3 me-1 shadow-sm" data-bs-toggle="modal"
                                    data-bs-target="#approveModal{{ $req->id }}">
                                    <i class="fas fa-check me-1"></i> Approve
                                </button>
                                <form action="{{ route('admin.requests.removeFromPriority', $req->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-sm">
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

<style>
    .bg-light-warning {
        background-color: #fff3cd !important;
    }

    .table-priority {
        background-color: #fff9e6 !important;
    }

    .table-priority:hover {
        background-color: #fff3cd !important;
    }
</style>