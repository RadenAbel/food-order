<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->from ?? today()->startOfMonth()->toDateString();
        $to   = $request->to   ?? today()->toDateString();

        $orders = Order::with(['table', 'items'])
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->where('payment_status', 'paid')
            ->get();

        // Export ke CSV jika ada query param export=csv
        if ($request->query('export') === 'csv') {
            return $this->exportCsv($orders, $from, $to);
        }

        $summary = [
            'total_orders'  => $orders->count(),
            'total_revenue' => $orders->sum('total'),
            'by_payment'    => $orders->groupBy('payment_method')->map->sum('total'),
        ];

        return view('admin.reports.index', compact('orders', 'summary', 'from', 'to'));
    }

    private function exportCsv($orders, $from, $to)
    {
        $filename = 'laporan-penjualan_' . $from . '_sd_' . $to . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($orders) {
            $handle = fopen('php://output', 'w');

            // BOM agar Excel baca UTF-8 dengan benar (karakter Rp, dll)
            fwrite($handle, "\xEF\xBB\xBF");

            // Header kolom
            fputcsv($handle, [
                'No. Order',
                'Meja',
                'Tanggal',
                'Jam',
                'Metode Pembayaran',
                'Status Pembayaran',
                'Jumlah Item',
                'Subtotal',
                'Total',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->table->name ?? '-',
                    $order->created_at->format('d/m/Y'),
                    $order->created_at->format('H:i'),
                    $order->payment_method,
                    $order->payment_status,
                    $order->items->count(),
                    $order->subtotal ?? $order->total,
                    $order->total,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}