<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Set default dates if not provided (default: 1 bulan terakhir)
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        // Get transactions within the date range
        $query = Transaction::with('customer')
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        // Calculate summary statistics
        $totalTransactions = (clone $query)->count();
        $totalRevenue = (clone $query)->where('payment_status', 'lunas')->sum('total_amount');
        $unpaidRevenue = (clone $query)->where('payment_status', 'belum_lunas')->sum('total_amount');

        // Status counts
        $statusCounts = [
            'baru' => (clone $query)->where('status', 'baru')->count(),
            'proses' => (clone $query)->where('status', 'proses')->count(),
            'selesai' => (clone $query)->where('status', 'selesai')->count(),
            'diambil' => (clone $query)->where('status', 'diambil')->count(),
        ];

        // Get actual data for table
        $transactions = $query->orderBy('transaction_date', 'desc')->get();

        return view('reports.index', compact(
            'transactions', 
            'startDate', 
            'endDate', 
            'totalTransactions', 
            'totalRevenue',
            'unpaidRevenue',
            'statusCounts'
        ));
    }
}
