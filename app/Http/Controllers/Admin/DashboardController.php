<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending'       => Order::where('status', 'pending')->count(),
            'processing'    => Order::whereIn('status', ['confirmed', 'processing'])->count(),
            'ready'         => Order::where('status', 'ready')->count(),
            'today_revenue' => Order::whereDate('created_at', today())
                                    ->where('payment_status', 'paid')
                                    ->sum('total'),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}