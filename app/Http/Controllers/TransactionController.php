<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Transaction::with('customer');

        if ($search) {
            $query->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        if ($status && in_array($status, ['baru', 'proses', 'selesai', 'diambil'])) {
            $query->where('status', $status);
        }

        $transactions = $query->latest()->paginate(10)->withQueryString();
        
        return view('transactions.index', compact('transactions', 'search', 'status'));
    }

    public function create()
    {
        $customers = Customer::all();
        $services = Service::all();
        return view('transactions.create', compact('customers', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|array|min:1',
            'service_id.*' => 'required|exists:services,id',
            'quantity' => 'required|array|min:1',
            'quantity.*' => 'required|numeric|min:0.1',
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            $maxEstimatedDays = 0;

            // Generate Invoice Number
            $latestTransaction = Transaction::latest('id')->first();
            $nextId = $latestTransaction ? $latestTransaction->id + 1 : 1;
            $invoiceNumber = 'INV-' . date('ymd') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            // Create Transaction
            $transaction = Transaction::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $request->customer_id,
                'user_id' => Auth::id(),
                'transaction_date' => now()->toDateString(),
                'status' => 'baru',
                'payment_status' => 'belum_lunas',
                'total_amount' => 0, // Will be updated later
            ]);

            // Create Transaction Details
            foreach ($request->service_id as $key => $serviceId) {
                $service = Service::find($serviceId);
                $quantity = $request->quantity[$key];
                $subtotal = $service->price * $quantity;
                
                $totalAmount += $subtotal;
                
                if ($service->estimated_days > $maxEstimatedDays) {
                    $maxEstimatedDays = $service->estimated_days;
                }

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'service_id' => $service->id,
                    'quantity' => $quantity,
                    'price' => $service->price,
                    'subtotal' => $subtotal,
                ]);
            }

            // Update Total and Estimated Date
            $transaction->update([
                'total_amount' => $totalAmount,
                'estimated_completion_date' => now()->addDays($maxEstimatedDays)->toDateString(),
            ]);

            DB::commit();

            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'user', 'details.service']);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $transaction->load(['customer', 'details.service']);
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'status' => 'required|in:baru,proses,selesai,diambil',
            'payment_status' => 'required|in:belum_lunas,lunas',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.index')->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menghapus transaksi.');
        }

        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    public function print(Transaction $transaction)
    {
        $transaction->load(['customer', 'user', 'details.service']);
        
        $pdf = Pdf::loadView('transactions.print', compact('transaction'));
        // Optional: Atur ukuran kertas ke bentuk struk kasir (Thermal) misal 80mm
        $pdf->setPaper([0, 0, 226.77, 600], 'portrait'); 

        return $pdf->stream('Struk-' . $transaction->invoice_number . '.pdf');
    }
}
