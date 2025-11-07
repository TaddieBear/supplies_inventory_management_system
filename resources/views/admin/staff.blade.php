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

            <button class="btn btn-primary shadow-sm" id="addUserBtn" data-bs-toggle="modal" data-bs-target="#userModal">
                <i class="fas fa-user-plus me-1"></i> Add User
            </button>
        </div>

        {{-- Success Alert --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Staff Table --}}
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body">
                <table id="staffTable" class="table table-hover align-middle mb-0">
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
                        @foreach ($staff as $index => $user)
                            <tr class="table-row-hover">
                                <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                                {{-- Name --}}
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

                                {{-- Status --}}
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

                                {{-- Date --}}
                                <td class="text-center text-muted">
                                    {{ \Carbon\Carbon::parse($user->created_at)->format('M d, Y - h:i A') }}
                                </td>

                                {{-- Actions --}}
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm editUserBtn"
                                        data-id="{{ $user->id }}" data-fname="{{ $user->fname }}"
                                        data-lname="{{ $user->lname }}" data-username="{{ $user->username }}"
                                        data-email="{{ $user->email }}" data-role="{{ $user->user_type }}"
                                        data-status="{{ $user->status }}" data-bs-toggle="modal"
                                        data-bs-target="#userModal">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </button>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.staff.destroy', $user->id) }}" method="POST"
                                        class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-sm delete-btn">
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

    {{-- Reusable Add/Edit User Modal --}}
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="userModalLabel"><i class="fas fa-user-plus me-2"></i>Add New User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="userForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="fname" class="form-label">First Name</label>
                            <input type="text" name="fname" id="fname" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="lname" class="form-label">Last Name</label>
                            <input type="text" name="lname" id="lname" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                            <small class="text-muted" id="emailHelpText" style="display: none;">
                                <i class="fas fa-info-circle me-1"></i>Login credentials will be sent to this email.
                            </small>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select name="user_type" id="role" class="form-select" required>
                                <option value="teacher" selected>Teacher</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        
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
                                <option value="approved">Approved</option>
                                <option value="banned">Banned</option>
                            </select>
                        </div>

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
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary rounded-pill"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill" id="modalSubmitBtn">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#staffTable').DataTable({
                responsive: true,
                order: [
                    [0, 'asc']
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search staff..."
                },
                pageLength: 5
            });

            // SweetAlert2 Delete Confirmation
            $('.delete-btn').on('click', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This staff account will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });

            // Function to open the modal for Add/Edit
            function openUserModal(mode, user = null) {
                $('#userForm input[name="_method"]').remove();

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
            });

            // Edit User Button Click
            $('.editUserBtn').on('click', function() {
                const user = {
                    id: $(this).data('id'),
                    fname: $(this).data('fname'),
                    lname: $(this).data('lname'),
                    username: $(this).data('username'),
                    email: $(this).data('email'),
                    user_type: $(this).data('role'),
                    status: $(this).data('status')
                };
                openUserModal('edit', user);
            });

            // Clean up _method on modal hide
            $('#userModal').on('hidden.bs.modal', function() {
                $('#userForm input[name="_method"]').remove();
            });
        });
    </script>

    <style>
        .table-row-hover:hover {
            background-color: #f9fafc !important;
            transition: background-color 0.3s ease;
        }

        .avatar {
            background-color: #eef4ff;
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

        .btn {
            font-size: 0.85rem;
        }
    </style>
@endsection