@'
@extends('layouts.app')

@section('title', 'Edit Worker - JokiPay')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-edit text-primary me-2"></i>Edit Worker
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('workers.update', $worker) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ $worker->name }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="{{ $worker->email }}" readonly>
                            <small class="text-muted">Email tidak bisa diubah</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ $worker->phone }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Umur</label>
                            <input type="number" name="age" class="form-control" value="{{ $worker->age }}" min="17" max="60" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Asal Daerah</label>
                            <input type="text" name="origin" class="form-control" value="{{ $worker->origin }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Game Expertise</label>
                            <select name="game_expertise" class="form-control" required>
                                <option value="Mobile Legends" {{ $worker->game_expertise == 'Mobile Legends' ? 'selected' : '' }}>Mobile Legends</option>
                                <option value="PUBG Mobile" {{ $worker->game_expertise == 'PUBG Mobile' ? 'selected' : '' }}>PUBG Mobile</option>
                                <option value="Free Fire" {{ $worker->game_expertise == 'Free Fire' ? 'selected' : '' }}>Free Fire</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rank Saat Ini</label>
                            <select name="current_rank" class="form-control" required>
                                @if($worker->game_expertise == 'Mobile Legends')
                                    <option value="Warrior" {{ $worker->current_rank == 'Warrior' ? 'selected' : '' }}>Warrior</option>
                                    <option value="Elite" {{ $worker->current_rank == 'Elite' ? 'selected' : '' }}>Elite</option>
                                    <option value="Master" {{ $worker->current_rank == 'Master' ? 'selected' : '' }}>Master</option>
                                    <option value="Grandmaster" {{ $worker->current_rank == 'Grandmaster' ? 'selected' : '' }}>Grandmaster</option>
                                    <option value="Epic" {{ $worker->current_rank == 'Epic' ? 'selected' : '' }}>Epic</option>
                                    <option value="Legend" {{ $worker->current_rank == 'Legend' ? 'selected' : '' }}>Legend</option>
                                    <option value="Mythic" {{ $worker->current_rank == 'Mythic' ? 'selected' : '' }}>Mythic</option>
                                    <option value="Mythical Honor" {{ $worker->current_rank == 'Mythical Honor' ? 'selected' : '' }}>Mythical Honor</option>
                                    <option value="Mythical Glory" {{ $worker->current_rank == 'Mythical Glory' ? 'selected' : '' }}>Mythical Glory</option>
                                    <option value="Mythical Immortal" {{ $worker->current_rank == 'Mythical Immortal' ? 'selected' : '' }}>Mythical Immortal</option>
                                @elseif($worker->game_expertise == 'PUBG Mobile')
                                    <option value="Bronze" {{ $worker->current_rank == 'Bronze' ? 'selected' : '' }}>Bronze</option>
                                    <option value="Silver" {{ $worker->current_rank == 'Silver' ? 'selected' : '' }}>Silver</option>
                                    <option value="Gold" {{ $worker->current_rank == 'Gold' ? 'selected' : '' }}>Gold</option>
                                    <option value="Platinum" {{ $worker->current_rank == 'Platinum' ? 'selected' : '' }}>Platinum</option>
                                    <option value="Diamond" {{ $worker->current_rank == 'Diamond' ? 'selected' : '' }}>Diamond</option>
                                    <option value="Crown" {{ $worker->current_rank == 'Crown' ? 'selected' : '' }}>Crown</option>
                                    <option value="Ace" {{ $worker->current_rank == 'Ace' ? 'selected' : '' }}>Ace</option>
                                    <option value="Ace Master" {{ $worker->current_rank == 'Ace Master' ? 'selected' : '' }}>Ace Master</option>
                                    <option value="Ace Dominator" {{ $worker->current_rank == 'Ace Dominator' ? 'selected' : '' }}>Ace Dominator</option>
                                    <option value="Conqueror" {{ $worker->current_rank == 'Conqueror' ? 'selected' : '' }}>Conqueror</option>
                                @else
                                    <option value="Bronze" {{ $worker->current_rank == 'Bronze' ? 'selected' : '' }}>Bronze</option>
                                    <option value="Silver" {{ $worker->current_rank == 'Silver' ? 'selected' : '' }}>Silver</option>
                                    <option value="Gold" {{ $worker->current_rank == 'Gold' ? 'selected' : '' }}>Gold</option>
                                    <option value="Platinum" {{ $worker->current_rank == 'Platinum' ? 'selected' : '' }}>Platinum</option>
                                    <option value="Diamond" {{ $worker->current_rank == 'Diamond' ? 'selected' : '' }}>Diamond</option>
                                    <option value="Heroic" {{ $worker->current_rank == 'Heroic' ? 'selected' : '' }}>Heroic</option>
                                    <option value="Grandmaster" {{ $worker->current_rank == 'Grandmaster' ? 'selected' : '' }}>Grandmaster</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Status</label>
                            <select name="is_active" class="form-control">
                                <option value="1" {{ $worker->is_active ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ !$worker->is_active ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Bio / Deskripsi</label>
                            <textarea name="bio" class="form-control" rows="3">{{ $worker->bio }}</textarea>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('workers.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Worker
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Update rank dropdown berdasarkan game yang dipilih
    document.querySelector('select[name="game_expertise"]').addEventListener('change', function() {
        const game = this.value;
        const rankSelect = document.querySelector('select[name="current_rank"]');
        let ranks = [];
        
        if (game === 'Mobile Legends') {
            ranks = ['Warrior', 'Elite', 'Master', 'Grandmaster', 'Epic', 'Legend', 'Mythic', 'Mythical Honor', 'Mythical Glory', 'Mythical Immortal'];
        } else if (game === 'PUBG Mobile') {
            ranks = ['Bronze', 'Silver', 'Gold', 'Platinum', 'Diamond', 'Crown', 'Ace', 'Ace Master', 'Ace Dominator', 'Conqueror'];
        } else if (game === 'Free Fire') {
            ranks = ['Bronze', 'Silver', 'Gold', 'Platinum', 'Diamond', 'Heroic', 'Grandmaster'];
        }
        
        rankSelect.innerHTML = '';
        ranks.forEach(rank => {
            const option = document.createElement('option');
            option.value = rank;
            option.textContent = rank;
            rankSelect.appendChild(option);
        });
    });
</script>
@endsection
'@ | Out-File -FilePath "resources\views\workers\edit.blade.php" -Encoding UTF8