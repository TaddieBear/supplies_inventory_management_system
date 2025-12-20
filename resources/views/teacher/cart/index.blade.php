@extends('layouts.teacher-app')

@section('title', 'My Cart')

@section('content')
    <div class="container mt-4 mb-5" style="margin-top: 100px !important; margin-bottom: 80px;">
        <h4 class="text-center fw-bold mb-2 text-white">
            <i class="fa fa-shopping-cart me-2"></i> My Cart
        </h4>

        <p class="text-center text-white fst-italic fw-lighter mb-4">
            <i class="fa fa-info-circle me-2 text-white"></i>
            Review your items before submitting a request.
        </p>

        @if($cartItems->isEmpty())
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm text-center p-5" style="border-radius: 16px;">
                        <i class="fa fa-shopping-cart fa-4x text-muted mb-3"></i>
                        <h5 class="fw-bold text-dark mb-2">Your cart is empty</h5>
                        <p class="text-muted mb-4">Start adding supplies to your cart!</p>
                        <a href="{{ route('teacher.supplies') }}" class="btn btn-pink">
                            <i class="fa fa-boxes me-2"></i> Browse Supplies
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                        <div class="card-header bg-pink text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fa fa-list me-2"></i> Cart Items ({{ $cartItems->count() }})</h5>
                            <form action="{{ route('teacher.cart.clear') }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-light"
                                    onclick="return confirm('Clear all items from cart?')">
                                    <i class="fa fa-trash me-1"></i> Clear All
                                </button>
                            </form>
                        </div>
                        <div class="card-body p-0">
                            @foreach($cartItems as $item)
                                <div class="cart-item p-4 border-bottom">
                                    <div class="row align-items-center">
                                        <div class="col-md-2 text-center">
                                            @if($item->supply)
                                                <img src="{{ $item->supply->supply_img ? asset($item->supply->supply_img) : asset('img/no-image.png') }}"
                                                    alt="{{ $item->supply->item_name }}" class="img-fluid rounded shadow-sm"
                                                    style="width: 80px; height: 80px; object-fit: cover;">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center bg-light rounded shadow-sm"
                                                    style="width: 80px; height: 80px;">
                                                    <i class="fa fa-plus-circle fa-2x text-pink"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-5">
                                            <h6 class="fw-bold text-dark mb-1">
                                                @if($item->supply)
                                                    {{ $item->supply->item_name }}
                                                @else
                                                    {{ $item->custom_item_name }}
                                                    <span class="badge bg-pink ms-2" style="font-size: 10px;">CUSTOM</span>
                                                @endif
                                            </h6>
                                            <p class="text-muted small mb-0">
                                                @if($item->supply)
                                                    {{ Str::limit($item->supply->description ?? 'No description', 50) }}
                                                @else
                                                    {{ $item->custom_item_description ?? 'Custom item' }}
                                                @endif
                                            </p>
                                            @if($item->supply)
                                                <small class="text-muted">
                                                    Available: {{ $item->supply->quantity }} {{ $item->supply->unit ?? '' }}
                                                </small>
                                            @endif
                                        </div>

                                        <div class="col-md-3">
                                            <form action="{{ route('teacher.cart.update', $item->id) }}" method="POST"
                                                class="quantity-update-form">
                                                @csrf
                                                @method('PATCH')
                                                <div class="input-group input-group-sm">
                                                    <button class="btn btn-outline-pink qty-btn" type="button"
                                                        onclick="updateQuantity({{ $item->id }}, -1, {{ $item->supply ? $item->supply->quantity : 9999 }})">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                    <input type="number" name="quantity" class="form-control text-center qty-input"
                                                        id="qty-{{ $item->id }}" value="{{ $item->quantity }}" min="1"
                                                        max="{{ $item->supply ? $item->supply->quantity : 9999 }}"
                                                        onchange="submitQuantityUpdate({{ $item->id }})">
                                                    <button class="btn btn-outline-pink qty-btn" type="button"
                                                        onclick="updateQuantity({{ $item->id }}, 1, {{ $item->supply ? $item->supply->quantity : 9999 }})">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>

                                        <div class="col-md-2 text-end">
                                            <form action="{{ route('teacher.cart.remove', $item->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Remove this item?')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-summary" style="border-radius: 16px;">
                        <div class="card-header bg-pink text-white">
                            <h5 class="mb-0"><i class="fa fa-receipt me-2"></i> Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Total Items:</span>
                                <span class="fw-bold">{{ $cartItems->count() }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="text-muted">Total Quantity:</span>
                                <span class="fw-bold">{{ $cartItems->sum('quantity') }}</span>
                            </div>

                            <hr>

                            <form action="{{ route('teacher.cart.submit') }}" method="POST" id="submitCartForm">
                                @csrf
                                <button type="submit" class="btn btn-pink w-100 mb-2">
                                    <i class="fa fa-paper-plane me-2"></i> Submit Request
                                </button>
                            </form>

                            <a href="{{ route('teacher.supplies') }}" class="btn btn-outline-pink w-100">
                                <i class="fa fa-arrow-left me-2"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function updateQuantity(itemId, change, max) {
            const input = document.getElementById('qty-' + itemId);
            let newValue = parseInt(input.value) + change;

            if (newValue < 1) newValue = 1;
            if (newValue > max) newValue = max;

            input.value = newValue;
            submitQuantityUpdate(itemId);
        }

        function submitQuantityUpdate(itemId) {
            const input = document.getElementById('qty-' + itemId);
            const form = input.closest('form');

            // Simple form submission
            form.submit();
        }

        // Cart submission confirmation
        document.addEventListener('DOMContentLoaded', function () {
            const submitCartForm = document.getElementById('submitCartForm');

            if (submitCartForm) {
                submitCartForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Submit Request?',
                        text: 'Are you sure you want to submit this request? Your cart will be converted into a supply request.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#e91e63',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, Submit!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Submitting Request...',
                                text: 'Please wait while we process your request.',
                                allowOutsideClick: false,
                                didOpen: () => Swal.showLoading()
                            });

                            this.submit();
                        }
                    });
                });
            }
        });

        // Success / Error alerts
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#e91e63',
                timer: 2000
            });
        @elseif (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                confirmButtonColor: '#e91e63'
            });
        @endif
    </script>

    {{-- Custom Styling --}}
    <style>
        .text-pink {
            color: #e91e63;
        }

        .btn-pink {
            background-color: #e91e63 !important;
            color: #fff !important;
            border: none;
            border-radius: 2rem;
            padding: 10px 25px;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(233, 30, 99, 0.4);
            transition: all 0.3s ease;
        }

        .btn-pink:hover {
            background-color: #d81b60 !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(233, 30, 99, 0.5);
        }

        .btn-outline-pink {
            border: 2px solid #e91e63;
            color: #e91e63;
            border-radius: 2rem;
            transition: all 0.3s ease;
        }

        .btn-outline-pink:hover {
            background-color: #e91e63;
            color: white;
        }

        .bg-pink {
            background-color: #e91e63 !important;
        }

        .cart-item {
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background-color: #fff5f9;
        }

        .cart-item:last-child {
            border-bottom: none !important;
        }

        .qty-input {
            border-color: #e91e63;
            font-weight: 600;
        }

        .qty-btn {
            border-color: #e91e63;
            color: #e91e63;
        }

        .qty-btn:hover {
            background-color: #e91e63;
            color: white;
        }

        .sticky-summary {
            position: sticky;
            top: 100px;
        }

        @media (max-width: 991px) {
            .sticky-summary {
                position: relative;
                top: 0;
            }
        }
    </style>
@endsection