<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display transaction reports within a date range.
     */
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $transactions = Transaction::with(['customer', 'items'])
            ->whereBetween('entry_date', [$startDate, $endDate])
            ->latest()
            ->get();

        $totalTransactions = $transactions->count();
        $totalRevenue = $transactions->where('payment_status', 'lunas')->sum('total');

        return view('reports.index', compact(
            'transactions',
            'totalTransactions',
            'totalRevenue',
            'startDate',
            'endDate'
        ));
    }
}
