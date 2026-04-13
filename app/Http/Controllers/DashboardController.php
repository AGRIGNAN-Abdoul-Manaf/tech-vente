<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() {
        $user = auth()->user();
        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        return redirect()->route('vendeur.dashboard');
    }

    public function admin() {
        $totalSales = Sale::count();
        $totalAmount = Sale::sum('total_amount');
        
        $todayAmount = Sale::whereDate('created_at', DB::raw('CURDATE()'))->sum('total_amount');
        $monthAmount = Sale::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('total_amount');
        
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock_alert')->get();
        
        $notifications = [];
        foreach($lowStockProducts as $p) {
            $notifications[] = "Stock critique pour : {$p->name} ({$p->stock} restants)";
        }

        return view('dashboard.admin', compact('totalSales', 'totalAmount', 'todayAmount', 'monthAmount', 'lowStockProducts', 'notifications'));
    }

    public function vendeur() {
        $user = auth()->user();
        
        $sales = $user->sales()->get();
        $totalSales = $sales->count();
        $totalAmount = $sales->sum('total_amount');
        
        $todayAmount = $user->sales()->whereDate('created_at', DB::raw('CURDATE()'))->sum('total_amount');
        $monthAmount = $user->sales()->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('total_amount');
        
        $notifications = ["Bienvenue, " . $user->name];

        return view('dashboard.vendeur', compact('totalSales', 'totalAmount', 'todayAmount', 'monthAmount', 'notifications'));
    }
}