<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $today = now()->toDateString();
    
    // Statistik Pendapatan Hari Ini (hanya yang sudah lunas)
    $revenueToday = \App\Models\Transaction::whereDate('transaction_date', $today)
                        ->where('payment_status', 'lunas')
                        ->sum('total_amount');
                        
    // Statistik Status Pesanan
    $newOrders = \App\Models\Transaction::where('status', 'baru')->count();
    $processOrders = \App\Models\Transaction::where('status', 'proses')->count();
    $doneOrders = \App\Models\Transaction::whereIn('status', ['selesai', 'diambil'])->count();
    
    // Transaksi Terbaru
    $recentTransactions = \App\Models\Transaction::with('customer')
                            ->latest()
                            ->take(5)
                            ->get();

    return view('dashboard', compact('revenueToday', 'newOrders', 'processOrders', 'doneOrders', 'recentTransactions'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Master Data Routes (Hanya Admin yang bisa CRUD layanan)
    Route::resource('services', ServiceController::class)->middleware('role:admin');
    
    // Pelanggan bisa diakses Admin dan Kasir
    Route::resource('customers', CustomerController::class);
    
    // Transaction Route
    Route::resource('transactions', TransactionController::class);
    Route::get('/transactions/{transaction}/print', [TransactionController::class, 'print'])->name('transactions.print');
    
    // Report Route (Hanya Admin)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('role:admin');
});

require __DIR__.'/auth.php';
