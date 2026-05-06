@extends('layouts.app')

@section('title', 'Leaderboard - JokiPay')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="mb-0">
                        <i class="fas fa-trophy text-warning me-2"></i>Leaderboard
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Filter by Game</label>
                            <select name="game_id" class="form-control" onchange="this.form.submit()">
                                <option value="">Semua Game</option>
                                @foreach($games as $game)
                                <option value="{{ $game->id }}" {{ $gameId == $game->id ? 'selected' : '' }}>
                                    {{ $game->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="mb-0">
                        <i class="fas fa-users text-primary me-2"></i>Top Joki Terlaris
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($topJokis as $index => $joki)
                    <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                        <div class="me-3" style="width: 40px;">
                            @if($index == 0) 
                                <span class="badge bg-warning rounded-circle p-2">🥇</span>
                            @elseif($index == 1) 
                                <span class="badge bg-secondary rounded-circle p-2">🥈</span>
                            @elseif($index == 2) 
                                <span class="badge bg-danger rounded-circle p-2">🥉</span>
                            @else 
                                <span class="badge bg-light text-dark rounded-circle p-2">{{ $index+1 }}</span>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <strong>{{ $joki->name }}</strong>
                            <br>
                            <small class="text-muted">{{ $joki->game->name ?? '-' }} | {{ $joki->current_rank ?? '-' }}</small>
                        </div>
                        <div class="text-end">
                            <strong class="text-success">Rp {{ number_format($joki->total_earning, 0, ',', '.') }}</strong>
                            <br>
                            <small class="text-muted">{{ $joki->orders_count ?? 0 }} order</small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-users fa-3x mb-3 opacity-25"></i>
                        <p>Belum ada data joki</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="mb-0">
                        <i class="fas fa-hard-hat text-info me-2"></i>Top Worker Terlaris
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($topWorkers as $index => $worker)
                    <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                        <div class="me-3" style="width: 40px;">
                            @if($index == 0) 
                                <span class="badge bg-warning rounded-circle p-2">🥇</span>
                            @elseif($index == 1) 
                                <span class="badge bg-secondary rounded-circle p-2">🥈</span>
                            @elseif($index == 2) 
                                <span class="badge bg-danger rounded-circle p-2">🥉</span>
                            @else 
                                <span class="badge bg-light text-dark rounded-circle p-2">{{ $index+1 }}</span>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <strong>{{ $worker->name }}</strong>
                            <br>
                            <small class="text-muted">{{ $worker->game_expertise }} | {{ $worker->origin }}</small>
                        </div>
                        <div class="text-end">
                            <strong class="text-success">Rp {{ number_format($worker->total_earning, 0, ',', '.') }}</strong>
                            <br>
                            <small class="text-muted">{{ $worker->total_orders_completed }} order selesai</small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-hard-hat fa-3x mb-3 opacity-25"></i>
                        <p>Belum ada data worker</p>
                        <a href="{{ route('workers.create') }}" class="btn btn-primary btn-sm">Tambah Worker</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection