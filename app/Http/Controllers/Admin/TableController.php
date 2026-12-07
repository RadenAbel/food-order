<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::withCount('orders')->orderBy('number')->get();
        return view('admin.tables.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'number'   => 'required|integer|min:1|unique:tables,number',
            'capacity' => 'required|integer|min:1|max:100',
        ]);

        $table = Table::create($data);
        $table->generateQrCode();

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil ditambahkan');
    }

    public function destroy(Table $table)
    {
        // Cek dulu apakah meja punya riwayat order, supaya tidak
        // kena foreign key constraint error yang tampil mentah ke user
        if ($table->orders()->exists()) {
            return redirect()->route('admin.tables.index')
                ->with('error', 'Meja tidak dapat dihapus karena memiliki riwayat pesanan.');
        }

        $table->delete();

        return redirect()->route('admin.tables.index')->with('success', 'Meja dihapus');
    }

    public function regenerateQr(Table $table)
    {
        $table->generateQrCode();
        return back()->with('success', 'QR code berhasil digenerate ulang');
    }
}