@extends('layouts.app')

@section('title', 'Staff Management')

@section('content')
    <div class="container-fluid py-4">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary mb-0">
                <i class="fas fa-users-cog me-2"></i> Staff Account Management
            </h4>
        </div>

        {{-- Tabs Navigation --}}
        <ul class="nav nav-tabs mb-3" id="staffTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="active-tab" data-bs-toggle="tab" data-bs-target="#active-staff" 
                    type="button" role="tab">
                    <i class="fas fa-users me-1"></i> Active Staff
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="disabled-tab" data-bs-toggle="tab" data-bs-target="#disabled-staff" 
                    type="button" role="tab">
                    <i class="fas fa-user-slash me-1"></i> Disabled Staff
                </button>
            </li>
        </ul>

        {{-- Success/Error Alerts --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-exclamation-triangle me-2"></i>Validation Error!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Tab Content --}}
        <div class="tab-content" id="staffTabContent">
            {{-- Active Staff Tab --}}
            <div class="tab-pane fade show active" id="active-staff" role="tabpanel">
                {{-- Filter & Add User Button Row --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <form method="GET" action="{{ route('admin.staff.index') }}" class="d-flex align-items-center gap-3">
                        <label class="fw-semibold me-2">Filter by Role:</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="teacher" id="filterTeacher"
                                {{ in_array('teacher', $roles ?? ['teacher', 'admin']) ? 'checked' : '' }}>
                            <label class="form-check-label" for="filterTeacher">Teacher</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="admin" id="filterAdmin"
                                {{ in_array('admin', $roles ?? ['teacher', 'admin']) ? 'checked' : '' }}>
                            <label class="form-check-label" for="filterAdmin">Admin</label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill">Apply</button>
                    </form>

                    <button class="btn btn-primary shadow-sm" type="button" data-bs-toggle="modal" data-bs-target="#userModal">
                        <i class="fas fa-user-plus me-1"></i> Add User
                    </button>
                </div>

                {{-- Active Staff Table --}}
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body">
                        <table id="activeStaffTable" class="table table-hover align-middle mb-0">
                            <thead class="bg-gradient bg-primary text-white">
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Full Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Date Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($staff->where('status', '!=', 'disabled') as $index => $user)
                                    <tr>
                                        <td class="text-center fw-semibold">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar bg-light-primary rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="fas fa-user text-primary"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold">{{ $user->fname }} {{ $user->lname }}</span>
                                                    <div class="small text-muted">{{ ucfirst($user->user_type) }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td class="text-center">
                                            @if ($user->status === 'pending')
                                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">
                                                    <i class="fas fa-hourglass-half me-1"></i> Pending
                                                </span>
                                            @elseif ($user->status === 'approved')
                                                <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">
                                                    <i class="fas fa-check-circle me-1"></i> Approved
                                                </span>
                                            @elseif ($user->status === 'banned')
                                                <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm">
                                                    <i class="fas fa-ban me-1"></i> Banned
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center text-muted">
                                            {{ \Carbon\Carbon::parse($user->created_at)->format('M d, Y - h:i A') }}
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm editUserBtn"
                                                data-id="{{ $user->id }}" 
                                                data-fname="{{ $user->fname }}"
                                                data-lname="{{ $user->lname }}" 
                                                data-username="{{ $user->username }}"
                                                data-email="{{ $user->email }}" 
                                                data-role="{{ $user->user_type }}"
                                                data-status="{{ $user->status }}" 
                                                type="button">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </button>

                                            {{-- Disable Button (Only for non-admin users) --}}
                                            @if($user->user_type !== 'admin')
                                                <form action="{{ route('admin.staff.disable', $user->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-warning rounded-pill px-3 shadow-sm"
                                                        onclick="return confirm('Are you sure you want to disable this staff account?')">
                                                        <i class="fas fa-user-slash me-1"></i> Disable
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Disabled Staff Tab --}}
            <div class="tab-pane fade" id="disabled-staff" role="tabpanel">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body">
                        <table id="disabledStaffTable" class="table table-hover align-middle mb-0">
                            <thead class="bg-gradient bg-secondary text-white">
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Full Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Disabled Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($staff->where('status', 'disabled') as $index => $user)
                                    <tr>
                                        <td class="text-center fw-semibold">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar bg-light-secondary rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="fas fa-user-slash text-secondary"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold text-muted">{{ $user->fname }} {{ $user->lname }}</span>
                                                    <div class="small text-muted">{{ ucfirst($user->user_type) }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted">{{ $user->username }}</td>
                                        <td class="text-muted">{{ $user->email }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary px-3 py-2 rounded-pill">
                                                {{ ucfirst($user->user_type) }}
                                            </span>
                                        </td>
                                        <td class="text-center text-muted">
                                            {{ \Carbon\Carbon::parse($user->updated_at)->format('M d, Y - h:i A') }}
                                        </td>
                                        <td class="text-center">
                                            {{-- Enable Button --}}
                                            <form action="{{ route('admin.staff.enable', $user->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3 shadow-sm"
                                                    onclick="return confirm('Are you sure you want to enable this staff account?')">
                                                    <i class="fas fa-user-check me-1"></i> Enable
                                                </button>
                                            </form>

                                            {{-- Delete Button (Permanent) --}}
                                            <form action="{{ route('admin.staff.destroy', $user->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-sm"
                                                    onclick="return confirm('Are you sure you want to PERMANENTLY delete this account? This action cannot be undone!')">
                                                    <i class="fa fa-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Add/Edit User Modal --}}
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="userForm" method="POST">
                    @csrf
                    <input type="hidden" id="methodField" name="_method" value="POST">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="userModalLabel">
                            <i class="fas fa-user-plus me-2"></i>
                            <span id="modalTitle">Add New User</span>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        {{-- First Name --}}
                        <div class="mb-3">
                            <label for="fname" class="form-label fw-bold">
                                <i class="fas fa-user me-1"></i>First Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('fname') is-invalid @enderror" id="fname" name="fname" value="{{ old('fname') }}" required>
                            @error('fname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Last Name --}}
                        <div class="mb-3">
                            <label for="lname" class="form-label fw-bold">
                                <i class="fas fa-user me-1"></i>Last Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('lname') is-invalid @enderror" id="lname" name="lname" value="{{ old('lname') }}" required>
                            @error('lname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Username --}}
                        <div class="mb-3">
                            <label for="username" class="form-label fw-bold">
                                <i class="fas fa-at me-1"></i>Username <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Must be unique</small>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
<<<<<<< HEAD
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-1"></i>Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required 
                                pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" 
                                title="Please enter a valid email address (e.g., example@domain.com)">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Must be unique and valid format</small>
=======
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                            <small class="text-muted" id="emailHelpText" style="display: none;">
                                <i class="fas fa-info-circle me-1"></i>Login credentials will be sent to this email.
                            </small>
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                        </div>

                        {{-- Role --}}
                        <div class="mb-3">
                            <label for="user_type" class="form-label fw-bold">
                                <i class="fas fa-user-tag me-1"></i>Role <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="user_type" name="user_type" required>
                                <option value="">Select Role</option>
                                <option value="teacher">Teacher</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
<<<<<<< HEAD

                        {{-- Status (Only shown when editing) --}}
                        <div class="mb-3" id="statusField" style="display: none;">
                            <label for="status" class="form-label fw-bold">
                                <i class="fas fa-toggle-on me-1"></i>Status
                            </label>
                            <select class="form-select" id="status" name="status">
=======
                        
                        {{-- Password Info Alert (Only shown when adding) --}}
                        <div class="alert alert-info" id="passwordInfoAlert" style="display: none;">
                            <i class="fas fa-key me-2"></i>
                            <small>A default password (<strong>epamnhs2025</strong>) will be generated and sent to the user's email.</small>
                        </div>

                        {{-- Status Field (Only shown when editing) --}}
                        <div class="mb-3" id="statusWrapper" style="display: none;">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="pending">Pending</option>
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                                <option value="approved">Approved</option>
                                <option value="pending">Pending</option>
                                <option value="banned">Banned</option>
                            </select>
                        </div>

<<<<<<< HEAD
                        {{-- Password (Only shown when editing) --}}
                        <div class="mb-3" id="passwordField" style="display: none;">
                            <label for="password" class="form-label fw-bold">
                                <i class="fas fa-lock me-1"></i>New Password
                            </label>
                            <input type="password" class="form-control" id="password" name="password" minlength="6">
                            <small class="text-muted">Leave blank to keep current password</small>
                        </div>

                        <div class="mb-3" id="passwordConfirmField" style="display: none;">
                            <label for="password_confirmation" class="form-label fw-bold">
                                <i class="fas fa-lock me-1"></i>Confirm Password
                            </label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="6">
                        </div>

                        {{-- Info alert for new users --}}
                        <div class="alert alert-info" id="passwordInfo">
                            <i class="fas fa-info-circle me-2"></i>
                            <small>Default password <strong>"epamnhs2025"</strong> will be automatically assigned and sent via email.</small>
                        </div>
=======
                        {{-- Password Fields (Only shown when editing) --}}
                        <div class="mb-3" id="passwordWrapper" style="display: none;">
                            <label for="password" class="form-label">New Password (Optional)</label>
                            <input type="password" name="password" id="password" class="form-control">
                            <small class="text-muted">Leave blank to keep current password</small>
                        </div>
                        <div class="mb-3" id="passwordConfirmationWrapper" style="display: none;">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control">
                        </div>
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            <span id="submitBtnText">Create User</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .modal-content {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        border-radius: 15px 15px 0 0;
        border-bottom: none;
    }

    .modal-footer {
        border-top: 1px solid #dee2e6;
    }

    .form-label {
        color: #495057;
        font-size: 0.9rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .form-control.is-valid {
        border-color: #198754;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        padding-right: calc(1.5em + 0.75rem);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        padding-right: calc(1.5em + 0.75rem);
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize DataTables for both tables
        if ($.fn.DataTable) {
            $('#activeStaffTable').DataTable({
                responsive: true,
                order: [[5, 'desc']],
                pageLength: 10
            });
            
            $('#disabledStaffTable').DataTable({
                responsive: true,
                order: [[5, 'desc']],
                pageLength: 10
            });
        }

        // Modal form handling
        const userModal = document.getElementById('userModal');
        const userForm = document.getElementById('userForm');
        const modalTitle = document.getElementById('modalTitle');
        const submitBtnText = document.getElementById('submitBtnText');
        const methodField = document.getElementById('methodField');
        const statusField = document.getElementById('statusField');
        const passwordField = document.getElementById('passwordField');
        const passwordConfirmField = document.getElementById('passwordConfirmField');
        const passwordInfo = document.getElementById('passwordInfo');

<<<<<<< HEAD
        // Reset form when modal is closed
        if (userModal) {
            userModal.addEventListener('hidden.bs.modal', function () {
                resetForm();
=======
                if (mode === 'add') {
                    $('#userModalLabel').html('<i class="fas fa-user-plus me-2"></i>Add New User');
                    $('#modalSubmitBtn').text('Add User');
                    $('#userForm').attr('action', '{{ route('admin.staff.store') }}');
                    $('#userForm').attr('method', 'POST');
                    
                    // Show password info alert and email help text
                    $('#passwordInfoAlert').show();
                    $('#emailHelpText').show();
                    
                    // Hide status and password fields for Add mode
                    $('#statusWrapper').hide();
                    $('#passwordWrapper, #passwordConfirmationWrapper').hide();

                    // Remove required attribute from password fields
                    $('#password, #password_confirmation').removeAttr('required');
                    
                    // Reset form
                    $('#userForm')[0].reset();
                } else if (mode === 'edit' && user) {
                    $('#userModalLabel').html('<i class="fas fa-edit me-2"></i>Edit User');
                    $('#modalSubmitBtn').text('Update User');
                    $('#userForm').attr('action', '/admin/staff/' + user.id);
                    $('#userForm').attr('method', 'POST');
                    $('#userForm').append('<input type="hidden" name="_method" value="PATCH">');

                    // Fill form fields
                    $('#fname').val(user.fname);
                    $('#lname').val(user.lname);
                    $('#username').val(user.username);
                    $('#email').val(user.email);
                    $('#role').val(user.user_type);
                    $('#status').val(user.status);

                    // Hide password info alert and email help text
                    $('#passwordInfoAlert').hide();
                    $('#emailHelpText').hide();
                    
                    // Show status and password fields for Edit mode
                    $('#statusWrapper').show();
                    $('#passwordWrapper, #passwordConfirmationWrapper').show();

                    // Remove required attribute from password fields (optional in edit mode)
                    $('#password, #password_confirmation').removeAttr('required');
                }
            }

            // Add User Button Click
            $('#addUserBtn').on('click', function() {
                openUserModal('add');
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            });
        }

        // Handle Edit button clicks
        document.querySelectorAll('.editUserBtn').forEach(button => {
            button.addEventListener('click', function() {
                const userId = this.dataset.id;
                const fname = this.dataset.fname;
                const lname = this.dataset.lname;
                const username = this.dataset.username;
                const email = this.dataset.email;
                const userType = this.dataset.role;
                const status = this.dataset.status;

                // Set modal to edit mode
                modalTitle.textContent = 'Edit User';
                submitBtnText.textContent = 'Update User';
                userForm.action = '{{ route("admin.staff.index") }}/' + userId;
                methodField.value = 'PUT';

                // Populate form fields
                document.getElementById('fname').value = fname;
                document.getElementById('lname').value = lname;
                document.getElementById('username').value = username;
                document.getElementById('email').value = email;
                document.getElementById('user_type').value = userType;
                document.getElementById('status').value = status;

                // Show additional fields for editing
                statusField.style.display = 'block';
                passwordField.style.display = 'block';
                passwordConfirmField.style.display = 'block';
                passwordInfo.style.display = 'none';

                // Show modal
                const modal = new bootstrap.Modal(userModal);
                modal.show();
            });
        });

<<<<<<< HEAD
        // Reset form function
        function resetForm() {
            userForm.reset();
            modalTitle.textContent = 'Add New User';
            submitBtnText.textContent = 'Create User';
            userForm.action = '{{ route("admin.staff.store") }}';
            methodField.value = 'POST';
            statusField.style.display = 'none';
            passwordField.style.display = 'none';
            passwordConfirmField.style.display = 'none';
            passwordInfo.style.display = 'block';
            
            // Clear validation error classes
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
=======
    <style>
        .table-row-hover:hover {
            background-color: #f9fafc !important;
            transition: background-color 0.3s ease;
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        }

        // Auto-open modal if there are validation errors
        @if ($errors->any())
            const modal = new bootstrap.Modal(userModal);
            modal.show();
        @endif

        // Real-time email validation
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('input', function() {
                const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (this.value && !emailPattern.test(this.value)) {
                    this.classList.add('is-invalid');
                    this.classList.remove('is-valid');
                } else if (this.value) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-invalid', 'is-valid');
                }
            });
        }

        // Real-time username validation - check for spaces and special characters
        const usernameInput = document.getElementById('username');
        if (usernameInput) {
            usernameInput.addEventListener('input', function() {
                const usernamePattern = /^[a-zA-Z0-9_]+$/;
                if (this.value && !usernamePattern.test(this.value)) {
                    this.classList.add('is-invalid');
                    this.classList.remove('is-valid');
                    // Show custom message
                    let feedback = this.parentElement.querySelector('.username-format-feedback');
                    if (!feedback) {
                        feedback = document.createElement('div');
                        feedback.className = 'invalid-feedback username-format-feedback';
                        feedback.textContent = 'Username can only contain letters, numbers, and underscores.';
                        this.parentElement.insertBefore(feedback, this.nextSibling);
                    }
                } else if (this.value) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                    // Remove custom message
                    const feedback = this.parentElement.querySelector('.username-format-feedback');
                    if (feedback) feedback.remove();
                } else {
                    this.classList.remove('is-invalid', 'is-valid');
                }
            });
        }
<<<<<<< HEAD
    });
</script>
@endpush
=======

        td,
        th {
            vertical-align: middle !important;
        }

        .btn {
            font-size: 0.85rem;
        }
    </style>
@endsection
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
