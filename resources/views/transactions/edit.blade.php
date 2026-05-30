<x-app-layout>
    <x-slot name="title">Ubah Status {{ $transaction->invoice_number }}</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Status Pesanan: ') }} {{ $transaction->invoice_number }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto bg-surface rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Pesanan <span class="text-danger">*</span></label>
                <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" required>
                    <option value="baru" {{ old('status', $transaction->status) == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="proses" {{ old('status', $transaction->status) == 'proses' ? 'selected' : '' }}>Diproses (Sedang Dicuci)</option>
                    <option value="selesai" {{ old('status', $transaction->status) == 'selesai' ? 'selected' : '' }}>Selesai (Siap Diambil)</option>
                    <option value="diambil" {{ old('status', $transaction->status) == 'diambil' ? 'selected' : '' }}>Diambil (Selesai Sepenuhnya)</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran <span class="text-danger">*</span></label>
                <select name="payment_status" id="payment_status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" required>
                    <option value="belum_lunas" {{ old('payment_status', $transaction->payment_status) == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    <option value="lunas" {{ old('payment_status', $transaction->payment_status) == 'lunas' ? 'selected' : '' }}>Lunas</option>
                </select>
                @error('payment_status')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end border-t border-gray-100 pt-4 mt-4">
                <a href="{{ route('transactions.show', $transaction) }}" class="mr-4 text-sm font-medium text-secondary hover:text-gray-900">Batal</a>
                <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-600 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>