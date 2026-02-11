<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeOrderController extends Controller
{
    public function index()
    {
        $locale = app()->getLocale();
        $column = $locale === 'en' ? 'name_en' : 'name_ar';
        // Fetch items with images for menu cards
        $items = \App\Models\Item::where('active', true)
            ->orderBy($column)
            ->get()
            ->map(function($i) use ($column) {
                return [
                    'label' => $i->{$column} ?: $i->name,
                    'raw' => [
                        'name' => $i->name,
                        'name_ar' => $i->name_ar ?? $i->name,
                        'name_en' => $i->name_en ?? $i->name,
                    ],
                    'image_path' => $i->image_path,
                ];
            })
            ->all();
        return view('employee', compact('items'));
    }

    public function store(Request $request)
    {
        $locale = app()->getLocale();
        $column = $locale === 'en' ? 'name_en' : 'name_ar';
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.label' => ['required', 'string', 'max:100', "exists:items,$column"],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        \DB::transaction(function () use ($request, $validated) {
            foreach ($validated['items'] as $entry) {
                $label = $entry['label'];
                $qty = (int) $entry['qty'];
                $notes = $entry['notes'] ?? null;
                Order::create([
                    'user_id' => $request->user()->id,
                    'item' => $label,
                    'quantity' => max(1, $qty),
                    'size' => 'medium',
                    'sugar' => 2,
                    'notes' => $notes,
                    'status' => 'pending',
                ]);
            }
        });

        $count = array_sum(array_map(function($e){ return (int)($e['qty'] ?? 1); }, $validated['items']));
        return redirect()->back()->with('success', $count > 1 ? __('تم إرسال طلباتك بنجاح') : __('تم إرسال طلبك بنجاح'));
    }
}
