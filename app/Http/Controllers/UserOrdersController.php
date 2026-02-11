<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class UserOrdersController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = Order::where('user_id', $user->id)
            ->latest()
            ->get();

        $summary = [
            'total' => $orders->sum('quantity'),
            'pending' => $orders->where('status', 'pending')->sum('quantity'),
            'preparing' => $orders->where('status', 'preparing')->sum('quantity'),
            'ready' => $orders->where('status', 'ready')->sum('quantity'),
            'delivered' => $orders->where('status', 'delivered')->sum('quantity'),
            'monthly' => Order::where('user_id', $user->id)
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('quantity'),
        ];

        return view('my.orders', compact('orders', 'summary'));
    }
}
