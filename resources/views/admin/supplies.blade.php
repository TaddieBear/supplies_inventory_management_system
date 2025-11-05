@extends('layouts.app')

@section('title', 'Supplies Management')

@section('content')
    <div class="container-fluid py-4">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary">
                <i class="fa-solid fa-boxes-stacked me-2"></i> Supplies Management
            </h4>
            <div>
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
                                        <img src="{{ asset('storage/' . $supply->supply_img) }}" alt="Supply Image"
                                            class="rounded border shadow-sm" width="60" height="60"
                                            style="object-fit: cover;">
                                    @else
                                        <span class="text-muted fst-italic">No Image</span>
                                    @endif
                                </td>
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
                            <div class="modal fade" id="editSupplyModal{{ $supply->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content rounded-4 shadow">
                                        <div class="modal-header bg-warning text-dark rounded-top-4">
                                            <h5 class="modal-title"><i class="fa fa-edit me-2"></i>Edit Supply</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.supplies.update', $supply->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf @method('PATCH')
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Item Name</label>
                                                        <input type="text" name="item_name" class="form-control"
                                                            value="{{ $supply->item_name }}">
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
                                                        <label class="form-label fw-semibold">Description</label>
                                                        <textarea name="description" class="form-control" rows="2">{{ $supply->description }}</textarea>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Quantity</label>
                                                        <input type="number" name="quantity" class="form-control"
                                                            value="{{ $supply->quantity }}">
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
                                                                    src="{{ asset('storage/' . $supply->supply_img) }}"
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
                                                <button type="submit"
                                                    class="btn btn-warning rounded-pill px-3">Update</button>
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

                <form action="{{ route('admin.supplies.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Item Name</label>
                                <input type="text" name="item_name" class="form-control"
                                    placeholder="Enter supply name" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-select">
                                    <option value="">Uncategorized</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Enter description"></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control" placeholder="Enter quantity"
                                    min="0" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Unit</label>
                                <input type="text" name="unit" class="form-control"
                                    placeholder="e.g. pcs, box, ream">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Type</label>
                                <select name="item_type" class="form-select" required>
                                    <option value="consumable">Consumable</option>
                                    <option value="non_consumable">Non-Consumable</option>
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
                        <button class="btn btn-primary">Save</button>
                    </div>
                </form>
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
