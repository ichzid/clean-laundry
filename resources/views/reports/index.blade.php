<x-app-layout>
    <x-slot name="title">Laporan Keuangan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Pendapatan & Transaksi') }}
        </h2>
    </x-slot>

    <!-- Filter Form -->
    <div class="bg-surface rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <form action="{{ route('reports.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
            </div>
            <div>
                <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-600 transition">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-surface rounded-xl shadow-sm border border-gray-100 p-6 border-t-4 border-t-primary">
            <h3 class="text-sm font-medium text-secondary mb-1">Total Transaksi</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $totalTransactions }} <span class="text-sm font-normal text-gray-500">Pesanan</span></p>
        </div>
        
        <div class="bg-surface rounded-xl shadow-sm border border-gray-100 p-6 border-t-4 border-t-success">
            <h3 class="text-sm font-medium text-secondary mb-1">Total Pendapatan (Lunas)</h3>
            <p class="text-3xl font-bold text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>

        <div class="bg-surface rounded-xl shadow-sm border border-gray-100 p-6 border-t-4 border-t-danger">
            <h3 class="text-sm font-medium text-secondary mb-1">Piutang (Belum Lunas)</h3>
            <p class="text-3xl font-bold text-gray-900">Rp {{ number_format($unpaidRevenue, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Status Breakdown -->
    <div class="bg-surface rounded-xl shadow-sm border border-gray-100 p-6 mb-6 flex justify-between items-center flex-wrap gap-4">
        <div class="text-center px-4">
            <span class="block text-xl font-bold text-blue-600">{{ $statusCounts['baru'] }}</span>
            <span class="text-xs text-gray-500 uppercase tracking-wider">Baru</span>
        </div>
        <div class="text-center px-4 border-l border-gray-200">
            <span class="block text-xl font-bold text-yellow-600">{{ $statusCounts['proses'] }}</span>
            <span class="text-xs text-gray-500 uppercase tracking-wider">Proses</span>
        </div>
        <div class="text-center px-4 border-l border-gray-200">
            <span class="block text-xl font-bold text-green-600">{{ $statusCounts['selesai'] }}</span>
            <span class="text-xs text-gray-500 uppercase tracking-wider">Selesai</span>
        </div>
        <div class="text-center px-4 border-l border-gray-200">
            <span class="block text-xl font-bold text-gray-600">{{ $statusCounts['diambil'] }}</span>
            <span class="text-xs text-gray-500 uppercase tracking-wider">Diambil</span>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-surface rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-medium text-gray-900">Rincian Transaksi ({{ \Carbon\Carbon::parse($startDate)->format('d M') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider">
                        <th class="px-6 py-3 font-medium">Tanggal</th>
                        <th class="px-6 py-3 font-medium">Invoice</th>
                        <th class="px-6 py-3 font-medium">Pelanggan</th>
                        <th class="px-6 py-3 font-medium">Status Pesanan</th>
                        <th class="px-6 py-3 font-medium">Pembayaran</th>
                        <th class="px-6 py-3 font-medium text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse ($transactions as $trx)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-secondary">{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y') }}</td>
                            <td class="px-6 py-4 font-medium text-primary">
                                <a href="{{ route('transactions.show', $trx) }}">{{ $trx->invoice_number }}</a>
                            </td>
                            <td class="px-6 py-4">{{ $trx->customer->name ?? 'Terhapus' }}</td>
                            <td class="px-6 py-4 uppercase text-xs tracking-wider">{{ $trx->status }}</td>
                            <td class="px-6 py-4">
                                @if($trx->payment_status == 'lunas')
                                    <span class="text-green-600 font-medium">Lunas</span>
                                @else
                                    <span class="text-red-600 font-medium">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right font-medium">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data transaksi pada rentang tanggal tersebut.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>