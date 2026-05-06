@extends('layouts.app')

@section('title', 'Update Status Order - JokiPay')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-edit text-primary me-2"></i>Update Status Order
                </h5>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Order Number</label>
                        <input type="text" class="form-control" value="{{ $order->order_number }}" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Joki</label>
                        <input type="text" class="form-control" value="{{ $order->joki->name ?? '-' }} ({{ $order->joki->game->name ?? '-' }})" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Worker</label>
                        <input type="text" class="form-control" value="{{ $order->worker->name ?? '-' }} ({{ $order->worker->game_expertise ?? '-' }})" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <input type="text" class="form-control" value="{{ $order->customer_name }} ({{ $order->customer_contact }})" readonly>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Harga</label>
                            <input type="text" class="form-control text-success fw-bold" value="Rp {{ number_format($order->total_price, 0, ',', '.') }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Worker Earning (30%)</label>
                            <input type="text" class="form-control text-info fw-bold" value="Rp {{ number_format($order->worker_earning ?? 0, 0, ',', '.') }}" readonly>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estimasi Pengerjaan</label>
                            <input type="text" class="form-control" value="{{ $order->estimated_days ?? '-' }} hari" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estimasi Selesai</label>
                            <input type="text" class="form-control" value="{{ $order->estimated_completion ? \Carbon\Carbon::parse($order->estimated_completion)->format('d/m/Y') : '-' }}" readonly>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Status Pekerjaan <span class="text-danger">*</span></label>
                        <select name="work_status" class="form-control form-control-lg" required>
                            <option value="pending" {{ $order->work_status == 'pending' ? 'selected' : '' }}>⏳ Belum Dikerjakan</option>
                            <option value="processing" {{ $order->work_status == 'processing' ? 'selected' : '' }}>🔄 Sedang Proses</option>
                            <option value="completed" {{ $order->work_status == 'completed' ? 'selected' : '' }}>✅ Selesai</option>
                        </select>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>Jika status diubah menjadi <strong>Selesai</strong>:
                            <br>• Komisi joki akan masuk ke Total Earning
                            <br>• Worker earning akan masuk ke Total Earning worker
                        </small>
                    </div>
                    
                    <div class="mt-3 d-flex gap-2">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection