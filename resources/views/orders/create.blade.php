@extends('layouts.app')

@section('title', 'Tambah Order - JokiPay')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-cart-plus text-primary me-2"></i>Tambah Order Baru
                </h5>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Pilih Joki <span class="text-danger">*</span></label>
                            <select name="joki_id" id="joki_id" class="form-control" required>
                                <option value="">-- Pilih Joki --</option>
                                @foreach($jokis as $joki)
                                <option value="{{ $joki->id }}" 
                                        data-game="{{ $joki->game->name }}"
                                        data-rank="{{ $joki->current_rank }}"
                                        data-target="{{ $joki->target_rank }}"
                                        data-fee="{{ $joki->target_fee }}">
                                    {{ $joki->name }} - {{ $joki->game->name }} 
                                    ({{ $joki->current_rank }} → {{ $joki->target_rank }})
                                    - Rp {{ number_format($joki->target_fee, 0, ',', '.') }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Pilih Worker <span class="text-danger">*</span></label>
                            <select name="worker_id" id="worker_id" class="form-control" required>
                                <option value="">-- Pilih Joki Dulu --</option>
                            </select>
                            <small class="text-muted" id="workerInfo"></small>
                        </div>
                        
                        <div id="orderDetail" class="col-md-12 mb-3" style="display: none;">
                            <div class="alert alert-info">
                                <div class="row">
                                    <div class="col-md-6">
                                        <small>📋 Detail Order:</small><br>
                                        <strong id="detailRank"></strong><br>
                                        <small>💰 Harga Total: <strong id="detailFee"></strong></small>
                                    </div>
                                    <div class="col-md-6">
                                        <small>💸 Pembagian:</small><br>
                                        <small>Joki (50%): <strong id="detailJokiCommission"></strong></small><br>
                                        <small>Worker (30%): <strong id="detailWorkerEarning"></strong></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estimasi Pengerjaan (hari) <span class="text-danger">*</span></label>
                            <select name="estimated_days" class="form-control" required>
                                <option value="1">1 hari</option>
                                <option value="2">2 hari</option>
                                <option value="3" selected>3 hari</option>
                                <option value="4">4 hari</option>
                                <option value="5">5 hari</option>
                                <option value="7">1 minggu</option>
                                <option value="14">2 minggu</option>
                            </select>
                            <small class="text-muted">Estimasi waktu pengerjaan order ini</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estimasi Selesai</label>
                            <input type="text" id="estimated_completion" class="form-control" readonly>
                            <small class="text-muted">Perkiraan tanggal selesai</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Customer <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kontak Customer <span class="text-danger">*</span></label>
                            <input type="text" name="customer_contact" class="form-control" placeholder="No WA / Telegram" required>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Game ID Customer <span class="text-danger">*</span></label>
                            <input type="text" name="game_id_customer" class="form-control" placeholder="ID / Username in game" required>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="note" class="form-control" rows="3" placeholder="Catatan khusus untuk worker..."></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const workers = @json($workers);
    
    function getGameName(selectElement) {
        return selectElement.options[selectElement.selectedIndex]?.dataset.game;
    }
    
    function updateWorkers() {
        const jokiSelect = document.getElementById('joki_id');
        const gameName = getGameName(jokiSelect);
        const workerSelect = document.getElementById('worker_id');
        const orderDetail = document.getElementById('orderDetail');
        
        if (gameName && jokiSelect.value) {
            // Filter worker berdasarkan game
            const filteredWorkers = workers.filter(w => w.game_expertise === gameName && w.is_active);
            
            workerSelect.innerHTML = '<option value="">-- Pilih Worker --</option>';
            filteredWorkers.forEach(worker => {
                const option = document.createElement('option');
                option.value = worker.id;
                option.textContent = `${worker.name} - ${worker.game_expertise} (${worker.total_orders_completed} order selesai)`;
                workerSelect.appendChild(option);
            });
            
            if (filteredWorkers.length === 0) {
                workerSelect.innerHTML = '<option value="">Tidak ada worker untuk game ini</option>';
                document.getElementById('workerInfo').innerHTML = '<span class="text-danger">⚠️ Belum ada worker yang ahli di game ' + gameName + '</span>';
            } else {
                document.getElementById('workerInfo').innerHTML = '<span class="text-success">✅ ' + filteredWorkers.length + ' worker tersedia untuk game ' + gameName + '</span>';
            }
            
            // Update detail order
            const selected = jokiSelect.options[jokiSelect.selectedIndex];
            const fee = parseFloat(selected.dataset.fee);
            const currentRank = selected.dataset.rank;
            const targetRank = selected.dataset.target;
            const jokiCommission = fee * 0.5;
            const workerEarning = fee * 0.3;
            
            document.getElementById('detailRank').innerHTML = `🎯 ${currentRank} → ${targetRank}`;
            document.getElementById('detailFee').innerHTML = `Rp ${fee.toLocaleString('id-ID')}`;
            document.getElementById('detailJokiCommission').innerHTML = `Rp ${jokiCommission.toLocaleString('id-ID')}`;
            document.getElementById('detailWorkerEarning').innerHTML = `Rp ${workerEarning.toLocaleString('id-ID')}`;
            orderDetail.style.display = 'block';
        } else {
            workerSelect.innerHTML = '<option value="">-- Pilih Joki Dulu --</option>';
            orderDetail.style.display = 'none';
        }
        
        updateEstimatedDate();
    }
    
    function updateEstimatedDate() {
        const days = document.querySelector('select[name="estimated_days"]').value;
        const estimatedDate = new Date();
        estimatedDate.setDate(estimatedDate.getDate() + parseInt(days));
        
        const formattedDate = estimatedDate.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
        
        document.getElementById('estimated_completion').value = formattedDate;
    }
    
    document.getElementById('joki_id').addEventListener('change', updateWorkers);
    document.querySelector('select[name="estimated_days"]').addEventListener('change', updateEstimatedDate);
    
    // Initial call
    updateEstimatedDate();
</script>
@endsection