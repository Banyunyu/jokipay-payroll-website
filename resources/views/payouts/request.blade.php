@extends('layouts.app')

@section('title', 'Request Payout - JokiPay')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-money-bill-wave text-primary me-2"></i>Request Payout
                </h5>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($workers->isEmpty())
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        Belum ada worker yang memiliki saldo. Selesaikan order terlebih dahulu.
                    </div>
                    <a href="{{ route('orders.index') }}" class="btn btn-primary">Lihat Order</a>
                @else
                    <form action="{{ route('payouts.store') }}" method="POST" id="payoutForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Pilih Worker <span class="text-danger">*</span></label>
                            <select name="worker_id" id="worker_id" class="form-control" required>
                                <option value="">-- Pilih Worker --</option>
                                @foreach($workers as $worker)
                                <option value="{{ $worker->id }}" data-balance="{{ $worker->balance }}">
                                    {{ $worker->name }} - {{ $worker->game_expertise }} 
                                    (Saldo: Rp {{ number_format($worker->balance, 0, ',', '.') }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Saldo Saat Ini</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" id="current_balance" class="form-control text-end fw-bold" readonly style="background-color: #e9ecef;">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Jumlah Yang Akan Dicairkan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" id="amount_display" class="form-control text-end fw-bold" placeholder="0" style="font-size: 16px;">
                                <input type="hidden" name="amount" id="amount_hidden">
                            </div>
                            <small class="text-muted">Minimal Rp 50.000 | Format: 50.000 (gunakan titik sebagai pemisah ribuan)</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Saldo Setelah Pencairan</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" id="after_balance" class="form-control text-end fw-bold" readonly>
                            </div>
                            <small class="text-muted" id="after_balance_info"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="note" class="form-control" rows="3" placeholder="Catatan untuk admin..."></textarea>
                        </div>
                        
                        <div class="mt-3 d-flex gap-2">
                            <a href="{{ route('payouts.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Kirim Request</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    const workerSelect = document.getElementById('worker_id');
    const amountDisplay = document.getElementById('amount_display');
    const amountHidden = document.getElementById('amount_hidden');
    const currentBalanceField = document.getElementById('current_balance');
    const afterBalanceField = document.getElementById('after_balance');
    const afterBalanceInfo = document.getElementById('after_balance_info');
    const submitBtn = document.getElementById('submitBtn');
    
    let currentBalance = 0;
    
    // Fungsi format angka ke format rupiah (titik sebagai pemisah ribuan)
    function formatRupiah(angka) {
        if (isNaN(angka) || angka === null || angka === '') return '';
        return new Intl.NumberFormat('id-ID').format(angka);
    }
    
    // Fungsi parse angka dari format rupiah ke number
    function parseRupiahToNumber(value) {
        if (!value) return 0;
        // Hapus semua titik dan konversi ke number
        return parseInt(value.replace(/\./g, '')) || 0;
    }
    
    // Format input saat typing
    amountDisplay.addEventListener('input', function(e) {
        let value = this.value.replace(/[^0-9]/g, ''); // Hanya angka
        if (value) {
            // Format dengan titik
            let formatted = new Intl.NumberFormat('id-ID').format(value);
            this.value = formatted;
            amountHidden.value = parseRupiahToNumber(formatted);
        } else {
            this.value = '';
            amountHidden.value = '';
        }
        updateAfterBalance();
    });
    
    // Update saldo saat ini ketika worker dipilih
    workerSelect.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        currentBalance = parseFloat(selected.dataset.balance) || 0;
        
        // Format saldo saat ini
        currentBalanceField.value = formatRupiah(currentBalance);
        
        // Reset amount
        amountDisplay.value = '';
        amountHidden.value = '';
        afterBalanceField.value = '';
        afterBalanceInfo.innerHTML = '';
        
        updateAfterBalance();
    });
    
    function updateAfterBalance() {
        let amount = parseRupiahToNumber(amountDisplay.value);
        
        // Validasi minimal
        if (amount > 0 && amount < 50000) {
            afterBalanceField.value = formatRupiah(currentBalance);
            afterBalanceInfo.innerHTML = '<span class="text-warning">⚠️ Minimal penarikan Rp 50.000</span>';
            submitBtn.disabled = true;
            return;
        }
        
        // Validasi melebihi saldo
        if (amount > currentBalance) {
            afterBalanceField.value = formatRupiah(currentBalance);
            afterBalanceInfo.innerHTML = '<span class="text-danger">❌ Jumlah melebihi saldo yang tersedia!</span>';
            submitBtn.disabled = true;
            return;
        }
        
        // Hitung saldo setelah
        if (amount > 0 && amount <= currentBalance) {
            const afterBalance = currentBalance - amount;
            afterBalanceField.value = formatRupiah(afterBalance);
            afterBalanceInfo.innerHTML = `<span class="text-success">✅ Sisa saldo: Rp ${formatRupiah(afterBalance)}</span>`;
            submitBtn.disabled = false;
        } else {
            afterBalanceField.value = formatRupiah(currentBalance);
            afterBalanceInfo.innerHTML = '';
            submitBtn.disabled = true;
        }
    }
    
    // Validasi sebelum submit
    document.getElementById('payoutForm').addEventListener('submit', function(e) {
        const amount = parseRupiahToNumber(amountDisplay.value);
        
        if (amount < 50000) {
            e.preventDefault();
            alert('Minimal penarikan adalah Rp 50.000');
            return false;
        }
        
        if (amount > currentBalance) {
            e.preventDefault();
            alert('Jumlah penarikan melebihi saldo!');
            return false;
        }
        
        return true;
    });
</script>

<style>
    .text-end {
        text-align: right !important;
    }
    input[type="text"]#amount_display {
        text-align: right;
        font-weight: bold;
        font-size: 16px;
    }
    #current_balance, #after_balance {
        text-align: right;
        font-weight: bold;
    }
    .input-group-text {
        background-color: #f8f9fa;
    }
</style>
@endsection