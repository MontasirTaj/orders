<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $monthlyCount = Order::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('quantity');

        $ordersByEmployee = Order::select('user_id', DB::raw('SUM(quantity) as total'))
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->groupBy('user_id')
            ->with('employee')
            ->get();

        $ordersByItem = Order::select('item', DB::raw('SUM(quantity) as total'))
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->groupBy('item')
            ->orderByDesc('total')
            ->get();

        return view('dashboard', compact('monthlyCount', 'ordersByEmployee', 'ordersByItem'));
    }
}
