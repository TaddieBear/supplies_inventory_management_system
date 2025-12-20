@extends('layouts.app')

@section('title', 'Supplies Management')

@section('content')
    <div class="container-fluid py-4">
        {{-- Session Alerts --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                <ul class="mb-0 text-dark"></ul></ul>
                    @foreach ($errors->all() as $error)
                        <li><i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary">
                <i class="fa-solid fa-boxes-stacked me-2"></i> Supplies Management
            </h4>
            <div>
                <button class="btn btn-warning me-2 shadow-sm rounded-pill px-3" data-bs-toggle="modal"
                    data-bs-target="#generateReportModal">
                    <i class="fa fa-file-pdf me-1"></i> Generate Report
                </button>
                <button class="btn btn-info me-2 shadow-sm rounded-pill px-3" data-bs-toggle="modal"
                    data-bs-target="#qrScannerModal">
                    <i class="fa fa-qrcode me-1"></i> Scan QR Code
                </button>
                <button class="btn btn-success me-2 shadow-sm rounded-pill px-3" data-bs-toggle="modal"
                    data-bs-target="#addCategoryModal">
                    <i class="fa fa-tags me-1"></i> Add Category
                </button>
                <button class="btn btn-primary shadow-sm rounded-pill px-3" data-bs-toggle="modal"
                    data-bs-target="#addSupplyModal">
                    <i class="fa fa-plus me-1"></i> Add Supply
                </button>
            </div>
        </div>

        <!-- ================= CATEGORIES TABLE ================= -->
        <div class="card shadow-lg border-0 rounded-4 mb-4">
            <div class="card-header bg-gradient bg-success text-white fw-bold rounded-top-4">
                <i class="fa fa-tags me-2"></i> Categories
            </div>
            <div class="card-body">
                <table id="categoriesTable" class="table table-hover align-middle mb-0">
                    <thead class="bg-success text-white">
                        <tr>
                            <th class="text-center">#</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $index => $category)
                            <tr class="table-row-hover">
                                <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-semibold text-dark">{{ $category->category_name }}</td>
                                <td class="text-muted">{{ $category->description ?? '—' }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-warning rounded-pill px-3 me-1 shadow-sm"
                                        data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                        class="d-inline delete-form">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-danger rounded-pill px-3 btn-delete shadow-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Category Modal -->
                            <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-md modal-dialog-centered">
                                    <div class="modal-content rounded-4 shadow">
                                        <div class="modal-header bg-warning text-dark rounded-top-4">
                                            <h5 class="modal-title"><i class="fa fa-edit me-2"></i>Edit Category</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Category Name</label>
                                                    <input type="text" name="category_name" class="form-control"
                                                        value="{{ $category->category_name }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Description</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $category->description }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary rounded-pill"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button class="btn btn-warning rounded-pill px-3">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ================= SUPPLIES TABLE ================= -->
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-gradient bg-primary text-white fw-bold rounded-top-4">
                <i class="fa fa-boxes-stacked me-2"></i> Supplies
            </div>
            <div class="card-body">
                <table id="suppliesTable" class="table table-hover align-middle mb-0">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="text-center">#</th>
                            <th>Image</th>
                            <th>SKU</th>
                            <th>Category</th>
                            <th>Item Name</th>
                            <th>Description</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Unit</th>
                            <th class="text-center">Type</th>
                            <th class="text-center">QR Code</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($supplies as $index => $supply)
                            <tr class="table-row-hover">
                                <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                                <td class="text-center">
                                    @if ($supply->supply_img)
                                        <img src="{{ asset($supply->supply_img) }}" alt="Supply Image"
                                            class="rounded border shadow-sm" width="60" height="60"
                                            style="object-fit: cover;">
                                    @else
                                        <span class="text-muted fst-italic">No Image</span>
                                    @endif
                                </td>
                                <td class="fw-semibold text-primary">{{ $supply->sku ?? '—' }}</td>
                                <td class="fw-semibold">{{ $supply->category->category_name ?? 'Uncategorized' }}</td>
                                <td class="fw-semibold text-dark">{{ $supply->item_name }}</td>
                                <td class="text-muted">{{ $supply->description ?? '—' }}</td>
                                <td class="text-center fw-bold text-dark">{{ $supply->quantity }}</td>
                                <td class="text-center">{{ $supply->unit }}</td>
                                <td class="text-center">
                                    <span
                                        class="badge px-3 py-2 rounded-pill shadow-sm 
                                    {{ $supply->item_type == 'consumable' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst(str_replace('_', ' ', $supply->item_type)) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info rounded-pill px-3 shadow-sm"
                                        onclick="showQRCode('{{ $supply->id }}', '{{ $supply->item_name }}')">
                                        <i class="fa fa-qrcode"></i> View
                                    </button>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-warning rounded-pill px-3 me-1 shadow-sm"
                                        data-bs-toggle="modal" data-bs-target="#editSupplyModal{{ $supply->id }}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <form action="{{ route('admin.supplies.destroy', $supply->id) }}" method="POST"
                                        class="d-inline delete-form">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-danger rounded-pill px-3 btn-delete shadow-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Supply Modal -->
                            <div class="modal fade" id="editSupplyModal{{ $supply->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content rounded-4 shadow">
                                        <div class="modal-header bg-warning text-dark rounded-top-4">
                                            <h5 class="modal-title"><i class="fa fa-edit me-2"></i>Edit Supply</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.supplies.update', $supply->id) }}" method="POST"
                                            enctype="multipart/form-data" class="edit-supply-form" data-supply-id="{{ $supply->id }}">
                                            @csrf @method('PATCH')
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">SKU</label>
                                                        <input type="text" name="sku" class="form-control"
                                                            value="{{ $supply->sku }}" placeholder="Enter SKU">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Category</label>
                                                        <select name="category_id" class="form-select">
                                                            <option value="">Uncategorized</option>
                                                            @foreach ($categories as $category)
                                                                <option value="{{ $category->id }}"
                                                                    {{ $supply->category_id == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->category_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold">Item Name</label>
                                                        <input type="text" name="item_name" class="form-control"
                                                            value="{{ $supply->item_name }}" required>
                                                        <div class="invalid-feedback" id="edit-item-name-error-{{ $supply->id }}" style="display: none;"></div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold">Description</label>
                                                        <textarea name="description" class="form-control" rows="2">{{ $supply->description }}</textarea>
                                                        <div class="invalid-feedback" id="edit-description-error-{{ $supply->id }}" style="display: none;"></div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Quantity</label>
                                                        <input type="number" name="quantity" class="form-control"
                                                            value="{{ $supply->quantity }}" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Unit</label>
                                                        <input type="text" name="unit" class="form-control"
                                                            value="{{ $supply->unit }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Type</label>
                                                        <select name="item_type" class="form-select">
                                                            <option value="consumable"
                                                                {{ $supply->item_type == 'consumable' ? 'selected' : '' }}>
                                                                Consumable</option>
                                                            <option value="non_consumable"
                                                                {{ $supply->item_type == 'non_consumable' ? 'selected' : '' }}>
                                                                Non-Consumable</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold">Supply Image</label>
                                                        <input type="file" name="supply_img"
                                                            class="form-control supply-img-input"
                                                            data-preview="preview{{ $supply->id }}" accept="image/*">
                                                        <div class="mt-2">
                                                            @if ($supply->supply_img)
                                                                <img id="preview{{ $supply->id }}"
                                                                    src="{{ asset($supply->supply_img) }}"
                                                                    alt="Current Image" width="100" height="100"
                                                                    class="rounded border shadow-sm">
                                                            @else
                                                                <img id="preview{{ $supply->id }}" src=""
                                                                    alt="Preview" width="100" height="100"
                                                                    class="rounded border d-none">
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary rounded-pill"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-warning rounded-pill px-3">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- QR Code Scanner Modal -->
    <div class="modal fade" id="qrScannerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 shadow">
                <div class="modal-header bg-info text-white rounded-top-4">
                    <h5 class="modal-title"><i class="fa fa-qrcode me-2"></i>Scan Supply QR Code</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="qr-reader" style="width: 100%;"></div>
                    <p class="mt-3 text-muted">Position the QR code within the camera frame</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Quantity Modal (After Scanning) -->
    <div class="modal fade" id="addQuantityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content rounded-4 shadow">
                <div class="modal-header bg-success text-white rounded-top-4">
                    <h5 class="modal-title"><i class="fa fa-plus-circle me-2"></i>Add Quantity</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="addQuantityForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="text-center mb-3">
                            <h6 class="fw-bold" id="scannedItemName">Item Name</h6>
                            <p class="text-muted mb-0">Current Quantity: <span id="currentQuantity"
                                    class="fw-bold">0</span></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Add Quantity</label>
                            <input type="number" name="add_quantity" id="addQuantityInput" class="form-control"
                                placeholder="Enter quantity to add" min="1" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success rounded-pill px-3">Add Quantity</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- QR Code Display Modal -->
    <div class="modal fade" id="qrCodeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content rounded-4 shadow">
                <div class="modal-header bg-info text-white rounded-top-4">
                    <h5 class="modal-title"><i class="fa fa-qrcode me-2"></i>Supply QR Code</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <h6 class="fw-bold mb-3" id="qrItemName">Item Name</h6>
                    <div id="qrCodeDisplay" class="mb-3"></div>
                    <button class="btn btn-primary rounded-pill px-4" onclick="printQRCode()">
                        <i class="fa fa-print me-2"></i>Print QR Code
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fa fa-tags me-2"></i>Add New Category</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="category_name" class="form-control"
                                placeholder="Enter category name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Enter description"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-success">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Supply Modal -->
    <div class="modal fade" id="addSupplyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fa fa-plus-circle me-2"></i>Add New Supply</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.supplies.store') }}" method="POST" enctype="multipart/form-data" id="addSupplyForm">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-control" 
                                placeholder="Enter SKU" value="{{ old('sku') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">Uncategorized</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Item Name</label>
                            <input type="text" name="item_name" class="form-control @error('item_name') is-invalid @enderror" 
                                placeholder="Enter supply name" value="{{ old('item_name') }}" required>
                            @error('item_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="invalid-feedback" id="add-item-name-error" style="display: none;"></div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                rows="2" placeholder="Enter description">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="invalid-feedback" id="add-description-error" style="display: none;"></div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" 
                                placeholder="Enter quantity" min="0" value="{{ old('quantity') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Unit</label>
                            <input type="text" name="unit" class="form-control"
                                placeholder="e.g. pcs, box, ream" value="{{ old('unit') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Type</label>
                            <select name="item_type" class="form-select" required>
                                <option value="consumable" {{ old('item_type') == 'consumable' ? 'selected' : '' }}>Consumable</option>
                                <option value="non_consumable" {{ old('item_type') == 'non_consumable' ? 'selected' : '' }}>Non-Consumable</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Upload Image</label>
                            <input type="file" name="supply_img" class="form-control" accept="image/*">
                            <small class="text-muted">Allowed formats: JPG, JPEG, PNG, GIF (max: 2MB)</small>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addSupplySubmit">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Generate Report Modal -->
    <div class="modal fade" id="generateReportModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content rounded-4 shadow">
                <div class="modal-header bg-warning text-dark rounded-top-4">
                    <h5 class="modal-title"><i class="fa fa-file-pdf me-2"></i>Generate Inventory Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Month</label>
                        <select id="reportMonth" class="form-select">
                            <option value="01" {{ date('m') == '01' ? 'selected' : '' }}>January</option>
                            <option value="02" {{ date('m') == '02' ? 'selected' : '' }}>February</option>
                            <option value="03" {{ date('m') == '03' ? 'selected' : '' }}>March</option>
                            <option value="04" {{ date('m') == '04' ? 'selected' : '' }}>April</option>
                            <option value="05" {{ date('m') == '05' ? 'selected' : '' }}>May</option>
                            <option value="06" {{ date('m') == '06' ? 'selected' : '' }}>June</option>
                            <option value="07" {{ date('m') == '07' ? 'selected' : '' }}>July</option>
                            <option value="08" {{ date('m') == '08' ? 'selected' : '' }}>August</option>
                            <option value="09" {{ date('m') == '09' ? 'selected' : '' }}>September</option>
                            <option value="10" {{ date('m') == '10' ? 'selected' : '' }}>October</option>
                            <option value="11" {{ date('m') == '11' ? 'selected' : '' }}>November</option>
                            <option value="12" {{ date('m') == '12' ? 'selected' : '' }}>December</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Year</label>
                        <select id="reportYear" class="form-select">
                            @for ($year = date('Y'); $year >= 2020; $year--)
                                <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning rounded-pill px-3" onclick="generatePDFReport()">
                        <i class="fa fa-download me-1"></i> Generate PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Libraries -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#suppliesTable, #categoriesTable').DataTable({
                responsive: true,
                pageLength: 5,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search..."
                }
            });

            // SweetAlert delete - Using event delegation for DataTables compatibility
            $(document).on('click', '.btn-delete', function() {
                let form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This record will be permanently deleted.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });

        // Image preview
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.supply-img-input').forEach(input => {
                input.addEventListener('change', e => {
                    const preview = document.getElementById(input.dataset.preview);
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = ev => {
                            preview.src = ev.target.result;
                            preview.classList.remove('d-none');
                        };
                        reader.readAsDataURL(file);
                    }
                });
            });
        });

        // QR Code Display
        function showQRCode(supplyId, itemName) {
            document.getElementById('qrItemName').textContent = itemName;
            document.getElementById('qrCodeDisplay').innerHTML = '';

            new QRCode(document.getElementById('qrCodeDisplay'), {
                text: supplyId,
                width: 200,
                height: 200,
                colorDark: "#000000",
                colorLight: "#ffffff",
            });

            let qrModal = new bootstrap.Modal(document.getElementById('qrCodeModal'));
            qrModal.show();
        }

        // Print QR Code
        function printQRCode() {
            const printContent = document.getElementById('qrCodeDisplay').innerHTML;
            const itemName = document.getElementById('qrItemName').textContent;
            const win = window.open('', '', 'height=500,width=500');
            win.document.write('<html><head><title>Print QR Code</title>');
            win.document.write('<style>body{text-align:center;padding:20px;font-family:Arial}</style>');
            win.document.write('</head><body>');
            win.document.write('<h3>' + itemName + '</h3>');
            win.document.write(printContent);
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }

        // QR Scanner
        let html5QrCode;
        const qrScannerModal = document.getElementById('qrScannerModal');

        qrScannerModal.addEventListener('shown.bs.modal', function() {
            html5QrCode = new Html5Qrcode("qr-reader");
            html5QrCode.start({
                    facingMode: "environment"
                }, {
                    fps: 10,
                    qrbox: 250
                },
                qrCodeSuccessCallback,
                qrCodeErrorCallback
            ).catch(err => {
                console.error('Unable to start scanning', err);
            });
        });

        qrScannerModal.addEventListener('hidden.bs.modal', function() {
            if (html5QrCode) {
                html5QrCode.stop().catch(err => console.error('Unable to stop scanning', err));
            }
        });

        function qrCodeSuccessCallback(decodedText, decodedResult) {
            html5QrCode.stop();
            bootstrap.Modal.getInstance(qrScannerModal).hide();

            // Fetch supply data
            fetch(`/admin/supplies/${decodedText}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('scannedItemName').textContent = data.item_name;
                    document.getElementById('currentQuantity').textContent = data.quantity;
                    document.getElementById('addQuantityForm').action =
                        `/admin/supplies/${decodedText}/add-quantity`;

                    let addQtyModal = new bootstrap.Modal(document.getElementById('addQuantityModal'));
                    addQtyModal.show();
                })
                .catch(err => {
                    Swal.fire('Error', 'Supply not found', 'error');
                });
        }

        function qrCodeErrorCallback(errorMessage) {
            // Handle scan errors silently
        }

        // Submit Add Quantity Form
        document.getElementById('addQuantityForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Success', 'Quantity updated successfully', 'success').then(() => {
                            location.reload();
                        });
                    }
                })
                .catch(err => {
                    Swal.fire('Error', 'Failed to update quantity', 'error');
                });
        });

        // Trigger SweetAlert for session messages if they exist
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Operation Failed',
                text: "{{ session('error') }}",
            });
        @endif

        // Real-time validation for Add Supply form
            let addCheckTimeout;
            const addItemNameInput = document.querySelector('#addSupplyForm input[name="item_name"]');
            const addDescriptionInput = document.querySelector('#addSupplyForm textarea[name="description"]');
            const addSubmitBtn = document.getElementById('addSupplySubmit');

            function checkAddDuplicate() {
                const itemName = addItemNameInput.value.trim();
                const description = addDescriptionInput.value.trim();

                if (!itemName) return;

                clearTimeout(addCheckTimeout);
                addCheckTimeout = setTimeout(() => {
                    fetch('{{ route("admin.supplies.checkDuplicate") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ item_name: itemName, description: description })
                    })
                    .then(res => res.json())
                    .then(data => {
                        const itemNameError = document.getElementById('add-item-name-error');
                        const descError = document.getElementById('add-description-error');
                        
                        if (data.exists) {
                            addItemNameInput.classList.add('is-invalid');
                            addDescriptionInput.classList.add('is-invalid');
                            itemNameError.textContent = 'A supply with this name and description already exists.';
                            descError.textContent = 'A supply with this name and description already exists.';
                            itemNameError.style.display = 'block';
                            descError.style.display = 'block';
                            addSubmitBtn.disabled = true;
                        } else {
                            addItemNameInput.classList.remove('is-invalid');
                            addDescriptionInput.classList.remove('is-invalid');
                            itemNameError.style.display = 'none';
                            descError.style.display = 'none';
                            addSubmitBtn.disabled = false;
                        }
                    });
                }, 500);
            }

            addItemNameInput.addEventListener('input', checkAddDuplicate);
            addDescriptionInput.addEventListener('input', checkAddDuplicate);

            // Real-time validation for Edit Supply forms
            document.querySelectorAll('.edit-supply-form').forEach(form => {
                const supplyId = form.dataset.supplyId;
                const itemNameInput = form.querySelector('input[name="item_name"]');
                const descriptionInput = form.querySelector('textarea[name="description"]');
                const submitBtn = form.querySelector('button[type="submit"]');
                let editCheckTimeout;

                function checkEditDuplicate() {
                    const itemName = itemNameInput.value.trim();
                    const description = descriptionInput.value.trim();

                    if (!itemName) return;

                    clearTimeout(editCheckTimeout);
                    editCheckTimeout = setTimeout(() => {
                        fetch('{{ route("admin.supplies.checkDuplicate") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ 
                                item_name: itemName, 
                                description: description,
                                supply_id: supplyId
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            const itemNameError = document.getElementById(`edit-item-name-error-${supplyId}`);
                            const descError = document.getElementById(`edit-description-error-${supplyId}`);
                            
                            if (data.exists) {
                                itemNameInput.classList.add('is-invalid');
                                descriptionInput.classList.add('is-invalid');
                                itemNameError.textContent = 'Another supply with this name and description already exists.';
                                descError.textContent = 'Another supply with this name and description already exists.';
                                itemNameError.style.display = 'block';
                                descError.style.display = 'block';
                                submitBtn.disabled = true;
                            } else {
                                itemNameInput.classList.remove('is-invalid');
                                descriptionInput.classList.remove('is-invalid');
                                itemNameError.style.display = 'none';
                                descError.style.display = 'none';
                                submitBtn.disabled = false;
                            }
                        });
                    }, 500);
                }

                itemNameInput.addEventListener('input', checkEditDuplicate);
                descriptionInput.addEventListener('input', checkEditDuplicate);
            });

            // Reopen modal with errors if validation failed
            @if ($errors->any() && old('item_name'))
                document.addEventListener('DOMContentLoaded', function() {
                    new bootstrap.Modal(document.getElementById('addSupplyModal')).show();
                });
            @endif

        // PDF Generation Function
        async function generatePDFReport() {
            const month = document.getElementById('reportMonth').value;
            const year = document.getElementById('reportYear').value;
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                              'July', 'August', 'September', 'October', 'November', 'December'];
            const monthName = monthNames[parseInt(month) - 1];

            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('generateReportModal')).hide();

            // Show loading
            Swal.fire({
                title: 'Generating PDF...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('p', 'mm', 'a4');

                // Convert images to base64
                const depedLogo = await getBase64FromUrl('{{ asset('img/depedSeal.png') }}');
                const epamnhsLogo = await getBase64FromUrl('{{ asset('img/epamnhsLogo.png') }}');

                // Page dimensions
                const pageWidth = doc.internal.pageSize.getWidth();
                const pageHeight = doc.internal.pageSize.getHeight();
                const margin = 15;
                const centerX = pageWidth / 2;

                // ========== LOGO POSITIONING ==========
                // To adjust logo positions, modify these values:
                // - logoSize: Change logo dimensions (e.g., 15 = 15mm x 15mm)
                // - logoY: Vertical position from top (increase = move down, decrease = move up)
                // - logoInset: Distance from edge (increase = move logos closer to center)
                
                const logoSize = 15; // Logo width and height in mm
                const logoY = 10;    // Distance from top of page in mm
                const logoInset = 65; // Distance from left/right edge (increase to move inward)
                let currentY = logoY + 5; // Starting Y position for text
                
                // Left logo (DepEd) - beside the 3 lines
                doc.addImage(depedLogo, 'PNG', logoInset, logoY, logoSize, logoSize);
                
                // Right logo (EPAMNHS) - beside the 3 lines
                doc.addImage(epamnhsLogo, 'PNG', pageWidth - logoInset - logoSize, logoY, logoSize, logoSize);

                // ========== TEXT CONTENT ==========
                // To add a line break, use: currentY += [number];
                // Example: currentY += 4; (adds 4mm space before next line)
                // Larger number = bigger gap between lines
                
                // Header - Text (centered between logos)
                doc.setFontSize(10);
                doc.setFont('helvetica', 'normal');
                doc.text('Department of Education', centerX, currentY, { align: 'center' });
                
                currentY += 4; // Line break: 4mm space
                doc.text('Region 5', centerX, currentY, { align: 'center' });
                
                currentY += 4; // Line break: 4mm space
                doc.text('Division of Camarines Sur', centerX, currentY, { align: 'center' });

                // School Name and Address (below logos)
                currentY = logoY + logoSize + 8; // Position below logos with 8mm gap
                doc.setFontSize(14);
                doc.setFont('times', 'bold'); // Old English style approximation
                doc.text('Eusebia Paz Arroyo Memorial National High School', centerX, currentY, { align: 'center' });
                
                currentY += 5; // Line break: 5mm space
                doc.setFontSize(10);
                doc.setFont('helvetica', 'normal');
                doc.text('Buluang, Baao, Camarines Sur', centerX, currentY, { align: 'center' });
                
                currentY += 12; // Line break: 6mm space
                doc.setFontSize(11);
                doc.setFont('helvetica', 'bold');
                doc.text('Inventory Custodian Slip', centerX, currentY, { align: 'center' });
                
                currentY += 5;
                doc.setFontSize(10);
                doc.setFont('helvetica', 'normal');
                doc.text(`Month: ${monthName} ${year}`, centerX, currentY, { align: 'center' });

                // Prepare table data
                const supplies = @json($supplies);
                const tableData = supplies.map(supply => [
                    supply.quantity || 0,
                    supply.unit || '-',
                    supply.sku || '-',
                    supply.item_name || '-',
                    supply.description || '-'
                ]);

                // Generate table
                currentY += 5;
                doc.autoTable({
                    startY: currentY,
                    head: [['Quantity', 'Unit', 'SKU', 'Item Name', 'Description']],
                    body: tableData,
                    theme: 'grid',
                    headStyles: {
                        fillColor: [41, 128, 185],
                        textColor: 255,
                        fontStyle: 'bold',
                        halign: 'center'
                    },
                    columnStyles: {
                        0: { halign: 'center', cellWidth: 20 },
                        1: { halign: 'center', cellWidth: 20 },
                        2: { halign: 'left', cellWidth: 30 },
                        3: { halign: 'left', cellWidth: 50 },
                        4: { halign: 'left', cellWidth: 'auto' }
                    },
                    styles: {
                        fontSize: 9,
                        cellPadding: 3
                    },
                    margin: { left: margin, right: margin }
                });

                // ========== SIGNATURE SECTION ==========
                // Get the Y position after the table (no gap)
                let finalY = doc.lastAutoTable.finalY;
                const signatureStartY = finalY;
                
                // Calculate column positions to match table width
                const tableStartX = margin;
                const tableWidth = pageWidth - (margin * 2);
                const columnWidth = tableWidth / 2;
                const col1X = tableStartX;
                const col2X = tableStartX + columnWidth;
                const boxHeight = 45; // Height of signature box
                
                // Draw thin border boxes
                // ========== BORDER THICKNESS CONTROL ==========
                // To change border line thickness, modify the value below:
                // - Smaller value (e.g., 0.1) = thinner lines
                // - Larger value (e.g., 0.5, 1.0) = thicker lines
                doc.setDrawColor(200, 200, 200); // Gray color to match table grid
                doc.setLineWidth(0.1); // Border thickness in mm (adjust this value)
                
                // Left box
                doc.rect(col1X, signatureStartY, columnWidth, boxHeight);
                // Right box  
                doc.rect(col2X, signatureStartY, columnWidth, boxHeight);
                // Middle divider line
                doc.line(col2X, signatureStartY, col2X, signatureStartY + boxHeight);
                
                // Column 1: Received from
                finalY = signatureStartY + 7;
                doc.setFontSize(10);
                doc.setFont('helvetica', 'bold');
                doc.text('Received from:', col1X + 5, finalY);
                
                finalY += 12; // Space for signature
                doc.setFont('helvetica', 'normal');
                doc.line(col1X + 5, finalY, col1X + columnWidth - 5, finalY); // Signature line
                doc.setFontSize(8);
                doc.text('(Signature over Printed Name)', col1X + columnWidth / 2, finalY + 3, { align: 'center' });
                
                finalY += 10;
                doc.line(col1X + 5, finalY, col1X + columnWidth - 5, finalY); // Position line
                doc.text('(Position/Office)', col1X + columnWidth / 2, finalY + 3, { align: 'center' });
                
                finalY += 10;
                doc.line(col1X + 5, finalY, col1X + columnWidth - 5, finalY); // Date line
                doc.text('(Date)', col1X + columnWidth / 2, finalY + 3, { align: 'center' });
                
                // Column 2: Received by
                finalY = signatureStartY + 7;
                doc.setFontSize(10);
                doc.setFont('helvetica', 'bold');
                doc.text('Received by:', col2X + 5, finalY);
                
                finalY += 12; // Space for signature
                doc.setFont('helvetica', 'normal');
                doc.line(col2X + 5, finalY, col2X + columnWidth - 5, finalY); // Signature line
                doc.setFontSize(8);
                doc.text('(Signature over Printed Name)', col2X + columnWidth / 2, finalY + 3, { align: 'center' });
                
                finalY += 10;
                doc.line(col2X + 5, finalY, col2X + columnWidth - 5, finalY); // Position line
                doc.text('(Position/Office)', col2X + columnWidth / 2, finalY + 3, { align: 'center' });
                
                finalY += 10;
                doc.line(col2X + 5, finalY, col2X + columnWidth - 5, finalY); // Date line
                doc.text('(Date)', col2X + columnWidth / 2, finalY + 3, { align: 'center' });

                // Add footer with page numbers
                const pageCount = doc.internal.getNumberOfPages();
                for (let i = 1; i <= pageCount; i++) {
                    doc.setPage(i);
                    doc.setFontSize(8);
                    doc.setFont('helvetica', 'normal');
                    doc.text(
                        `Page ${i} of ${pageCount}`,
                        pageWidth / 2,
                        pageHeight - 10,
                        { align: 'center' }
                    );
                }

                // Open in new tab
                window.open(doc.output('bloburl'), '_blank');

                Swal.close();
                Swal.fire({
                    icon: 'success',
                    title: 'PDF Generated!',
                    text: 'The report has been opened in a new tab.',
                    timer: 2000,
                    showConfirmButton: false
                });

            } catch (error) {
                console.error('PDF Generation Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to generate PDF. Please try again.'
                });
            }
        }

        // Helper function to convert image URL to base64
        function getBase64FromUrl(url) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = 'Anonymous';
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.width;
                    canvas.height = img.height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0);
                    const dataURL = canvas.toDataURL('image/png');
                    resolve(dataURL);
                };
                img.onerror = reject;
                img.src = url;
            });
        }
    </script>

    <style>
        .table-row-hover:hover {
            background-color: #f9fafc !important;
            transition: background-color 0.3s ease;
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

        .badge {
            font-size: 0.8rem;
        }

        #qr-reader {
            border: 2px solid #0dcaf0;
            border-radius: 10px;
        }
    </style>
@endsection
