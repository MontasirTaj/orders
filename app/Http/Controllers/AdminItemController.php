<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminItemController extends Controller
{
    public function index()
    {
        $items = Item::orderBy('name')->get();
        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        return view('admin.items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:100'],
            'name_en' => ['required', 'string', 'max:100'],
            'active' => ['nullable', 'boolean'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Create item first to get ID
        $item = new Item();
        $item->name = $validated['name_ar'];
        $item->name_ar = $validated['name_ar'];
        $item->name_en = $validated['name_en'];
        $item->active = $request->boolean('active', true);
        $item->save();

        // Ensure public/items directory exists
        $itemsDir = public_path('items');
        if (! File::exists($itemsDir)) {
            File::makeDirectory($itemsDir, 0755, true);
        }

        // Build filename using slug(name) + id
        $base = Str::slug($item->name_en ?: $item->name_ar ?: $item->name, '-');
        $ext = $request->file('image')->getClientOriginalExtension();
        $filename = ($base ? $base.'-' : '').'item-'.$item->id.'.'.$ext;
        $request->file('image')->move($itemsDir, $filename);

        // Save relative path under public
        $item->image_path = 'items/'.$filename;
        $item->save();

        return redirect()->route('admin.items.index')->with('success', __('تم إضافة الصنف'));
    }

    public function edit(Item $item)
    {
        return view('admin.items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:100'],
            'name_en' => ['required', 'string', 'max:100'],
            'active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $item->name = $validated['name_ar'];
        $item->name_ar = $validated['name_ar'];
        $item->name_en = $validated['name_en'];
        $item->active = $request->boolean('active', true);
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Ensure public/items directory exists
            $itemsDir = public_path('items');
            if (! File::exists($itemsDir)) {
                File::makeDirectory($itemsDir, 0755, true);
            }
            // Delete old image from public if present
            if ($item->image_path) {
                $old = public_path($item->image_path);
                if (File::exists($old)) {
                    File::delete($old);
                }
            }
                $base = Str::slug($item->name_en ?: $item->name_ar ?: $item->name, '-');
                $ext = $request->file('image')->getClientOriginalExtension();
                $filename = ($base ? $base.'-' : '').'item-'.$item->id.'.'.$ext;
            $request->file('image')->move($itemsDir, $filename);
            $item->image_path = 'items/'.$filename;
        }
        $item->save();
        return redirect()->route('admin.items.index')->with('success', __('تم تحديث الصنف'));
    }

    public function destroy(Item $item)
    {
        // Delete associated image file before removing the item
        if ($item->image_path) {
            $old = public_path($item->image_path);
            if (File::exists($old)) {
                File::delete($old);
            }
        }
        $item->delete();
        return redirect()->route('admin.items.index')->with('success', __('تم حذف الصنف'));
    }
}
