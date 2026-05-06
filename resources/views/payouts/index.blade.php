@extends('layouts.app')

@section('title', 'Request Payout - JokiPay')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-money-bill-wave text-primary me-2"></i>Request Payout
            </h5>
            <a href="{{ route('payouts.request') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Buat Request Baru
            </a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Worker</th>
                        <th>Game</th>
                        <th>Jumlah Request</th>
                        <th>Saldo Sebelum</th>
                        <th>Saldo Sesudah</th>
                        <th>Status</th>
                        <th>Tanggal Request</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payoutRequests as $req)
                    <tr>
                        <td>
                            <strong>{{ $req->worker->name ?? '-' }}</strong>
                            <br>
                            <small class="text-muted">{{ $req->worker->email ?? '-' }}</small>
                        </td>
                        <td><span class="badge bg-primary">{{ $req->worker->game_expertise ?? '-' }}</span></td>
                        <td class="text-warning fw-bold">Rp {{ number_format($req->amount, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($req->worker_balance_before, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($req->worker_balance_after, 0, ',', '.') }}</td>
                        <td>
                            @if($req->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($req->status == 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($req->status == 'pending')
                                <form action="{{ route('payouts.approve', $req) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm btn-success">Approve</button>
                                </form>
                                <form action="{{ route('payouts.reject', $req) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm btn-danger">Reject</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <td><td colspan="8" class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                        <p>Belum ada request payout</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection