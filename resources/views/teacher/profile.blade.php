@extends('layouts.teacher-app')

@section('title', 'My Profile')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <h2 class="mb-4 fw-bold">
            <i class="fa fa-user me-2"></i>My Profile
        </h2>

        <!-- Success Message -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Profile Information Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 pb-3">
                <h5 class="mb-0 fw-semibold text-dark">
                    <i class="fa fa-id-card me-2 text-primary"></i>Profile Information
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('teacher.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <!-- First Name -->
                        <div class="col-md-6">
                            <label for="fname" class="form-label text-dark fw-semibold">
                                First Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('fname') is-invalid @enderror" 
                                   id="fname" 
                                   name="fname" 
                                   value="{{ old('fname', $user->fname) }}" 
                                   required>
                            @error('fname')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-6">
                            <label for="lname" class="form-label text-dark fw-semibold">
                                Last Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('lname') is-invalid @enderror" 
                                   id="lname" 
                                   name="lname" 
                                   value="{{ old('lname', $user->lname) }}" 
                                   required>
                            @error('lname')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Username -->
                        <div class="col-md-6">
                            <label for="username" class="form-label text-dark fw-semibold">
                                Username <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('username') is-invalid @enderror" 
                                   id="username" 
                                   name="username" 
                                   value="{{ old('username', $user->username) }}" 
                                   required>
                            @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="email" class="form-label text-dark fw-semibold">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}" 
                                   required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Account Status (Read-only) -->
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-semibold">Account Status</label>
                            <div>
                                @if($user->status === 'approved')
                                <span class="badge bg-success">
                                    <i class="fa fa-check-circle me-1"></i>Approved
                                </span>
                                @elseif($user->status === 'pending')
                                <span class="badge bg-warning">
                                    <i class="fa fa-clock me-1"></i>Pending
                                </span>
                                @else
                                <span class="badge bg-danger">
                                    <i class="fa fa-ban me-1"></i>Banned
                                </span>
                                @endif
                            </div>
                        </div>

                        <!-- Member Since -->
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-semibold">Member Since</label>
                            <div>
                                <span class="badge bg-info text-dark">
                                    <i class="fa fa-calendar me-1"></i>{{ $user->created_at->format('F d, Y') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-2"></i>Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0 pt-4 pb-3">
                <h5 class="mb-0 fw-semibold text-dark">
                    <i class="fa fa-lock me-2 text-warning"></i>Change Password
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('teacher.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <!-- Current Password -->
                        <div class="col-md-12">
                            <label for="current_password" class="form-label text-dark fw-semibold">
                                Current Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" 
                                   class="form-control @error('current_password') is-invalid @enderror" 
                                   id="current_password" 
                                   name="current_password" 
                                   required>
                            @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div class="col-md-6">
                            <label for="new_password" class="form-label text-dark fw-semibold">
                                New Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" 
                                   class="form-control @error('new_password') is-invalid @enderror" 
                                   id="new_password" 
                                   name="new_password" 
                                   required
                                   minlength="8">
                            @error('new_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>

                        <!-- Confirm New Password -->
                        <div class="col-md-6">
                            <label for="new_password_confirmation" class="form-label text-dark fw-semibold">
                                Confirm New Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" 
                                   class="form-control" 
                                   id="new_password_confirmation" 
                                   name="new_password_confirmation" 
                                   required
                                   minlength="8">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-warning">
                            <i class="fa fa-key me-2"></i>Change Password
                        </button>
                    </div>
                </form>

                @if($user->password_changed_at)
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="fa fa-info-circle me-1"></i>
                        Last password change: {{ \Carbon\Carbon::parse($user->password_changed_at)->format('F d, Y g:i A') }}
                    </small>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection