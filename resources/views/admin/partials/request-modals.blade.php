{{-- Approve Modal --}}
<div class="modal fade" id="approveModal{{ $req->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>Approve Request
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.requests.approve', $req->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        You can approve partial quantities. Enter 0 to deny specific items.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Requested by:</label>
                        <p>{{ $req->teacher->fname }} {{ $req->teacher->lname }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Approve Items:</label>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item Name</th>
                                        <th class="text-center" style="width: 150px;">Requested</th>
                                        <th class="text-center" style="width: 150px;">Available</th>
                                        <th class="text-center" style="width: 150px;">Approve Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($req->items as $item)
                                        @php
                                            // ✅ CRITICAL FIX: Determine item details safely
                                            $itemName = 'Unknown Item';
                                            $itemDescription = '';
                                            $isCustom = false;
                                            $availableStock = 0;
                                            $hasStock = false;
                                            
                                            if ($item->supply_id && $item->supply) {
                                                // Regular supply item
                                                $itemName = $item->supply->item_name;
                                                $itemDescription = $item->supply->description ?? '';
                                                $availableStock = $item->supply->quantity;
                                                $hasStock = true;
                                            } elseif (!empty($item->custom_item_name)) {
                                                // Custom item
                                                $itemName = $item->custom_item_name;
                                                $itemDescription = $item->custom_item_description ?? '';
                                                $isCustom = true;
                                            }
                                        @endphp
                                        
                                        <tr>
                                            <td>
                                                <strong>{{ $itemName }}</strong>
                                                @if ($isCustom)
                                                    <span class="badge bg-info ms-2">Custom Item</span>
                                                @endif
                                                @if ($itemDescription)
                                                    <div class="small text-muted">{{ $itemDescription }}</div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary">{{ $item->quantity }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if ($hasStock)
                                                    <span class="badge {{ $availableStock >= $item->quantity ? 'bg-success' : 'bg-danger' }}">
                                                        {{ $availableStock }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">N/A</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <input type="number" 
                                                       name="approved_quantities[{{ $item->id }}]" 
                                                       class="form-control form-control-sm text-center" 
                                                       min="0" 
                                                       max="{{ $item->quantity }}" 
                                                       value="{{ $item->quantity }}" 
                                                       required>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Remarks (Optional)</label>
                        <textarea name="remarks" class="form-control" rows="3" 
                                  placeholder="Add any notes about this approval..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>Approve Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Deny Modal --}}
<div class="modal fade" id="denyModal{{ $req->id }}" tabindex="-1">
    <div class="modal-dialog">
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
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        You are about to deny this request from {{ $req->teacher->fname }} {{ $req->teacher->lname }}
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Requested Items:</label>
                        <ul class="list-unstyled">
                            @foreach ($req->items as $item)
                                @php
                                    // ✅ CRITICAL FIX: Safely get item name
                                    $itemName = 'Unknown Item';
                                    $isCustom = false;
                                    
                                    if ($item->supply_id && $item->supply) {
                                        $itemName = $item->supply->item_name;
                                    } elseif (!empty($item->custom_item_name)) {
                                        $itemName = $item->custom_item_name;
                                        $isCustom = true;
                                    }
                                @endphp
                                
                                <li class="mb-2">
                                    <i class="fas fa-box me-2"></i>
                                    <strong>{{ $itemName }}</strong>
                                    @if ($isCustom)
                                        <span class="badge bg-info">Custom</span>
                                    @endif
                                    × {{ $item->quantity }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Reason for Denial <span class="text-danger">*</span></label>
                        <textarea name="deny_remarks" class="form-control" rows="3" required
                                  placeholder="Explain why this request is being denied..."></textarea>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="add_to_priority" value="1" id="addToPriority{{ $req->id }}">
                        <label class="form-check-label" for="addToPriority{{ $req->id }}">
                            Add to priority queue (they'll be notified when supplies are available)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-2"></i>Deny Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>