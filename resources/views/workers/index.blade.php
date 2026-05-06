@extends('layouts.app')

@section('title', 'Data Worker - JokiPay')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-hard-hat text-primary me-2"></i>Data Worker
            </h5>
            <a href="{{ route('workers.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Worker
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

        <!-- Tab Navigation -->
        <ul class="nav nav-tabs mb-4" id="workerTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="ml-tab" data-bs-toggle="tab" data-bs-target="#ml" type="button" role="tab">
                    <i class="fas fa-gamepad me-1"></i> Mobile Legends
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pubg-tab" data-bs-toggle="tab" data-bs-target="#pubg" type="button" role="tab">
                    <i class="fas fa-gamepad me-1"></i> PUBG Mobile
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="ff-tab" data-bs-toggle="tab" data-bs-target="#ff" type="button" role="tab">
                    <i class="fas fa-gamepad me-1"></i> Free Fire
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="workerTabContent">
            <!-- Tab Mobile Legends -->
            <div class="tab-pane fade show active" id="ml" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nama & Kontak</th>
                                <th>Email</th>
                                <th>Asal</th>
                                <th>Umur</th>
                                <th>Order</th>
                                <th>Total Earning</th>
                                <th>Balance</th>
                                <th>Sudah Dicairkan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $mlWorkers = $workers->where('game_expertise', 'Mobile Legends'); @endphp
                            @forelse($mlWorkers as $index => $worker)
                            @php
                                $totalWithdrawn = $worker->total_earning - $worker->balance;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                            <i class="fas fa-hard-hat fa-sm"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $worker->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $worker->phone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $worker->email }}</td>
                                <td>{{ $worker->origin }}</td>
                                <td>{{ $worker->age }} thn</td>
                                <td><span class="badge bg-success">{{ $worker->total_orders_completed }} order</span></td>
                                <td class="text-success fw-bold">Rp {{ number_format($worker->total_earning, 0, ',', '.') }}</td>
                                <td class="text-info fw-bold">Rp {{ number_format($worker->balance, 0, ',', '.') }}</td>
                                <td class="text-danger fw-bold">Rp {{ number_format($totalWithdrawn, 0, ',', '.') }}</td>
                                <td>
                                    @if($worker->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('workers.show', $worker) }}" class="btn btn-info text-white" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('workers.edit', $worker) }}" class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('workers.destroy', $worker) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus worker {{ $worker->name }}?')">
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
                                <td colspan="11" class="text-center py-5 text-muted">
                                    <i class="fas fa-hard-hat fa-3x mb-3 opacity-25"></i>
                                    <p>Belum ada worker untuk game Mobile Legends</p>
                                    <a href="{{ route('workers.create') }}" class="btn btn-primary btn-sm">Tambah Worker</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab PUBG Mobile -->
            <div class="tab-pane fade" id="pubg" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nama & Kontak</th>
                                <th>Email</th>
                                <th>Asal</th>
                                <th>Umur</th>
                                <th>Order</th>
                                <th>Total Earning</th>
                                <th>Balance</th>
                                <th>Sudah Dicairkan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $pubgWorkers = $workers->where('game_expertise', 'PUBG Mobile'); @endphp
                            @forelse($pubgWorkers as $index => $worker)
                            @php
                                $totalWithdrawn = $worker->total_earning - $worker->balance;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                            <i class="fas fa-hard-hat fa-sm"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $worker->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $worker->phone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $worker->email }}</td>
                                <td>{{ $worker->origin }}</td>
                                <td>{{ $worker->age }} thn</td>
                                <td><span class="badge bg-success">{{ $worker->total_orders_completed }} order</span></td>
                                <td class="text-success fw-bold">Rp {{ number_format($worker->total_earning, 0, ',', '.') }}</td>
                                <td class="text-info fw-bold">Rp {{ number_format($worker->balance, 0, ',', '.') }}</td>
                                <td class="text-danger fw-bold">Rp {{ number_format($totalWithdrawn, 0, ',', '.') }}</td>
                                <td>
                                    @if($worker->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('workers.show', $worker) }}" class="btn btn-info text-white" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('workers.edit', $worker) }}" class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('workers.destroy', $worker) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus worker {{ $worker->name }}?')">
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
                                <td colspan="11" class="text-center py-5 text-muted">
                                    <i class="fas fa-hard-hat fa-3x mb-3 opacity-25"></i>
                                    <p>Belum ada worker untuk game PUBG Mobile</p>
                                    <a href="{{ route('workers.create') }}" class="btn btn-primary btn-sm">Tambah Worker</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Free Fire -->
            <div class="tab-pane fade" id="ff" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nama & Kontak</th>
                                <th>Email</th>
                                <th>Asal</th>
                                <th>Umur</th>
                                <th>Order</th>
                                <th>Total Earning</th>
                                <th>Balance</th>
                                <th>Sudah Dicairkan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $ffWorkers = $workers->where('game_expertise', 'Free Fire'); @endphp
                            @forelse($ffWorkers as $index => $worker)
                            @php
                                $totalWithdrawn = $worker->total_earning - $worker->balance;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                            <i class="fas fa-hard-hat fa-sm"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $worker->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $worker->phone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $worker->email }}</td>
                                <td>{{ $worker->origin }}</td>
                                <td>{{ $worker->age }} thn</td>
                                <td><span class="badge bg-success">{{ $worker->total_orders_completed }} order</span></td>
                                <td class="text-success fw-bold">Rp {{ number_format($worker->total_earning, 0, ',', '.') }}</td>
                                <td class="text-info fw-bold">Rp {{ number_format($worker->balance, 0, ',', '.') }}</td>
                                <td class="text-danger fw-bold">Rp {{ number_format($totalWithdrawn, 0, ',', '.') }}</td>
                                <td>
                                    @if($worker->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('workers.show', $worker) }}" class="btn btn-info text-white" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('workers.edit', $worker) }}" class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('workers.destroy', $worker) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus worker {{ $worker->name }}?')">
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
                                <td colspan="11" class="text-center py-5 text-muted">
                                    <i class="fas fa-hard-hat fa-3x mb-3 opacity-25"></i>
                                    <p>Belum ada worker untuk game Free Fire</p>
                                    <a href="{{ route('workers.create') }}" class="btn btn-primary btn-sm">Tambah Worker</a>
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

<style>
    .nav-tabs .nav-link {
        color: #1a2a4f;
        font-weight: 500;
        padding: 10px 20px;
    }
    .nav-tabs .nav-link.active {
        color: #1a2a4f;
        border-bottom: 3px solid #1a2a4f;
        font-weight: 600;
    }
    .nav-tabs .nav-link:hover {
        border-color: #1a2a4f;
    }
</style>
@endsection