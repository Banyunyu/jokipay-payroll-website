<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Joki;
use App\Models\Worker;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('joki', 'worker')->orderBy('created_at', 'desc')->get();
        return view('orders.index', compact('orders'));
    }
    
    public function create()
    {
        $jokis = Joki::where('is_active', true)->get();
        $workers = Worker::where('is_active', true)->get();
        return view('orders.create', compact('jokis', 'workers'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'joki_id' => 'required',
            'worker_id' => 'required',
            'customer_name' => 'required',
            'customer_contact' => 'required',
            'game_id_customer' => 'required',
            'estimated_days' => 'required|integer|min:1|max:30',
        ]);
        
        $joki = Joki::findOrFail($request->joki_id);
        $worker = Worker::findOrFail($request->worker_id);
        
        // Cek apakah worker sesuai dengan game joki
        if ($worker->game_expertise !== $joki->game->name) {
            return redirect()->back()
                ->with('error', 'Worker tidak sesuai! Worker ini ahli di ' . $worker->game_expertise . ', tapi joki untuk game ' . $joki->game->name)
                ->withInput();
        }
        
        $totalPrice = $joki->target_fee;
        $jokiCommission = $totalPrice * 0.5; // 50% untuk joki
        $workerEarning = $totalPrice * 0.3; // 30% untuk worker
        
        // Hitung estimasi tanggal selesai - PASTIKAN INTEGER
        $estimatedDays = (int) $request->estimated_days;
        $estimatedCompletion = now()->addDays($estimatedDays);
        
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'joki_id' => $joki->id,
            'worker_id' => $worker->id,
            'customer_name' => $request->customer_name,
            'customer_contact' => $request->customer_contact,
            'game_id_customer' => $request->game_id_customer,
            'total_price' => $totalPrice,
            'joki_commission' => $jokiCommission,
            'worker_earning' => $workerEarning,
            'estimated_days' => $estimatedDays,
            'estimated_completion' => $estimatedCompletion,
            'work_status' => 'pending',
            'status' => 'pending',  // DIUBAH: dari 'active' jadi 'pending'
            'note' => $request->note,
        ]);
        
        // Update pending payout joki
        $joki->increment('pending_payout', $jokiCommission);
        
        return redirect()->route('orders.index')->with('success', 'Order berhasil dibuat!');
    }
    
    public function edit(Order $order)
    {
        $jokis = Joki::where('is_active', true)->get();
        $workers = Worker::where('is_active', true)->get();
        return view('orders.edit', compact('order', 'jokis', 'workers'));
    }
    
public function update(Request $request, Order $order)
{
    $request->validate([
        'work_status' => 'required|in:pending,processing,completed',
    ]);
    
    $oldStatus = $order->work_status;
    $order->work_status = $request->work_status;
    
    if ($oldStatus != 'completed' && $request->work_status == 'completed') {
        $order->completed_at = now();
        $order->save();
        
        // Update joki earning
        $joki = Joki::find($order->joki_id);
        if ($joki) {
            $joki->increment('total_earning', $order->joki_commission);
            $joki->decrement('pending_payout', $order->joki_commission);
        }
        
        // Update worker stats & balance
        $worker = Worker::find($order->worker_id);
        if ($worker) {
            $worker->increment('total_orders_completed');
            $worker->increment('total_accounts_boosted');
            $worker->increment('balance', $order->worker_earning); // TAMBAH BALANCE
            $worker->increment('total_earning', $order->worker_earning);
        }
        
        return redirect()->route('orders.index')->with('success', 'Order selesai! Gaji worker dan joki sudah bertambah.');
    }
    
    $order->save();
    
    return redirect()->route('orders.index')->with('success', 'Status order berhasil diupdate!');
}
    
    public function destroy(Order $order)
    {
        $joki = Joki::find($order->joki_id);
        if ($joki) {
            $joki->decrement('pending_payout', $order->joki_commission);
        }
        
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order berhasil dihapus!');
    }
    
    // API: Ambil worker berdasarkan game
    public function getWorkersByGame($gameId)
    {
        $joki = Joki::find($gameId);
        if (!$joki) {
            return response()->json([]);
        }
        
        $gameName = $joki->game->name;
        $workers = Worker::where('game_expertise', $gameName)
            ->where('is_active', true)
            ->get(['id', 'name', 'game_expertise', 'total_orders_completed']);
        
        return response()->json($workers);
    }
}