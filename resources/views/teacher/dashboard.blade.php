@extends('layouts.teacher-app')

@section('title', 'Supply Inventory')

@section('content')
<div class="container-fluid px-4">
    <!-- Hero Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 200px;">
                <div class="card-body d-flex flex-column justify-content-center p-4">
                    <h1 class="display-5 fw-bold mb-2">Supply Inventory</h1>
                    <p class="lead mb-0">Browse available teaching supplies and materials</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ route('teacher.dashboard') }}">
                        <div class="row g-3">
                            <!-- Search Bar -->
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control border-start-0" 
                                           placeholder="Search supplies..." 
                                           value="{{ request('search') }}">
                                </div>
                            </div>

                            <!-- Category Filter -->
                            <div class="col-md-3">
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    @foreach($categories ?? [] as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Type Filter -->
                            <div class="col-md-2">
                                <select name="type" class="form-select">
                                    <option value="">All Types</option>
                                    <option value="consumable" {{ request('type') == 'consumable' ? 'selected' : '' }}>
                                        Consumable
                                    </option>
                                    <option value="non_consumable" {{ request('type') == 'non_consumable' ? 'selected' : '' }}>
                                        Non-Consumable
                                    </option>
                                </select>
                            </div>

                            <!-- Filter Button -->
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-primary mb-2">
                        <i class="bi bi-box-seam fs-1"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $totalSupplies ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Items</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-success mb-2">
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $availableSupplies ?? 0 }}</h3>
                    <p class="text-muted mb-0">Available</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-warning mb-2">
                        <i class="bi bi-exclamation-triangle fs-1"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $lowStockSupplies ?? 0 }}</h3>
                    <p class="text-muted mb-0">Low Stock</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Supply Inventory Grid -->
    <div class="row">
        @forelse($supplies ?? [] as $supply)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-shadow-lg transition">
                    <!-- Supply Image -->
                    @if($supply->supply_img)
                        <img src="{{ asset('storage/' . $supply->supply_img) }}" 
                             class="card-img-top" 
                             alt="{{ $supply->item_name }}"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <i class="bi bi-box-seam text-muted" style="font-size: 3rem;"></i>
                        </div>
                    @endif

                    <div class="card-body">
                        <!-- Category Badge -->
                        @if($supply->category)
                            <span class="badge bg-secondary mb-2">
                                {{ $supply->category->category_name }}
                            </span>
                        @endif

                        <!-- Type Badge -->
                        <span class="badge {{ $supply->item_type === 'consumable' ? 'bg-info' : 'bg-primary' }} mb-2">
                            {{ ucfirst(str_replace('_', ' ', $supply->item_type)) }}
                        </span>

                        <!-- Item Name -->
                        <h5 class="card-title fw-bold mb-2">{{ $supply->item_name }}</h5>

                        <!-- Description -->
                        @if($supply->description)
                            <p class="card-text text-muted small mb-3">
                                {{ Str::limit($supply->description, 80) }}
                            </p>
                        @endif

                        <!-- Quantity Info -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Available Quantity</small>
                                <span class="fs-4 fw-bold 
                                    @if($supply->quantity <= 10) text-danger
                                    @elseif($supply->quantity <= 30) text-warning
                                    @else text-success
                                    @endif">
                                    {{ $supply->quantity }}
                                </span>
                                @if($supply->unit)
                                    <small class="text-muted">{{ $supply->unit }}</small>
                                @endif
                            </div>

                            <!-- QR Code Icon -->
                            @if($supply->qr_code_path)
                                <button type="button" class="btn btn-outline-secondary btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#qrModal{{ $supply->id }}">
                                    <i class="bi bi-qr-code"></i>
                                </button>
                            @endif
                        </div>

                        <!-- Stock Status -->
                        @if($supply->quantity <= 10)
                            <div class="alert alert-danger mt-3 mb-0 py-2 small" role="alert">
                                <i class="bi bi-exclamation-circle"></i> Low Stock
                            </div>
                        @elseif($supply->quantity <= 30)
                            <div class="alert alert-warning mt-3 mb-0 py-2 small" role="alert">
                                <i class="bi bi-info-circle"></i> Running Low
                            </div>
                        @endif
                    </div>

                    <div class="card-footer bg-white border-top-0">
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> Updated {{ $supply->updated_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- QR Code Modal -->
            @if($supply->qr_code_path)
                <div class="modal fade" id="qrModal{{ $supply->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">QR Code - {{ $supply->item_name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="{{ asset('storage/' . $supply->qr_code_path) }}" 
                                     alt="QR Code" 
                                     class="img-fluid"
                                     style="max-width: 300px;">
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                        <h4 class="mt-3 text-muted">No supplies found</h4>
                        <p class="text-muted">Try adjusting your search or filter criteria</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(isset($supplies) && $supplies->hasPages())
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $supplies->links() }}
                </div>
            </div>
        </div>
    @endif
</div>

<style>
.hover-shadow-lg {
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}

.hover-shadow-lg:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    transform: translateY(-5px);
}

.transition {
    transition: all 0.3s ease;
}
</style>
@endsection