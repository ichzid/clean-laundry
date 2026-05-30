<x-app-layout>
    <x-slot name="title">Invoice {{ $transaction->invoice_number }}</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Transaksi: ') }} {{ $transaction->invoice_number }}
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri: Info Transaksi & Pelanggan -->
        <div class="md:col-span-1 space-y-6">
            <!-- Card Info Transaksi -->
            <div class="bg-surface rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b border-gray-100 pb-2">Informasi Transaksi</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-secondary">Tanggal Masuk</p>
                        <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-secondary">Estimasi Selesai</p>
                        <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($transaction->estimated_completion_date)->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-secondary mb-1">Status Pesanan</p>
                        @if($transaction->status == 'baru')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Baru</span>
                        @elseif($transaction->status == 'proses')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Diproses</span>
                        @elseif($transaction->status == 'selesai')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Selesai</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Diambil</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-secondary mb-1">Status Pembayaran</p>
                        @if($transaction->payment_status == 'lunas')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Lunas</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Belum Lunas</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-secondary">Kasir</p>
                        <p class="font-medium text-gray-900">{{ $transaction->user->name ?? '-' }}</p>
                    </div>
                </div>
                
                <div class="mt-6 pt-4 border-t border-gray-100 flex gap-3">
                    <a href="{{ route('transactions.edit', $transaction) }}" class="flex-1 text-center bg-primary text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-600 transition">
                        Ubah Status
                    </a>
                    <a href="{{ route('transactions.print', $transaction) }}" target="_blank" class="flex-1 text-center bg-secondary text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-600 transition">
                        Cetak Struk
                    </a>
                </div>
            </div>

            <!-- Card Info Pelanggan -->
            <div class="bg-surface rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b border-gray-100 pb-2">Informasi Pelanggan</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-secondary">Nama</p>
                        <p class="font-medium text-gray-900">{{ $transaction->customer->name ?? 'Terhapus' }}</p>
                    </div>
                    <div>
                        <p class="text-secondary">No. HP</p>
                        <p class="font-medium text-gray-900">{{ $transaction->customer->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-secondary">Alamat</p>
                        <p class="font-medium text-gray-900">{{ $transaction->customer->address ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Rincian Layanan -->
        <div class="md:col-span-2">
            <div class="bg-surface rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Rincian Layanan</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-sm tracking-wider">
                                <th class="px-6 py-3 font-medium">Layanan</th>
                                <th class="px-6 py-3 font-medium text-right">Harga</th>
                                <th class="px-6 py-3 font-medium text-center">Qty / Berat</th>
                                <th class="px-6 py-3 font-medium text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @foreach ($transaction->details as $detail)
                                <tr>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-900">{{ $detail->service->name ?? 'Layanan Terhapus' }}</p>
                                        <p class="text-xs text-secondary">{{ $detail->service->type ?? '' }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-center">{{ floatval($detail->quantity) }}</td>
                                    <td class="px-6 py-4 text-right font-medium">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 font-semibold text-gray-900">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right uppercase tracking-wider text-xs">Total Pembayaran</td>
                                <td class="px-6 py-4 text-right text-primary text-lg">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>