<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'transactions_today' => Transaction::whereDate('entry_date', $today)->count(),
            'in_progress' => Transaction::where('status', 'diproses')->count(),
            'completed' => Transaction::where('status', 'selesai')->count(),
            'revenue' => Transaction::where('payment_status', 'lunas')
                ->whereDate('entry_date', $today)
                ->sum('total'),
        ];

        $recentTransactions = Transaction::with(['customer'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.index', compact('stats', 'recentTransactions'));
    }
}
