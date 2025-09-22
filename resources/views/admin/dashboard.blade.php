@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">
            <i class="fas fa-chart-line me-2 text-primary"></i> Dashboard
        </h3>
        <span class="text-muted">Welcome back, {{ Auth::user()->name ?? 'User' }} 👋</span>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px; height:50px;">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Supplies</h6>
                        <h4 class="fw-bold mb-0">1,250</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px; height:50px;">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Items Added</h6>
                        <h4 class="fw-bold mb-0">320</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px; height:50px;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Low Stock</h6>
                        <h4 class="fw-bold mb-0">15</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="icon bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px; height:50px;">
                        <i class="fas fa-trash-alt"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Disposed</h6>
                        <h4 class="fw-bold mb-0">42</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Activity -->
    <div class="row g-4">
        <!-- Inventory Trend Chart -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-transparent border-0">
                    <h6 class="fw-bold mb-0"><i class="fas fa-chart-bar me-2 text-primary"></i>Inventory Trends</h6>
                </div>
                <div class="card-body">
                    <canvas id="inventoryChart" height="150"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-transparent border-0">
                    <h6 class="fw-bold mb-0"><i class="fas fa-history me-2 text-primary"></i>Recent Activity</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item border-0 px-0">📦 Added <strong>100 Notebooks</strong></li>
                        <li class="list-group-item border-0 px-0">✏️ Restocked <strong>50 Pencils</strong></li>
                        <li class="list-group-item border-0 px-0">🗑️ Disposed <strong>5 Old Markers</strong></li>
                        <li class="list-group-item border-0 px-0">📌 Updated <strong>Inventory Records</strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('inventoryChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Items Added',
                data: [120, 190, 150, 200, 180, 220],
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.2)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Items Disposed',
                data: [20, 15, 30, 10, 25, 18],
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220,53,69,0.2)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endsection
