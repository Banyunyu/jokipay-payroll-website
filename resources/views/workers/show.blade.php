@extends('layouts.app')

@section('title', 'Detail Worker - JokiPay')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                    <i class="fas fa-hard-hat fa-3x"></i>
                </div>
                <h4>{{ $worker->name }}</h4>
                <p class="text-muted">{{ $worker->game_expertise }}</p>
                <hr>
                <div class="text-start">
                    <p><i class="fas fa-envelope me-2"></i> {{ $worker->email }}</p>
                    <p><i class="fas fa-phone me-2"></i> {{ $worker->phone }}</p>
                    <p><i class="fas fa-calendar me-2"></i> {{ $worker->age }} tahun</p>
                    <p><i class="fas fa-map-marker-alt me-2"></i> {{ $worker->origin }}</p>
                    <p><i class="fas fa-gamepad me-2"></i> {{ $worker->game_expertise }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">📊 Statistik Worker</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="alert alert-success text-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                            <h3 class="mb-0">{{ $worker->total_orders_completed }}</h3>
                            <small>Order Selesai</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-users fa-2x"></i>
                            <h3 class="mb-0">{{ $worker->total_accounts_boosted }}</h3>
                            <small>Akun Di-boost</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="alert alert-warning text-center">
                            <i class="fas fa-money-bill-wave fa-2x"></i>
                            <h5 class="mb-0">Rp {{ number_format($worker->total_earning, 0, ',', '.') }}</h5>
                            <small>Total Earning</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="alert alert-primary text-center">
                            <i class="fas fa-wallet fa-2x"></i>
                            <h5 class="mb-0">Rp {{ number_format($worker->balance, 0, ',', '.') }}</h5>
                            <small>Balance (Saldo Tersedia)</small>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="alert alert-secondary text-center">
                            <i class="fas fa-history fa-2x"></i>
                            <h5 class="mb-0">Rp {{ number_format($worker->total_earning - $worker->balance, 0, ',', '.') }}</h5>
                            <small>Sudah Dicairkan</small>
                        </div>
                    </div>
                </div>
                
                @if($worker->bio)
                <div class="mt-3">
                    <strong>Bio:</strong>
                    <p class="text-muted mt-2">{{ $worker->bio }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Riwayat Pencairan (Payout History) -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-money-bill-wave text-success me-2"></i>Riwayat Pencairan
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jumlah Dicairkan</th>
                                <th>Saldo Sebelum</th>
                                <th>Saldo Sesudah</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($worker->payoutRequests as $payout)
                            <tr>
                                <td>{{ $payout->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-danger fw-bold">- Rp {{ number_format($payout->amount, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($payout->worker_balance_before, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($payout->worker_balance_after, 0, ',', '.') }}</td>
                                <td>
                                    @if($payout->status == 'pending')
                                        <span class="badge bg-warning">Menunggu</span>
                                    @elseif($payout->status == 'approved')
                                        <span class="badge bg-success">Disetujui</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td><small>{{ $payout->note ?? '-' }}</small></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2 opacity-25"></i>
                                    <p class="mb-0">Belum ada riwayat pencairan</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Riwayat Order -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-shopping-cart text-primary me-2"></i>Riwayat Order
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Order Number</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Pendapatan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($worker->orders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->customer_name }}<br><small>{{ $order->customer_contact }}</small></td>
                                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="text-success">Rp {{ number_format($order->worker_earning, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->work_status == 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($order->work_status == 'processing')
                                        <span class="badge bg-info">Proses</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                 </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2 opacity-25"></i>
                                    <p class="mb-0">Belum ada order</p>
                                 </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('workers.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>
@endsection