@extends('layouts.app')

@section('title', 'Data Order - JokiPay')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-shopping-cart text-primary me-2"></i>Data Order
            </h5>
            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Order
            </a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Order Number</th>
                        <th>Joki</th>
                        <th>Worker</th>
                        <th>Customer</th>
                        <th>Target Joki</th>
                        <th>Total</th>
                        <th>Worker Earning</th>
                        <th>Estimasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->order_number }}</strong>
                            <br>
                            <small class="text-muted">{{ $order->created_at->format('d/m/Y') }}</small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                    <small>{{ substr($order->joki->name ?? '-', 0, 1) }}</small>
                                </div>
                                <div>
                                    <strong>{{ $order->joki->name ?? '-' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $order->joki->game->name ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                    <i class="fas fa-hard-hat fa-xs"></i>
                                </div>
                                <div>
                                    <strong>{{ $order->worker->name ?? '-' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $order->worker->game_expertise ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            {{ $order->customer_name }}
                            <br>
                            <small class="text-muted">{{ $order->customer_contact }}</small>
                        </td>
                        <td>
                            <small>
                                {{ $order->joki->current_rank ?? '-' }} 
                                <i class="fas fa-arrow-right text-muted mx-1"></i> 
                                {{ $order->joki->target_rank ?? '-' }}
                            </small>
                            <br>
                            <small class="text-muted">Fee: Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</small>
                        </td>
                        <td>
                            <div>Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</div>
                            <small class="text-success">Komisi Joki: Rp {{ number_format($order->joki_commission ?? 0, 0, ',', '.') }}</small>
                        </td>
                        <td class="text-info fw-bold">
                            Rp {{ number_format($order->worker_earning ?? 0, 0, ',', '.') }}
                            <br>
                            <small class="text-muted">(30% dari total)</small>
                        </td>
                        <td>
                            <small>{{ $order->estimated_days ?? '-' }} hari</small>
                            <br>
                            @if($order->estimated_completion)
                                <small class="text-muted">Selesai: {{ \Carbon\Carbon::parse($order->estimated_completion)->format('d/m/Y') }}</small>
                            @else
                                <small class="text-muted">-</small>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusClass = [
                                    'pending' => 'secondary',
                                    'processing' => 'info',
                                    'completed' => 'success'
                                ];
                                $statusText = [
                                    'pending' => '⏳ Belum Dikerjakan',
                                    'processing' => '🔄 Sedang Proses',
                                    'completed' => '✅ Selesai'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusClass[$order->work_status] ?? 'secondary' }}" style="font-size: 0.8rem;">
                                {{ $statusText[$order->work_status] ?? $order->work_status }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning" title="Update Status">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus order ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                            <p>Belum ada order</p>
                            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">Tambah Order</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection