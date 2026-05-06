@extends('layouts.app')

@section('title', 'Edit Joki - JokiPay')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-edit text-primary me-2"></i>Edit Joki
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('jokis.update', $joki) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ $joki->name }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ $joki->username }}" readonly style="background-color: #e9ecef;">
                            <small class="text-muted">Username tidak bisa diubah</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $joki->email }}" readonly style="background-color: #e9ecef;">
                            <small class="text-muted">Email tidak bisa diubah</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ $joki->phone }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Game</label>
                            <select name="game_id" id="game_id" class="form-control" required>
                                @foreach($games as $game)
                                <option value="{{ $game->id }}" {{ $joki->game_id == $game->id ? 'selected' : '' }}>
                                    {{ $game->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rank Saat Ini</label>
                            <select name="current_rank" id="current_rank" class="form-control" required>
                                <option value="{{ $joki->current_rank }}">{{ $joki->current_rank }}</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">🎯 Target Rank (Rank yang ingin dijoki)</label>
                            <select name="target_rank" id="target_rank" class="form-control" required>
                                <option value="{{ $joki->target_rank }}">{{ $joki->target_rank ?? 'Pilih Target Rank' }}</option>
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <div class="alert alert-info" id="feeInfo">
                                <i class="fas fa-money-bill-wave me-2"></i>
                                <strong>Target Fee:</strong> Rp {{ number_format($joki->target_fee ?? 0, 0, ',', '.') }}
                                @if($joki->target_fee > 0)
                                <br><small class="text-muted">📈 Biaya joki dari {{ $joki->current_rank }} ke {{ $joki->target_rank }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('jokis.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Data rank untuk setiap game
    const rankData = {
        'Mobile Legends': ['Warrior', 'Elite', 'Master', 'Grandmaster', 'Epic', 'Legend', 'Mythic', 'Mythical Honor', 'Mythical Glory', 'Mythical Immortal'],
        'PUBG Mobile': ['Bronze', 'Silver', 'Gold', 'Platinum', 'Diamond', 'Crown', 'Ace', 'Ace Master', 'Ace Dominator', 'Conqueror'],
        'Free Fire': ['Bronze', 'Silver', 'Gold', 'Platinum', 'Diamond', 'Heroic', 'Grandmaster']
    };

    // Simpan nilai lama
    let oldCurrentRank = "{{ $joki->current_rank }}";
    let oldTargetRank = "{{ $joki->target_rank }}";

    function getGameName(selectElement) {
        return selectElement.options[selectElement.selectedIndex]?.text;
    }

    function getRankIndex(gameName, rank) {
        if (!rankData[gameName]) return -1;
        return rankData[gameName].indexOf(rank);
    }

    function calculateFee(gameName, currentRank, targetRank) {
        if (!gameName || !currentRank || !targetRank) return 0;
        
        const currentIndex = getRankIndex(gameName, currentRank);
        const targetIndex = getRankIndex(gameName, targetRank);
        
        if (currentIndex >= 0 && targetIndex > currentIndex) {
            const rankDiff = targetIndex - currentIndex;
            return rankDiff * 200000;
        }
        return 0;
    }

    function updateRanks() {
        const gameSelect = document.getElementById('game_id');
        const gameName = getGameName(gameSelect);
        const currentRankSelect = document.getElementById('current_rank');
        const targetRankSelect = document.getElementById('target_rank');
        
        if (gameName && rankData[gameName]) {
            const ranks = rankData[gameName];
            
            // Update current rank options
            currentRankSelect.innerHTML = '';
            ranks.forEach(rank => {
                const option = document.createElement('option');
                option.value = rank;
                option.textContent = rank;
                if (rank === oldCurrentRank) {
                    option.selected = true;
                }
                currentRankSelect.appendChild(option);
            });
            
            // Update target rank options
            targetRankSelect.innerHTML = '';
            ranks.forEach(rank => {
                const option = document.createElement('option');
                option.value = rank;
                option.textContent = rank;
                if (rank === oldTargetRank) {
                    option.selected = true;
                }
                targetRankSelect.appendChild(option);
            });
        }
        
        updateFee();
    }

    function updateFee() {
        const gameSelect = document.getElementById('game_id');
        const gameName = getGameName(gameSelect);
        const currentRank = document.getElementById('current_rank').value;
        const targetRank = document.getElementById('target_rank').value;
        const feeInfo = document.getElementById('feeInfo');
        
        if (gameName && currentRank && targetRank) {
            const fee = calculateFee(gameName, currentRank, targetRank);
            const currentIndex = getRankIndex(gameName, currentRank);
            const targetIndex = getRankIndex(gameName, targetRank);
            
            if (fee > 0 && targetIndex > currentIndex) {
                const rankDiff = targetIndex - currentIndex;
                feeInfo.innerHTML = `
                    <i class="fas fa-money-bill-wave me-2"></i>
                    <strong>💰 Target Fee:</strong> Rp ${fee.toLocaleString('id-ID')}<br>
                    <small class="text-muted">📈 Naik ${rankDiff} rank × Rp 200.000 (dari ${currentRank} ke ${targetRank})</small>
                `;
            } else if (currentRank === targetRank) {
                feeInfo.innerHTML = `
                    <i class="fas fa-exclamation-triangle me-2 text-warning"></i>
                    <span class="text-warning">⚠️ Rank target harus lebih tinggi dari rank saat ini!</span>
                `;
            } else {
                feeInfo.innerHTML = `
                    <i class="fas fa-info-circle me-2"></i>
                    <small>💰 Pilih rank target yang lebih tinggi dari rank saat ini</small>
                `;
            }
        } else {
            feeInfo.innerHTML = `
                <i class="fas fa-info-circle me-2"></i>
                <small>💰 Pilih rank target untuk menghitung ulang biaya joki</small>
            `;
        }
    }

    // Event listeners
    document.getElementById('game_id').addEventListener('change', function() {
        updateRanks();
    });
    
    document.getElementById('current_rank').addEventListener('change', function() {
        oldCurrentRank = this.value;
        updateFee();
    });
    
    document.getElementById('target_rank').addEventListener('change', function() {
        oldTargetRank = this.value;
        updateFee();
    });
    
    // Jalankan saat halaman load
    updateRanks();
</script>
@endsection