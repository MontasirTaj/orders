<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;

class KitchenController extends Controller
{
    public function index()
    {
        $orders = Order::with(['employee'])
            ->whereIn('status', ['pending', 'preparing', 'ready'])
            ->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'preparing' THEN 2 WHEN 'ready' THEN 3 ELSE 4 END")
            ->orderBy('created_at')
            ->get();

        // Today's counts by status
        $today = Carbon::today();
        $counts = [
            'pending' => Order::whereDate('created_at', $today)->where('status', 'pending')->count(),
            'preparing' => Order::whereDate('created_at', $today)->where('status', 'preparing')->count(),
            'ready' => Order::whereDate('created_at', $today)->where('status', 'ready')->count(),
            'delivered' => Order::whereDate('created_at', $today)->where('status', 'delivered')->count(),
            'total' => Order::whereDate('created_at', $today)->count(),
        ];
        // Map normalized item name (trimmed + lowercased) to image path for quick lookup
        // $itemImages = \App\Models\Item::get()->mapWithKeys(function ($i) {
        //     return [
        //         mb_strtolower(trim($i->name)) => $i->image_path,
        //         mb_strtolower(trim($i->name_ar ?? $i->name)) => $i->image_path,
        //         mb_strtolower(trim($i->name_en ?? $i->name)) => $i->image_path,
        //     ];
        // });

        $itemImages = \App\Models\Item::get()->mapWithKeys(function ($i) {
            return [
                mb_strtolower(trim($i->name)) => $i->image_path,
                mb_strtolower(trim($i->name_ar ?? $i->name)) => $i->image_path,
                mb_strtolower(trim($i->name_en ?? $i->name)) => $i->image_path,
            ];
        });

        // return $itemImages;

        // Render view; images are resolved in the JSON data endpoint using asset('items/...')
        // No server-side image URL injection here

        return view('kitchen', compact('orders', 'counts', 'itemImages'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,preparing,ready,delivered'],
            'prepared_by' => ['nullable', 'exists:users,id'],
        ]);

        $order->status = $validated['status'];
        if (in_array($validated['status'], ['preparing', 'ready'])) {
            $order->prepared_by = $validated['prepared_by'] ?? $order->prepared_by;
        }
        if ($validated['status'] === 'delivered') {
            $order->delivered_at = now();
            $order->delivered_by = auth()->id();
        }
        $order->save();

        return redirect()->back()->with('success', __('تم تحديث حالة الطلب'));
    }

    public function data()
    {
        $today = Carbon::today();
        $counts = [
            'pending' => Order::whereDate('created_at', $today)->where('status', 'pending')->count(),
            'preparing' => Order::whereDate('created_at', $today)->where('status', 'preparing')->count(),
            'ready' => Order::whereDate('created_at', $today)->where('status', 'ready')->count(),
            'delivered' => Order::whereDate('created_at', $today)->where('status', 'delivered')->count(),
            'total' => Order::whereDate('created_at', $today)->count(),
        ];
        // Build lookup: normalized name -> item data (image + localized names)
        $itemLookup = [];
        foreach (\App\Models\Item::get() as $i) {
            $keys = [
                mb_strtolower(trim($i->name)),
                mb_strtolower(trim($i->name_ar ?? $i->name)),
                mb_strtolower(trim($i->name_en ?? $i->name)),
            ];
            foreach ($keys as $k) {
                if (! isset($itemLookup[$k])) {
                    $itemLookup[$k] = [
                        'image_path' => $i->image_path,
                        'name' => $i->name,
                        'name_ar' => $i->name_ar ?? $i->name,
                        'name_en' => $i->name_en ?? $i->name,
                    ];
                }
            }
        }
        $locale = app()->getLocale();

        $orders = Order::with(['employee'])
            ->whereIn('status', ['pending', 'preparing', 'ready'])
            ->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'preparing' THEN 2 WHEN 'ready' THEN 3 ELSE 4 END")
            ->orderBy('created_at')
            ->get()
            ->map(function ($o) use ($itemLookup, $locale) {
                $normalized = mb_strtolower(trim((string) $o->item));
                $entry = $itemLookup[$normalized] ?? null;
                $displayItem = $entry
                    ? ($locale === 'en' ? ($entry['name_en'] ?? $entry['name']) : ($entry['name_ar'] ?? $entry['name']))
                    : $o->item;
                $path = $entry['image_path'] ?? null;
                $version = null;
                if ($path) {
                    $full = public_path($path);
                    if (File::exists($full)) {
                        $version = File::lastModified($full);
                    }
                }
                $url = $path ? asset('public/'.$path).($version ? ('?v='.$version) : '') : null;

                return [
                    'id' => $o->id,
                    'employee' => $o->employee->name ?? '#'.$o->user_id,
                    'employee_avatar' => optional($o->employee)->avatar_url,
                    'created_at_human' => $o->created_at->diffForHumans(),
                    'status' => $o->status,
                    'item' => $o->item,
                    'display_item' => $displayItem,
                    'notes' => $o->notes,
                    'image_url' => $url,
                    'quantity' => ($o->quantity ?? 1),
                    'is_multi' => false,
                ];
            });

        return response()->json([
            'counts' => $counts,
            'orders' => $orders,
        ], 200, [], JSON_UNESCAPED_SLASHES);
    }

    public function delivered(Request $request)
    {
        $start = $request->date('start_date') ?? Carbon::today();
        $end = $request->date('end_date') ?? Carbon::today();

        $query = Order::with(['employee', 'preparer', 'deliverer'])
            ->where('status', 'delivered')
            ->whereBetween('delivered_at', [Carbon::parse($start)->startOfDay(), Carbon::parse($end)->endOfDay()])
            ->where(function ($q) {
                // Support legacy records without delivered_by by falling back to prepared_by
                $q->where('delivered_by', auth()->id())
                    ->orWhere(function ($qq) {
                        $qq->whereNull('delivered_by')->where('prepared_by', auth()->id());
                    });
            })
            ->orderBy('delivered_at', 'desc');

        $orders = $query->get();

        return view('waiter.delivered', [
            'orders' => $orders,
            'start_date' => Carbon::parse($start)->toDateString(),
            'end_date' => Carbon::parse($end)->toDateString(),
        ]);
    }

    public function statusToday(string $status)
    {
        $allowed = ['pending', 'preparing', 'ready', 'delivered'];
        if (! in_array($status, $allowed)) {
            abort(404);
        }

        $today = Carbon::today();
        $query = Order::with(['employee', 'preparer'])
            ->where('status', $status);

        if ($status === 'delivered') {
            $query->whereDate('delivered_at', $today)->orderBy('delivered_at', 'desc');
        } else {
            $query->whereDate('created_at', $today)->orderBy('created_at', 'desc');
        }

        $orders = $query->get();

        return view('waiter.status', [
            'orders' => $orders,
            'status' => $status,
            'today' => $today->toDateString(),
        ]);
    }
}
