<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PayoutRequest;
use App\Models\Worker;

class PayoutController extends Controller
{
    public function index()
    {
        $payoutRequests = PayoutRequest::with('worker')->orderBy('created_at', 'desc')->get();
        return view('payouts.index', compact('payoutRequests'));
    }
    
    public function request()
    {
        $workers = Worker::where('is_active', true)->where('balance', '>', 0)->get();
        return view('payouts.request', compact('workers'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'worker_id' => 'required',
            'amount' => 'required|numeric|min:50000',
        ]);
        
        $worker = Worker::findOrFail($request->worker_id);
        
        if ($request->amount > $worker->balance) {
            return redirect()->back()->with('error', 'Saldo tidak mencukupi! Saldo Anda: Rp ' . number_format($worker->balance, 0, ',', '.'))->withInput();
        }
        
        $balanceBefore = $worker->balance;
        $balanceAfter = $worker->balance - $request->amount;
        
        $payoutRequest = PayoutRequest::create([
            'worker_id' => $request->worker_id,
            'amount' => $request->amount,
            'worker_balance_before' => $balanceBefore,
            'worker_balance_after' => $balanceAfter,
            'status' => 'pending',
            'note' => $request->note,
        ]);
        
        return redirect()->route('payouts.index')->with('success', 'Request payout berhasil dibuat! Menunggu persetujuan admin.');
    }
    
    public function approve(PayoutRequest $payoutRequest)
    {
        $worker = Worker::find($payoutRequest->worker_id);
        
        if ($payoutRequest->amount <= $worker->balance) {
            $worker->decrement('balance', $payoutRequest->amount);
            
            $payoutRequest->update([
                'status' => 'approved',
                'approved_at' => now(),
                'worker_balance_after' => $worker->balance
            ]);
            
            return redirect()->route('payouts.index')->with('success', 'Payout disetujui! Saldo worker sudah dikurangi.');
        } else {
            return redirect()->route('payouts.index')->with('error', 'Saldo worker tidak mencukupi!');
        }
    }
    
    public function reject(PayoutRequest $payoutRequest)
    {
        $payoutRequest->update(['status' => 'rejected']);
        
        return redirect()->route('payouts.index')->with('success', 'Payout ditolak!');
    }
}