@extends('layouts.app')

@section('title', 'Data Joki - JokiPay')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-users text-primary me-2"></i>Data Joki
            </h5>
            <a href="{{ route('jokis.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Joki
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Game</th>
                        <th>Rank Saat Ini</th>
                        <th>🎯 Target Rank</th>
                        <th>💰 Target Fee</th>
                        <th>Total Earning</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jokis as $index => $joki)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                    <small>{{ substr($joki->name, 0, 1) }}</small>
                                </div>
                                <strong>{{ $joki->name }}</strong>
                            </div>
                        </td>
                        <td>{{ $joki->username }}</td>
                        <td><span class="badge bg-secondary">{{ $joki->game->name ?? '-' }}</span></td>
                        <td><span class="badge bg-primary">{{ $joki->current_rank }}</span></td>
                        <td><span class="badge bg-success">{{ $joki->target_rank ?? '-' }}</span></td>
                        <td class="text-success fw-bold">Rp {{ number_format($joki->target_fee ?? 0, 0, ',', '.') }}</td>
                        <td class="text-primary">Rp {{ number_format($joki->total_earning, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('jokis.show', $joki) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('jokis.edit', $joki) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('jokis.destroy', $joki) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-users fa-3x mb-3 opacity-25"></i>
                            <p>Belum ada data joki</p>
                            <a href="{{ route('jokis.create') }}" class="btn btn-primary btn-sm">Tambah Joki</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection