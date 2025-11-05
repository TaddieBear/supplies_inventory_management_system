@extends('layouts.teacher-app')

@section('title', 'My Requests')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold text-center text-white mb-4">
        <i class="fa-solid fa-file-lines me-2"></i> My Supply Requests
    </h4>

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">
            <table id="myRequestsTable" class="table table-hover align-middle mb-0">
                <thead class="bg-pink text-white">
                    <tr>
                        <th>#</th>
                        <th>Requested Items</th>
                        <th>Status</th>
                        <th>Date Requested</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $index => $req)
                        <tr>
                            <td class="fw-semibold text-center">{{ $index + 1 }}</td>

                            {{-- Requested Items --}}
                            <td>
                                <ul class="list-unstyled mb-0">
                                    @foreach ($req->items as $item)
                                        <li>
                                            <strong>{{ $item->supply->item_name }}</strong>
                                            <small class="text-muted">× {{ $item->quantity }}</small>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>

                            {{-- Status --}}
                            <td>
                                @switch($req->status)
                                    @case('pending')
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                            <i class="fa-solid fa-hourglass-half me-1"></i> Pending
                                        </span>
                                        @break
                                    @case('approved')
                                        <span class="badge bg-success rounded-pill px-3 py-2">
                                            <i class="fa-solid fa-circle-check me-1"></i> Approved
                                        </span>
                                        @break
                                    @case('denied')
                                        <span class="badge bg-danger rounded-pill px-3 py-2">
                                            <i class="fa-solid fa-circle-xmark me-1"></i> Denied
                                        </span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-secondary rounded-pill px-3 py-2">
                                            <i class="fa-solid fa-ban me-1"></i> Cancelled
                                        </span>
                                        @break
                                @endswitch
                            </td>

                            {{-- Date --}}
                            <td class="text-muted">
                                {{ \Carbon\Carbon::parse($req->requested_at)->format('M d, Y - h:i A') }}
                            </td>

                            {{-- Action --}}
                            <td class="text-center">
                                @if ($req->status == 'pending')
                                    <form action="{{ route('teacher.my-requests.cancel', $req->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to cancel this request?')" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            <i class="fa-solid fa-ban me-1"></i> Cancel
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" disabled>
                                        <i class="fa-solid fa-eye me-1"></i> View
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fa-solid fa-inbox fa-2x mb-2 text-pink"></i>
                                <p>No requests found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- DataTables --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#myRequestsTable').DataTable({
            responsive: true,
            pageLength: 5
        });
    });
</script>

<style>
    .bg-pink {
        background-color: #e91e63 !important;
    }
    .text-pink {
        color: #e91e63 !important;
    }
    table thead th {
        font-size: 0.85rem;
        letter-spacing: 0.05em;
    }
</style>
@endsection
