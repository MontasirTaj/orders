<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Item;
use Illuminate\Http\Request;

class AdminReportsController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()->with(['employee', 'preparer']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('item')) {
            $query->where('item', $request->string('item'));
        }
        if ($request->filled('start')) {
            $query->where('created_at', '>=', $request->date('start')->startOfDay());
        }
        if ($request->filled('end')) {
            $query->where('created_at', '<=', $request->date('end')->endOfDay());
        }

        $orders = $query->latest()->get();
        $users = User::orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $statuses = ['pending' => 'قيد الانتظار', 'preparing' => 'قيد التحضير', 'ready' => 'جاهز', 'delivered' => 'تم التسليم'];

        return view('admin.reports', compact('orders', 'users', 'items', 'statuses'));
    }
}
