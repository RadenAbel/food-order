<?php

namespace App\Http\Controllers;

use App\Models\{Category, Table, Order};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $tableNumber = $request->query('table');

        if (!is_numeric($tableNumber) || (int) $tableNumber < 1) {
            abort(404, 'Meja tidak ditemukan');
        }

        $table = Table::where('number', (int) $tableNumber)->first();
        if (!$table) {
            abort(404, 'Meja tidak ditemukan');
        }

        $categories = Category::with(['activeMenuItems' => function($q) {
                            $q->orderBy('sort_order');
                        }])
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->get();

        // Siapkan data untuk JS di sini (bukan di blade), supaya
        // @json() tidak perlu menampung closure/ekspresi kompleks
        // yang membuat Blade compiler salah mencocokkan bracket.
        $allItemsJs = $categories->flatMap(function ($category) {
            return $category->activeMenuItems->map(function ($item) use ($category) {
                return [
                    'id'      => $item->id,
                    'name'    => $item->name,
                    'catSlug' => $category->slug,
                ];
            });
        })->values();

        $catNamesJs = $categories->pluck('name', 'slug')->prepend('Semua', 'all');
        $catIconsJs = $categories->pluck('icon', 'slug')->map(fn($icon) => $icon ?? '');

        return view('customer.menu', compact(
            'table', 'categories', 'allItemsJs', 'catNamesJs', 'catIconsJs'
        ));
    }
}