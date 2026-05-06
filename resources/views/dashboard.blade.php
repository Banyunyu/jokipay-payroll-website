    @extends('layouts.app')

    @section('title', 'Dashboard - JokiPay')

    @section('content')
    <!-- Welcome Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white" style="background: linear-gradient(135deg, #1a2a4f 0%, #2a3f6e 100%);">
                <div class="card-body py-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="display-6 mb-2">Welcome Back! 👋</h1>
                            <p class="mb-0 opacity-75">Manage your game boosting payroll system here</p>
                        </div>
                        <div class="text-end">
                            <i class="fas fa-gamepad fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Jokis</p>
                            <h2 class="mb-0">{{ $totalJokis ?? 0 }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-user-plus me-1"></i> +2 minggu ini
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Orders</p>
                            <h2 class="mb-0">{{ $totalOrders ?? 0 }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-shopping-cart fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-chart-line me-1"></i> +15% dari bulan lalu
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Revenue</p>
                            <h3 class="mb-0">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-money-bill-wave fa-2x text-warning"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-arrow-up me-1 text-success"></i> +8.2% growth
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Pending Payout</p>
                            <h3 class="mb-0">Rp {{ number_format($pendingPayout ?? 0, 0, ',', '.') }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-clock fa-2x text-danger"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-hourglass-half me-1"></i> Menunggu pencairan
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row Stats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Workers</p>
                            <h2 class="mb-0">{{ $totalWorkers ?? 0 }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-hard-hat fa-2x text-info"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-user-check me-1"></i> Siap bekerja
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Leaderboard -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-trophy text-warning me-2"></i> Top Joki Terlaris
                        </h5>
                        <a href="{{ route('leaderboard') }}" class="text-decoration-none small">Lihat semua →</a>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $topJokis = $topJokis ?? collect();
                    @endphp
                    
                    @forelse($topJokis->take(5) as $index => $joki)
                    <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                        <div class="flex-shrink-0">
                            @if($index == 0)
                                <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-crown text-white"></i>
                                </div>
                            @elseif($index == 1)
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;">
                                    <span>2</span>
                                </div>
                            @elseif($index == 2)
                                <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;">
                                    <span>3</span>
                                </div>
                            @else
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <span class="text-muted">{{ $index + 1 }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0">{{ $joki->name ?? 'Unknown' }}</h6>
                            <small class="text-muted">{{ $joki->game->name ?? '-' }} • {{ $joki->current_rank ?? '-' }}</small>
                        </div>
                        <div class="text-end">
                            <strong class="text-primary">Rp {{ number_format($joki->total_earning ?? 0, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-users fa-2x mb-2 opacity-25"></i>
                        <p class="mb-0">Belum ada data joki</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line text-primary me-2"></i> Pendapatan Per Bulan
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

 <!-- Recent Orders & Top Workers -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-receipt text-primary me-2"></i>Recent Orders
                    </h5>
                    <a href="{{ route('orders.index') }}" class="text-decoration-none small">Lihat semua →</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3">Order ID</th>
                                <th>Joki</th>
                                <th>Total</th>
                                <th class="pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($recentOrders ?? collect())->take(5) as $order)
                            <tr>
                                <td class="ps-3">
                                    <span class="fw-semibold small">{{ $order->order_number ?? 'N/A' }}</span>
                                    <br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</small>
                                 </td>
                                <td>{{ $order->joki->name ?? '-' }}</td>
                                <td class="fw-semibold">Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</td>
                                <td class="pe-3">
                                    @php
                                        $statusClass = match($order->work_status ?? 'pending') {
                                            'completed' => 'success',
                                            'processing' => 'info',
                                            'pending' => 'warning',
                                            default => 'secondary'
                                        };
                                        $statusText = match($order->work_status ?? 'pending') {
                                            'completed' => 'Selesai',
                                            'processing' => 'Proses',
                                            'pending' => 'Pending',
                                            default => ucfirst($order->work_status ?? 'pending')
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }} px-3 py-2 rounded-pill">{{ $statusText }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                                    <p>Belum ada order</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-hard-hat text-info me-2"></i>Top 5 Worker
                    </h5>
                    <a href="{{ route('workers.index') }}" class="text-decoration-none small">Lihat semua →</a>
                </div>
            </div>
            <div class="card-body p-0">
                @php $topWorkers = $topWorkers ?? collect(); @endphp
                @forelse($topWorkers->take(5) as $index => $worker)
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-hard-hat fa-sm"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $worker->name ?? 'Unknown' }}</div>
                            <small class="text-muted">{{ $worker->game_expertise ?? '-' }} | {{ $worker->total_orders_completed ?? 0 }} order</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-semibold text-success">Rp {{ number_format($worker->total_earning ?? 0, 0, ',', '.') }}</div>
                        <small class="text-muted">Saldo: Rp {{ number_format($worker->balance ?? 0, 0, ',', '.') }}</small>
                    </div>
                </div>
                @empty
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-hard-hat fa-3x mb-3 opacity-25"></i>
                    <p>Belum ada data worker</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2 text-primary"></i> Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <a href="{{ route('jokis.create') }}" class="text-decoration-none">
                                <div class="text-center p-3 border rounded-3 hover-shadow transition">
                                    <i class="fas fa-user-plus fa-2x text-primary mb-2"></i>
                                    <p class="mb-0 small fw-bold">Tambah Joki</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="{{ route('workers.create') }}" class="text-decoration-none">
                                <div class="text-center p-3 border rounded-3 hover-shadow transition">
                                    <i class="fas fa-hard-hat fa-2x text-info mb-2"></i>
                                    <p class="mb-0 small fw-bold">Tambah Worker</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="{{ route('orders.create') }}" class="text-decoration-none">
                                <div class="text-center p-3 border rounded-3 hover-shadow transition">
                                    <i class="fas fa-cart-plus fa-2x text-success mb-2"></i>
                                    <p class="mb-0 small fw-bold">Order Baru</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="{{ route('payouts.request') }}" class="text-decoration-none">
                                <div class="text-center p-3 border rounded-3 hover-shadow transition">
                                    <i class="fas fa-money-bill-wave fa-2x text-warning mb-2"></i>
                                    <p class="mb-0 small fw-bold">Request Payout</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-shadow {
            transition: all 0.3s ease;
        }
        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            background: #f8f9fa;
        }
        .card {
            border-radius: 16px !important;
        }
        .transition {
            transition: all 0.3s ease;
        }
    </style>
    @endsection
