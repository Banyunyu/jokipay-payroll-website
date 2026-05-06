@extends('layouts.app')

@section('title', 'Detail Joki - JokiPay')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-user text-primary me-2"></i>Detail Joki
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 150px;">Nama Lengkap</th>
                                <td>: {{ $joki->name }}</td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td>: {{ $joki->username }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>: {{ $joki->email }}</td>
                            </tr>
                            <tr>
                                <th>Telepon</th>
                                <td>: {{ $joki->phone }}</td>
                            </tr>
                            <tr>
                                <th>Game</th>
                                <td>: {{ $joki->game->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Rank Saat Ini</th>
                                <td>: <span class="badge bg-primary">{{ $joki->current_rank }}</span></td>
                            </tr>
                            <tr>
                                <th>🎯 Target Rank (Yang ingin dijoki)</th>
                                <td>: <span class="badge bg-success">{{ $joki->target_rank ?? 'Belum ditentukan' }}</span></td>
                            </table>
                            <tr>
                                <th>💰 Target Fee (Biaya Joki)</th>
                                <td>: <strong class="text-success">Rp {{ number_format($joki->target_fee ?? 0, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <th>📊 Total Earning</th>
                                <td>: <strong class="text-primary">Rp {{ number_format($joki->total_earning, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <th>⏳ Pending Payout</th>
                                <td>: <strong class="text-warning">Rp {{ number_format($joki->pending_payout, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <th>⭐ Rating</th>
                                <td>: 
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= round($averageRating) ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                    ({{ number_format($averageRating, 1) }})
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('jokis.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <a href="{{ route('jokis.edit', $joki) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection