<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Worker;

class WorkerController extends Controller
{
    public function index()
    {
        $workers = Worker::orderBy('total_orders_completed', 'desc')->get();
        return view('workers.index', compact('workers'));
    }
    
    public function create()
    {
        return view('workers.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:workers',
            'phone' => 'required',
            'age' => 'required|integer|min:17|max:60',
            'origin' => 'required',
            'game_expertise' => 'required',
            'bio' => 'nullable',
        ]);
        
        $data = $request->all();
        $data['total_orders_completed'] = 0;
        $data['total_accounts_boosted'] = 0;
        $data['total_earning'] = 0;
        $data['balance'] = 0;
        $data['is_active'] = true;
        
        Worker::create($data);
        
        return redirect()->route('workers.index')->with('success', 'Worker berhasil ditambahkan!');
    }
    
    public function show(Worker $worker)
    {
        $worker->load('orders', 'payoutRequests');
        return view('workers.show', compact('worker'));
    }
    
    public function edit(Worker $worker)
    {
        return view('workers.edit', compact('worker'));
    }
    
    public function update(Request $request, Worker $worker)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'age' => 'required|integer|min:17|max:60',
            'origin' => 'required',
            'game_expertise' => 'required',
            'is_active' => 'boolean',
        ]);
        
        $worker->update($request->all());
        
        return redirect()->route('workers.index')->with('success', 'Worker berhasil diupdate!');
    }
    
    public function destroy(Worker $worker)
    {
        $worker->delete();
        return redirect()->route('workers.index')->with('success', 'Worker berhasil dihapus!');
    }
    
    // Tambah saldo worker saat order selesai
    public function addBalance($workerId, $amount)
    {
        $worker = Worker::find($workerId);
        if ($worker) {
            $worker->increment('balance', $amount);
            $worker->increment('total_earning', $amount);
            return true;
        }
        return false;
    }
    
    // Kurangi saldo worker saat payout
    public function deductBalance($workerId, $amount)
    {
        $worker = Worker::find($workerId);
        if ($worker && $worker->balance >= $amount) {
            $worker->decrement('balance', $amount);
            return true;
        }
        return false;
    }
}