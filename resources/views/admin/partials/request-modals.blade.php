{{-- Approve Modal --}}
@if ($req->status == 'pending')
<div class="modal fade" id="approveModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>Approve Request
                    @if($req->is_priority)
                        <span class="badge bg-warning text-dark ms-2">
                            <i class="fas fa-star me-1"></i>Priority
                        </span>
                    @endif
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.requests.approve', $req->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Requester:</strong> {{ $req->teacher->fname }} {{ $req->teacher->lname }}
                        @if($req->is_priority)
                            <br><small class="text-muted">Priority Reason: {{ $req->priority_reason }}</small>
                        @endif
                    </div>

                    <p class="text-muted mb-3">Adjust quantities to approve for each item:</p>
                    
                    @foreach ($req->items as $item)
                        <div class="mb-3 p-3 bg-light rounded border">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold mb-1">
                                        {{ $item->supply->item_name }}
                                    </label>
                                    <div class="d-flex gap-3 text-sm">
                                        <small class="text-muted">
                                            <i class="fas fa-shopping-cart me-1"></i>Requested: {{ $item->quantity }}
                                        </small>
                                        <small class="{{ $item->supply->quantity >= $item->quantity ? 'text-success' : 'text-danger' }}">
                                            <i class="fas fa-box me-1"></i>Available: {{ $item->supply->quantity }}
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">Approve Quantity</label>
                                    <input type="number" 
                                           name="approved_quantities[{{ $item->id }}]" 
                                           class="form-control form-control-lg" 
                                           value="{{ min($item->quantity, $item->supply->quantity) }}" 
                                           min="0" 
                                           max="{{ min($item->quantity, $item->supply->quantity) }}" 
                                           required>
                                </div>
                            </div>
                            @if($item->supply->quantity < $item->quantity)
                                <div class="alert alert-warning mt-2 mb-0 py-2">
                                    <small>
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Insufficient stock. Consider partial approval or add to priority queue.
                                    </small>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <div class="mb-3 mt-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-comment me-2"></i>Remarks (Optional)
                        </label>
                        <textarea name="remarks" 
                                  class="form-control" 
                                  rows="3" 
                                  placeholder="Add any notes or reasons for approval/partial approval..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-1"></i>Approve Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Deny Modal --}}
<div class="modal fade" id="denyModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i>Deny Request
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.requests.deny', $req->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Requester:</strong> {{ $req->teacher->fname }} {{ $req->teacher->lname }}
                    </div>

                    <p class="text-muted mb-3">Please provide a reason for denying this request:</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Reason for Denial <span class="text-danger">*</span>
                        </label>
                        <textarea name="deny_remarks" 
                                  class="form-control" 
                                  rows="4" 
                                  placeholder="Explain why this request is being denied..." 
                                  required></textarea>
                    </div>

                    <div class="form-check form-switch mb-3 p-3 bg-light rounded">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="add_to_priority" 
                               id="addToPriority{{ $req->id }}" 
                               value="1">
                        <label class="form-check-label fw-semibold" for="addToPriority{{ $req->id }}">
                            <i class="fas fa-star text-warning me-2"></i>Add to Priority Queue
                            <small class="d-block text-muted mt-1">
                                Keep request as pending and prioritize when supplies are available
                            </small>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-1"></i>Confirm
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif