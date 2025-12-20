@extends('layouts.teacher-app')

@section('title', 'Supplies')

@section('content')
    <div class="container mt-4 mb-5" style="margin-top: 100px !important; margin-bottom: 80px;">
        <h4 class="text-center fw-bold mb-2 text-white">
            <i class="fa fa-boxes me-2"></i> Available Supplies
        </h4>

        {{-- 📝 Instruction --}}
        <p class="text-center text-white fst-italic fw-lighter mb-4">
            <i class="fa fa-info-circle me-2 text-white"></i>
            Select items and quantities, then add them to your cart before submitting a request.
        </p>

        {{-- 🔍 Search Bar --}}
        <div class="row justify-content-center mb-4">
            <div class="col-lg-6 col-md-8">
                <form method="GET" action="{{ route('teacher.supplies') }}">
                    <div class="input-group shadow-sm">
                        <input type="text" name="search" class="form-control"
                            placeholder="Search supplies by name, description, or category..." value="{{ $search ?? '' }}">
                        <button class="btn btn-pink" type="submit">
                            <i class="fa fa-search"></i> Search
                        </button>
                        @if (isset($search) && $search)
                            <a href="{{ route('teacher.supplies') }}" class="btn btn-outline-secondary">
                                <i class="fa fa-times"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <form id="addToCartForm">
            @csrf
            <div class="row g-4">
                @forelse ($supplies as $supply)
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                        <div class="card supply-card border-0 shadow-sm h-100 position-relative overflow-hidden"
                            data-supply-id="{{ $supply->id }}"
                            style="border-radius: 16px;">
                            <!-- Selected Badge -->
                            <div class="selected-badge">
                                <i class="fa fa-check-circle"></i> Selected
                            </div>
                            
                            <div class="card-body d-flex flex-column align-items-center text-center p-4">

                                <div class="supply-image mb-3">
                                    <img src="{{ $supply->supply_img ? asset($supply->supply_img) : asset('img/no-image.png') }}"
                                        alt="{{ $supply->item_name }}" class="img-fluid rounded shadow-sm"
                                        style="width: 110px; height: 110px; object-fit: cover;">
                                </div>

                                {{-- 🏷 Item Name & Description --}}
                                <h5 class="fw-bold text-dark mb-1">{{ Str::limit($supply->item_name, 22) }}</h5>
                                <p class="text-muted small mb-3">
                                    {{ Str::limit($supply->description ?? 'No description available', 45) }}</p>

                                {{-- 📦 Quantity + Stock Status --}}
                                <div class="d-flex justify-content-between align-items-center w-100 px-2 mb-3">
                                    <div class="text-muted small">
                                        @if ($supply->quantity > 0)
                                            <i class="fa-solid fa-circle-check text-success me-1"></i> In Stock
                                        @else
                                            <i class="fa-solid fa-triangle-exclamation text-danger me-1"></i> Out of Stock
                                        @endif
                                    </div>
                                    <div class="fw-semibold small text-dark">
                                        {{ $supply->quantity }} <span class="text-muted">{{ $supply->unit ?? '' }}</span>
                                    </div>
                                </div>

                                {{-- ✅ Selection --}}
                                <div class="w-100 border-top pt-3 mt-auto">
                                    <div class="form-check d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-check-label small text-muted"
                                            for="supplyCheck{{ $supply->id }}">
                                            Select this item
                                        </label>
                                        <input class="form-check-input supply-checkbox" type="checkbox"
                                            id="supplyCheck{{ $supply->id }}" name="selected_supplies[]"
                                            value="{{ $supply->id }}" {{ $supply->quantity <= 0 ? 'disabled' : '' }}>
                                    </div>

                                    <input type="number" name="quantities[{{ $supply->id }}]"
                                        class="form-control form-control-sm text-center quantity-input shadow-sm"
                                        min="1" max="{{ $supply->quantity }}" placeholder="Enter Qty" disabled
                                        {{ $supply->quantity <= 0 ? 'disabled' : '' }}>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <div class="alert alert-warning shadow-sm">
                            <i class="fa fa-info-circle me-2"></i> No supplies found matching your search.
                        </div>
                    </div>
                @endforelse

                {{-- 🆕 OTHERS Card --}}
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    <div class="card supply-card border-0 shadow-sm h-100 position-relative overflow-hidden"
                        data-supply-id="other"
                        style="border-radius: 16px; border: 2px dashed #e91e63;">
                        <!-- Selected Badge -->
                        <div class="selected-badge">
                            <i class="fa fa-check-circle"></i> Selected
                        </div>
                        
                        <div class="card-body d-flex flex-column align-items-center text-center p-4">
                            <div class="supply-image mb-3">
                                <div class="d-flex align-items-center justify-content-center bg-light rounded shadow-sm"
                                    style="width: 110px; height: 110px;">
                                    <i class="fa fa-plus-circle fa-3x text-pink"></i>
                                </div>
                            </div>

                            <h5 class="fw-bold text-pink mb-1">OTHERS</h5>
                            <p class="text-muted small mb-3">Request custom or unlisted items</p>

                            <div class="w-100 border-top pt-3 mt-auto">
                                <div class="form-check d-flex justify-content-center align-items-center">
                                    <input class="form-check-input supply-checkbox me-2" type="checkbox"
                                        id="supplyCheckOther" name="selected_supplies[]" value="other">
                                    <label class="form-check-label small text-muted" for="supplyCheckOther">
                                        Select this option
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 📝 Custom Items Section (Initially Hidden) --}}
            <div id="customItemsSection" class="mt-5" style="display: none;">
                <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-header bg-pink text-white">
                        <h5 class="mb-0"><i class="fa fa-pencil-alt me-2"></i> Custom Item Requests</h5>
                    </div>
                    <div class="card-body p-4">
                        <div id="customItemsContainer">
                            {{-- Custom items will be added here dynamically --}}
                        </div>
                        <button type="button" class="btn btn-outline-pink btn-sm mt-3" id="addCustomItemBtn">
                            <i class="fa fa-plus me-2"></i> Add Another Item
                        </button>
                    </div>
                </div>
            </div>

            <!-- Floating Add to Cart Button -->
            <button type="button" class="btn btn-pink px-5 py-3 fw-semibold floating-send-btn" id="addToCartBtn" disabled>
                <i class="fa fa-shopping-cart me-2"></i> Add to Cart
            </button>
        </form>
    </div>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.supply-checkbox');
            const addToCartBtn = document.getElementById('addToCartBtn');
            const otherCheckbox = document.getElementById('supplyCheckOther');
            const customItemsSection = document.getElementById('customItemsSection');
            const customItemsContainer = document.getElementById('customItemsContainer');
            const addCustomItemBtn = document.getElementById('addCustomItemBtn');
            let customItemCount = 0;

            // Disable all quantity inputs initially
            document.querySelectorAll('.quantity-input').forEach(input => input.disabled = true);

            // Toggle quantity input and highlight for supplies
            checkboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    const card = this.closest('.supply-card');
                    
                    // Handle regular supply items
                    if (this.id !== 'supplyCheckOther') {
                        const qtyInput = this.closest('.card-body').querySelector('.quantity-input');
                        if (qtyInput) {
                            qtyInput.disabled = !this.checked;
                            if (!this.checked) qtyInput.value = '';
                        }
                    }

                    // Toggle highlight
                    if (this.checked) {
                        card.classList.add('selected');
                    } else {
                        card.classList.remove('selected');
                    }

                    // Handle OTHERS checkbox
                    if (this.id === 'supplyCheckOther') {
                        if (this.checked) {
                            customItemsSection.style.display = 'block';
                            // Add first item automatically
                            if (customItemCount === 0) {
                                addCustomItem();
                            }
                        } else {
                            customItemsSection.style.display = 'none';
                            customItemsContainer.innerHTML = '';
                            customItemCount = 0;
                        }
                    }

                    updateAddToCartButton();
                });
            });

            // Add input listeners to quantity fields to update button state
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('input', updateAddToCartButton);
            });

            // Add custom item function
            function addCustomItem() {
                customItemCount++;

                const itemHtml = `
                    <div class="custom-item-row mb-3 p-3 border rounded position-relative bg-light" data-item="${customItemCount}">
                        <button type="button" class="btn-close position-absolute top-0 end-0 m-2 remove-custom-item" style="z-index: 10;"></button>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Item Name <span class="text-danger">*</span></label>
                                <input type="text" name="custom_items[${customItemCount}][name]" class="form-control custom-item-input" placeholder="Enter item name" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Description (Optional)</label>
                                <input type="text" name="custom_items[${customItemCount}][description]" class="form-control custom-item-input" placeholder="Enter description">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="custom_items[${customItemCount}][quantity]" class="form-control custom-item-input" min="1" placeholder="Qty" required>
                            </div>
                        </div>
                    </div>
                `;

                customItemsContainer.insertAdjacentHTML('beforeend', itemHtml);

                const newRow = customItemsContainer.lastElementChild;
                const removeBtn = newRow.querySelector('.remove-custom-item');

                if (removeBtn) {
                    removeBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        this.closest('.custom-item-row').remove();
                        updateAddToCartButton();
                    });
                }

                newRow.querySelectorAll('.custom-item-input').forEach(input => {
                    input.addEventListener('input', updateAddToCartButton);
                });

                updateAddToCartButton();
            }

            addCustomItemBtn.addEventListener('click', function(e) {
                e.preventDefault();
                addCustomItem();
            });

            // Update add to cart button state
            function updateAddToCartButton() {
                // Check if any regular supply is selected AND has valid quantity
                const regularSuppliesValid = Array.from(checkboxes).some(c => {
                    if (c.checked && c.id !== 'supplyCheckOther') {
                        const qtyInput = c.closest('.card-body').querySelector('.quantity-input');
                        return qtyInput && qtyInput.value && parseInt(qtyInput.value) > 0;
                    }
                    return false;
                });

                // Check if OTHERS is selected and has valid inputs
                let customItemsValid = false;
                if (otherCheckbox.checked) {
                    const customItemRows = document.querySelectorAll('.custom-item-row');
                    if (customItemRows.length > 0) {
                        customItemsValid = Array.from(customItemRows).every(row => {
                            const nameInput = row.querySelector('input[name*="[name]"]');
                            const qtyInput = row.querySelector('input[name*="[quantity]"]');
                            return nameInput && nameInput.value.trim() !== '' &&
                                qtyInput && qtyInput.value > 0;
                        });
                    }
                }

                const shouldEnable = regularSuppliesValid || customItemsValid;
                addToCartBtn.disabled = !shouldEnable;
            }

            // Add to Cart button click handler
            addToCartBtn.addEventListener('click', async function(e) {
                e.preventDefault();

                if (this.disabled) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Items Selected',
                        text: 'Please select at least one item and enter a quantity.',
                        confirmButtonColor: '#e91e63'
                    });
                    return;
                }

                // Validate that all selected items have quantities
                let hasInvalidQuantities = false;
                checkboxes.forEach(cb => {
                    if (cb.checked && cb.id !== 'supplyCheckOther') {
                        const qtyInput = cb.closest('.card-body').querySelector('.quantity-input');
                        if (!qtyInput || !qtyInput.value || parseInt(qtyInput.value) <= 0) {
                            hasInvalidQuantities = true;
                        }
                    }
                });

                if (hasInvalidQuantities) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid Quantities',
                        text: 'Please enter valid quantities (greater than 0) for all selected items.',
                        confirmButtonColor: '#e91e63'
                    });
                    return;
                }

                // Show loading
                Swal.fire({
                    title: 'Adding to Cart...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                // Collect all selected items
                const itemsToAdd = [];

                // Regular supplies
                checkboxes.forEach(cb => {
                    if (cb.checked && cb.id !== 'supplyCheckOther') {
                        const qtyInput = cb.closest('.card-body').querySelector('.quantity-input');
                        if (qtyInput && qtyInput.value > 0) {
                            itemsToAdd.push({
                                supply_id: cb.value,
                                quantity: parseInt(qtyInput.value)
                            });
                        }
                    }
                });

                // Custom items
                if (otherCheckbox.checked) {
                    const customItemRows = document.querySelectorAll('.custom-item-row');
                    customItemRows.forEach(row => {
                        const nameInput = row.querySelector('input[name*="[name]"]');
                        const descInput = row.querySelector('input[name*="[description]"]');
                        const qtyInput = row.querySelector('input[name*="[quantity]"]');
                        
                        if (nameInput.value.trim() && qtyInput.value > 0) {
                            itemsToAdd.push({
                                custom_item_name: nameInput.value.trim(),
                                custom_item_description: descInput.value.trim(),
                                quantity: parseInt(qtyInput.value)
                            });
                        }
                    });
                }

                // Add items to cart one by one
                let successCount = 0;
                let failCount = 0;

                for (const item of itemsToAdd) {
                    try {
                        const formData = new FormData();
                        formData.append('_token', '{{ csrf_token() }}');
                        
                        if (item.supply_id) {
                            formData.append('supply_id', item.supply_id);
                        } else {
                            formData.append('custom_item_name', item.custom_item_name);
                            formData.append('custom_item_description', item.custom_item_description);
                        }
                        formData.append('quantity', item.quantity);

                        const response = await fetch('{{ route("teacher.cart.add") }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (response.ok) {
                            successCount++;
                        } else {
                            failCount++;
                        }
                    } catch (error) {
                        failCount++;
                        console.error('Error adding item:', error);
                    }
                }

                // Show result
                if (successCount > 0 && failCount === 0) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Added to Cart!',
                        text: `${successCount} item(s) added successfully.`,
                        confirmButtonColor: '#e91e63',
                        timer: 2000
                    }).then(() => {
                        // Reset form
                        checkboxes.forEach(cb => {
                            cb.checked = false;
                            const card = cb.closest('.supply-card');
                            card.classList.remove('selected');
                            
                            if (cb.id !== 'supplyCheckOther') {
                                const qtyInput = cb.closest('.card-body')?.querySelector('.quantity-input');
                                if (qtyInput) {
                                    qtyInput.disabled = true;
                                    qtyInput.value = '';
                                }
                            }
                        });
                        
                        customItemsSection.style.display = 'none';
                        customItemsContainer.innerHTML = '';
                        customItemCount = 0;
                        updateAddToCartButton();
                    });
                } else if (successCount > 0 && failCount > 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Partially Added',
                        text: `${successCount} item(s) added, ${failCount} failed.`,
                        confirmButtonColor: '#e91e63'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: 'Could not add items to cart. Please try again.',
                        confirmButtonColor: '#e91e63'
                    });
                }
            });

            // Success / Error alerts
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#e91e63'
                });
            @elseif (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#e91e63'
                });
            @endif
        });
    </script>

    {{-- 🎨 Custom Styling --}}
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
            color: #fff !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(233, 30, 99, 0.5);
        }

        .btn-pink:disabled {
            background-color: #f8bbd0 !important;
            color: #fff;
            opacity: 0.8;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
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

        .supply-card {
            transition: all 0.3s ease-in-out;
            background-color: #fff;
            border: 2px solid transparent;
        }

        .supply-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        /* ✨ SELECTED STATE HIGHLIGHT */
        .supply-card.selected {
            border: 3px solid #e91e63 !important;
            background: linear-gradient(135deg, #fff5f9 0%, #ffffff 100%);
            box-shadow: 0 8px 25px rgba(233, 30, 99, 0.25) !important;
            transform: translateY(-8px) scale(1.02);
        }

        .supply-card.selected .supply-image img {
            transform: scale(1.08);
            box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3);
        }

        /* Selected Badge */
        .selected-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(135deg, #e91e63, #d81b60);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: none;
            z-index: 10;
            box-shadow: 0 3px 10px rgba(233, 30, 99, 0.4);
            animation: slideInRight 0.3s ease;
        }

        .supply-card.selected .selected-badge {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .supply-image img {
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .quantity-input:disabled {
            background-color: #ffeef5;
            cursor: not-allowed;
        }

        .supply-card.selected .quantity-input:not(:disabled) {
            border: 2px solid #e91e63;
            background-color: white;
        }

        .custom-item-row {
            background-color: #fafafa;
            transition: all 0.3s ease;
        }

        .custom-item-row:hover {
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .btn-close {
            background-color: white;
            border-radius: 50%;
            opacity: 0.7;
        }

        .btn-close:hover {
            opacity: 1;
        }

        /* 🚀 Floating Add to Cart Button */
        .floating-send-btn {
            position: fixed;
            bottom: 80px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 999;
            min-width: 200px;
            box-shadow: 0 6px 20px rgba(233, 30, 99, 0.5);
            animation: floatIn 0.5s ease;
        }

        @keyframes floatIn {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        .floating-send-btn:disabled {
            opacity: 0.5;
        }

        /* Pulse animation when enabled */
        .floating-send-btn:not(:disabled) {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 6px 20px rgba(233, 30, 99, 0.5);
            }
            50% {
                box-shadow: 0 8px 30px rgba(233, 30, 99, 0.7);
            }
        }
    </style>
@endsection