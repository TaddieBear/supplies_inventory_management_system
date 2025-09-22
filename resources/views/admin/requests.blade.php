@extends('layouts.app')

@section('title', 'Requests')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-primary">
            <i class="fas fa-paper-plane me-2"></i>Supply Requests
        </h4>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addRequestModal">
            <i class="fas fa-plus me-1"></i> New Request
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table id="requestTable" class="table table-striped table-hover table-bordered w-100">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Requester</th>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Date Requested</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Dummy Data -->
                    <tr>
                        <td>1</td>
                        <td>Juan Dela Cruz</td>
                        <td>Bond Paper</td>
                        <td>Consumable</td>
                        <td>10</td>
                        <td><span class="badge bg-warning">Pending</span></td>
                        <td>2025-08-25</td>
                        <td>
                            <button class="btn btn-sm btn-success">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-times"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Maria Santos</td>
                        <td>Projector</td>
                        <td>Non-Consumable</td>
                        <td>1</td>
                        <td><span class="badge bg-success">Approved</span></td>
                        <td>2025-08-24</td>
                        <td>
                            <button class="btn btn-sm btn-secondary">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Carlos Reyes</td>
                        <td>Ink Cartridge</td>
                        <td>Consumable</td>
                        <td>3</td>
                        <td><span class="badge bg-danger">Rejected</span></td>
                        <td>2025-08-23</td>
                        <td>
                            <button class="btn btn-sm btn-secondary">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Request Modal -->
<div class="modal fade" id="addRequestModal" tabindex="-1" aria-labelledby="addRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addRequestModalLabel">
                        <i class="fas fa-plus me-2"></i>New Request
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="requester" class="form-label">Requester</label>
                        <input type="text" class="form-control" id="requester" placeholder="Enter name">
                    </div>
                    <div class="col-md-6">
                        <label for="item" class="form-label">Item</label>
                        <input type="text" class="form-control" id="item" placeholder="Enter item name">
                    </div>
                    <div class="col-md-6">
                        <label for="type" class="form-label">Type</label>
                        <select id="type" class="form-select">
                            <option value="Consumable">Consumable</option>
                            <option value="Non-Consumable">Non-Consumable</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" min="1" placeholder="Enter quantity">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    $(document).ready(function () {
        $('#requestTable').DataTable({
            responsive: true,
            pageLength: 5
        });
    });
</script>
@endsection
