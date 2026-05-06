@extends('layouts.app')

@section('title', 'Tambah Joki - JokiPay')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-user-plus text-primary me-2"></i>Tambah Joki Baru
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('jokis.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telepon <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Game <span class="text-danger">*</span></label>
                            <select name="game_id" id="game_id" class="form-control" required>
                                <option value="">Pilih Game</option>
                                @foreach($games as $game)
                                <option value="{{ $game->id }}">{{ $game->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rank Saat Ini <span class="text-danger">*</span></label>
                            <select name="current_rank" id="current_rank" class="form-control" required>
                                <option value="">Pilih Game Terlebih Dahulu</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Target Rank <span class="text-danger">*</span></label>
                            <select name="target_rank" id="target_rank" class="form-control" required>
                                <option value="">Pilih Game Terlebih Dahulu</option>
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <div class="alert alert-info" id="feeInfo">
                                <i class="fas fa-info-circle me-2"></i>
                                <small>💰 Pilih rank target untuk melihat estimasi biaya</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('jokis.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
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
            currentRankSelect.innerHTML = '<option value="">Pilih Rank Saat Ini</option>';
            ranks.forEach(rank => {
                const option = document.createElement('option');
                option.value = rank;
                option.textContent = rank;
                currentRankSelect.appendChild(option);
            });
            
            // Update target rank options
            targetRankSelect.innerHTML = '<option value="">Pilih Rank Target</option>';
            ranks.forEach(rank => {
                const option = document.createElement('option');
                option.value = rank;
                option.textContent = rank;
                targetRankSelect.appendChild(option);
            });
        } else {
            currentRankSelect.innerHTML = '<option value="">Pilih Game Terlebih Dahulu</option>';
            targetRankSelect.innerHTML = '<option value="">Pilih Game Terlebih Dahulu</option>';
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
                    <strong>Estimasi Biaya Joki:</strong> Rp ${fee.toLocaleString('id-ID')}<br>
                    <small class="text-muted">📈 Naik ${rankDiff} rank × Rp 200.000</small>
                `;
            } else if (currentRank === targetRank) {
                feeInfo.innerHTML = `
                    <i class="fas fa-exclamation-triangle me-2 text-warning"></i>
                    <span class="text-warning">⚠️ Rank target harus lebih tinggi dari rank saat ini!</span>
                `;
            } else {
                feeInfo.innerHTML = `
                    <i class="fas fa-info-circle me-2"></i>
                    <small>💰 Pilih rank target untuk melihat estimasi biaya</small>
                `;
            }
        } else {
            feeInfo.innerHTML = `
                <i class="fas fa-info-circle me-2"></i>
                <small>💰 Pilih game, rank saat ini, dan rank target untuk melihat estimasi biaya</small>
            `;
        }
    }

    document.getElementById('game_id').addEventListener('change', updateRanks);
    document.getElementById('current_rank').addEventListener('change', updateFee);
    document.getElementById('target_rank').addEventListener('change', updateFee);
</script>
@endsection