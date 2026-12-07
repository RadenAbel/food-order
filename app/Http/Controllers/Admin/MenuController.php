<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{MenuItem, Category};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MenuController extends Controller
{
    public function index()
    {
        // withoutGlobalScopes() agar menu tidak tersedia tetap tampil di admin
        $items = MenuItem::withoutGlobalScopes()
            ->with('category')
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->get();

        return view('admin.menu.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'name'         => 'required|string|max:100',
            'description'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
            'image'        => 'nullable|image|max:2048',
            'is_available' => 'nullable|boolean',
            'is_featured'  => 'nullable|boolean',
            'stock'        => 'nullable|integer|min:0',
        ]);

        $data['is_available'] = $request->boolean('is_available', true);
        $data['is_featured']  = $request->boolean('is_featured', false);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menu', 'public');
        }

        MenuItem::create($data);
        Cache::forget('menu_categories_active');

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan');
    }

    public function edit(MenuItem $menu)
    {
        // withoutGlobalScopes agar menu tidak tersedia tetap bisa dibuka admin
        $menu = MenuItem::withoutGlobalScopes()->findOrFail($menu->id);
        $categories = Category::where('is_active', true)->get();
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, MenuItem $menu)
    {
        // Pastikan menu bisa ditemukan meski tidak tersedia
        $menu = MenuItem::withoutGlobalScopes()->findOrFail($menu->id);

        $data = $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'name'         => 'required|string|max:100',
            'description'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
            'image'        => 'nullable|image|max:2048',
            'stock'        => 'nullable|integer|min:0',
        ]);

        // Checkbox tidak terkirim ke request saat uncheck — has() adalah cara yang benar
        $data['is_available'] = $request->has('is_available') ? 1 : 0;
        $data['is_featured']  = $request->has('is_featured')  ? 1 : 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menu', 'public');
        }

        $menu->update($data);
        Cache::forget('menu_categories_active');

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diupdate');
    }

    public function destroy(MenuItem $menu)
    {
        // Set null dulu di order_items agar tidak kena foreign key constraint
        \DB::table('order_items')
            ->where('menu_item_id', $menu->id)
            ->update(['menu_item_id' => null]);

        $menu->forceDelete();
        Cache::forget('menu_categories_active');
        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil dihapus');
    }
}