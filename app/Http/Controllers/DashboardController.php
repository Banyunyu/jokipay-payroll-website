<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Joki;
use App\Models\Order;
use App\Models\Game;
use App\Models\Worker;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats Cards
        $totalJokis = Joki::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_price');
        $pendingPayout = Joki::sum('pending_payout');
        $totalWorkers = Worker::count();
        
        // Top 5 Joki Terlaris
        $topJokis = Joki::with('game')
            ->orderBy('total_earning', 'desc')
            ->limit(5)
            ->get();
        
        // Top 5 Worker Terlaris (berdasarkan total_earning)
        $topWorkers = Worker::orderBy('total_earning', 'desc')
            ->limit(5)
            ->get();
        
        // Recent Orders (5 order terbaru)
        $recentOrders = Order::with('joki', 'worker')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Chart Data
        $chartData = $this->getChartData();
        
        return view('dashboard', compact(
            'totalJokis', 
            'totalOrders', 
            'totalRevenue', 
            'pendingPayout', 
            'totalWorkers',
            'topJokis',
            'topWorkers',
            'recentOrders',
            'chartData'
        ));
    }
    
    private function getChartData()
    {
        $ordersByMonth = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(total_price) as total')
        )
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();
        
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $data = array_fill(0, 12, 0);
        
        foreach ($ordersByMonth as $order) {
            $data[$order->month - 1] = $order->total;
        }
        
        return [
            'months' => $months,
            'data' => $data
        ];
    }
}