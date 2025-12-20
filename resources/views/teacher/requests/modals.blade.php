{{-- View Request Modal --}}
<div class="modal fade" id="viewModal{{ $req->id }}" tabindex="-1" aria-labelledby="viewModalLabel{{ $req->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold" id="viewModalLabel{{ $req->id }}">
                    <i class="fa-solid fa-eye me-2 text-primary"></i> Request Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- Status --}}
                <div class="mb-3">
                    @include('teacher.partials.status-badge', ['status' => $req->status, 'remarks' => $req->remarks])
                </div>

                {{-- Requested Items --}}
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Item Name</th>
                                <th class="text-center">Requested Qty</th>
                                <th class="text-center">Approved Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($req->items as $item)
                                @php
                                    $itemName = $item->supply->item_name ?? $item->custom_item_name ?? 'Unknown';
                                @endphp
                                <tr>
                                    <td>{{ $itemName }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-center">
                                        @if ($req->status == 'approved')
                                            {{ $item->approved_quantity ?? '-' }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Request Date --}}
                <div class="mt-3 text-muted small">
                    <i class="fa-solid fa-calendar-day me-1"></i>
                    Requested on {{ \Carbon\Carbon::parse($req->requested_at)->format('F d, Y - h:i A') }}
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark me-1"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Cancel Request Modal --}}
<div class="modal fade" id="cancelModal{{ $req->id }}" tabindex="-1" aria-labelledby="cancelModalLabel{{ $req->id }}" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold" id="cancelModalLabel{{ $req->id }}">
                    <i class="fa-solid fa-ban me-2"></i> Cancel Request
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('teacher.my-requests.cancel', $req->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <p class="mb-2">Are you sure you want to cancel this request?</p>
                    <ul class="small text-muted mb-0">
                        @foreach ($req->items as $item)
                            <li>{{ $item->supply->item_name ?? $item->custom_item_name ?? 'Unknown' }} × {{ $item->quantity }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i>Close
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-3">
                        <i class="fa-solid fa-ban me-1"></i>Confirm Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
