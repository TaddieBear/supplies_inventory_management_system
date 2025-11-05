@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-4 py-3">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-0">
            <i class="fas fa-chart-line me-2"></i> Dashboard Overview
        </h3>
        <span class="text-muted">Welcome back, {{ Auth::user()->fname }} 👋</span>
    </div>

    <!-- ====== STATS CARDS ====== -->
    <div class="row g-4 mb-4">
        @php
            $cards = [
                ['icon' => 'fa-boxes', 'color' => 'primary', 'title' => 'Total Supplies', 'value' => $totalSupplies],
                ['icon' => 'fa-tags', 'color' => 'success', 'title' => 'Categories', 'value' => $totalCategories],
                ['icon' => 'fa-clock', 'color' => 'warning', 'title' => 'Pending Requests', 'value' => $pendingRequests],
                ['icon' => 'fa-check-circle', 'color' => 'info', 'title' => 'Approved Requests', 'value' => $approvedRequests],
            ];
        @endphp

        @foreach($cards as $card)
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 hover-shadow transition">
                <div class="card-body d-flex align-items-center">
                    <div class="icon bg-{{ $card['color'] }} text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                        style="width:55px;height:55px;">
                        <i class="fas {{ $card['icon'] }} fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">{{ $card['title'] }}</h6>
                        <h4 class="fw-bold mb-0 text-{{ $card['color'] }}">{{ $card['value'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- ====== CHART & LOW STOCK ====== -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-transparent border-0 fw-bold text-primary">
                    <i class="fas fa-chart-bar me-2"></i> Monthly Request Trends
                </div>
                <div class="card-body">
                    <canvas id="requestChart" height="150"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-transparent border-0 fw-bold text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i> Low Stock Alerts
                </div>
                <div class="card-body">
                    @if($lowStockSupplies->isEmpty())
                        <p class="text-muted mb-0 text-center">All supplies are sufficiently stocked ✅</p>
                    @else
                        <ul class="list-group list-group-flush small">
                            @foreach($lowStockSupplies as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                <span>{{ $item->item_name }}</span>
                                <span class="badge bg-warning text-dark">{{ $item->quantity }}</span>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ====== TOP REQUESTED & RECENT ACTIVITY ====== -->
    <div class="row g-4 mt-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-transparent border-0 fw-bold text-success">
                    <i class="fas fa-trophy me-2"></i> Top Requested Supplies
                </div>
                <div class="card-body">
                    @if($topRequested->isEmpty())
                        <p class="text-muted text-center mb-0">No top requested items yet.</p>
                    @else
                        <ul class="list-group list-group-flush small">
                            @foreach($topRequested as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    {{ $item->supply->item_name ?? 'Unknown' }}
                                    <span class="badge bg-success">{{ $item->total_requested }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-transparent border-0 fw-bold text-primary">
                    <i class="fas fa-history me-2"></i> Recent Activity
                </div>
                <div class="card-body">
                    @if($recentActivities->isEmpty())
                        <p class="text-muted text-center mb-0">No recent activity.</p>
                    @else
                        <ul class="list-group list-group-flush small">
                            @foreach($recentActivities as $log)
                                <li class="list-group-item border-0 px-0">
                                    <span class="fw-semibold text-dark">{{ $log->user->fname }}:</span>
                                    {{ $log->action }}
                                    <br>
                                    <small class="text-muted">{{ $log->created_at->format('M d, Y - h:i A') }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Chart.js (keep the include) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('requestChart');

    const months = @json($requestMonths);
    const counts = @json($requestCounts);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Requests',
                data: counts,
                backgroundColor: 'rgba(13,110,253,0.8)',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>


<style>
.hover-shadow:hover { box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.08) !important; transform: translateY(-3px); }
.transition { transition: all 0.2s ease-in-out; }
</style>
@endsection
