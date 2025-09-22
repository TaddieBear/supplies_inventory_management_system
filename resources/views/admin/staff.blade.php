@extends('layouts.app')

@section('title', 'Staff Approval')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Staff Account Approval</h3>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table id="staffTable" class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Date Requested</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Dummy Data for Approval -->
                    <tr>
                        <td>1</td>
                        <td>Juan Dela Cruz</td>
                        <td>Teacher</td>
                        <td>juan@example.com</td>
                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                        <td>2023-10-01</td>
                        <td>
                            <button class="btn btn-sm btn-success"><i class="fa fa-check"></i> Approve</button>
                            <button class="btn btn-sm btn-danger"><i class="fa fa-times"></i> Reject</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Maria Santos</td>
                        <td>Librarian</td>
                        <td>maria@example.com</td>
                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                        <td>2023-09-25</td>
                        <td>
                            <button class="btn btn-sm btn-success"><i class="fa fa-check"></i> Approve</button>
                            <button class="btn btn-sm btn-danger"><i class="fa fa-times"></i> Reject</button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Carlos Reyes</td>
                        <td>Admin Staff</td>
                        <td>carlos@example.com</td>
                        <td><span class="badge bg-success">Approved</span></td>
                        <td>2023-08-15</td>
                        <td>
                            <button class="btn btn-sm btn-secondary" disabled><i class="fa fa-check"></i> Approved</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#staffTable').DataTable();
    });
</script>
@endsection
