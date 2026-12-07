<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('menuItems')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'icon'       => 'nullable|string|max:50', // max:10 terlalu kecil untuk nama icon tabler (e.g. "tools-kitchen-2")
            'sort_order' => 'nullable|integer|min:0',
        ]);
        $data['slug']      = Str::slug($data['name']);
        $data['is_active'] = true;

        Category::create($data);
        Cache::forget('menu_categories_active');

        return redirect()->route('admin.categories.index')->with('success', 'Kategori ditambahkan');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'icon'       => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);
        $data['slug']      = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        $category->update($data);
        Cache::forget('menu_categories_active');

        return redirect()->route('admin.categories.index')->with('success', 'Kategori diupdate');
    }

    public function destroy(Category $category)
    {
        // Cek dulu apakah kategori masih punya menu item.
        // Tanpa ini: kalau FK constraint RESTRICT, akan error mentah;
        // kalau CASCADE, semua menu di kategori ini ikut terhapus diam-diam.
        $menuCount = $category->menuItems()->count();

        if ($menuCount > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', "Kategori tidak dapat dihapus karena masih memiliki {$menuCount} menu. Pindahkan atau hapus menu tersebut terlebih dahulu.");
        }

        $category->delete();
        Cache::forget('menu_categories_active');

        return redirect()->route('admin.categories.index')->with('success', 'Kategori dihapus');
    }

    public function toggle(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);
        Cache::forget('menu_categories_active');

        return back()->with('success', 'Status kategori diperbarui');
    }
}