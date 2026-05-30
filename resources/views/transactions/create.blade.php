<x-app-layout>
    <x-slot name="title">Buat Pesanan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Pesanan Baru') }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-surface rounded-xl shadow-sm border border-gray-100 overflow-hidden" x-data="transactionForm()">
        <form action="{{ route('transactions.store') }}" method="POST" class="p-6">
            @csrf

            <!-- Pilih Pelanggan -->
            <div class="mb-6 pb-6 border-b border-gray-100">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Pelanggan</h3>
                <div>
                    <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Pelanggan <span class="text-danger">*</span></label>
                    <div class="flex items-center gap-2">
                        <select name="customer_id" id="customer_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->phone ?? 'Tanpa No. HP' }})
                                </option>
                            @endforeach
                        </select>
                        <a href="{{ route('customers.create') }}" target="_blank" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-md text-sm border border-gray-300 hover:bg-gray-200" title="Tambah Pelanggan Baru">Baru</a>
                    </div>
                    @error('customer_id')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Pilih Layanan -->
            <div class="mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Rincian Layanan</h3>
                
                <table class="w-full text-left border-collapse mb-4">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-sm tracking-wider">
                            <th class="px-4 py-2 font-medium">Layanan</th>
                            <th class="px-4 py-2 font-medium w-32">Harga (Rp)</th>
                            <th class="px-4 py-2 font-medium w-32">Berat/Jml</th>
                            <th class="px-4 py-2 font-medium w-32">Subtotal (Rp)</th>
                            <th class="px-4 py-2 font-medium text-right w-16"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in items" :key="index">
                            <tr class="border-b border-gray-100">
                                <td class="px-4 py-3">
                                    <select :name="`service_id[${index}]`" x-model="item.service_id" @change="updateService(index)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" required>
                                        <option value="">-- Pilih Layanan --</option>
                                        <template x-for="service in availableServices" :key="service.id">
                                            <option :value="service.id" x-text="service.name + ' (' + service.type + ')'"></option>
                                        </template>
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" readonly x-model="item.price_formatted" class="w-full rounded-md border-gray-200 bg-gray-50 text-gray-500 shadow-sm sm:text-sm">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" step="0.1" min="0.1" :name="`quantity[${index}]`" x-model="item.quantity" @input="calculateTotal()" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" required>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" readonly x-model="item.subtotal_formatted" class="w-full rounded-md border-gray-200 bg-gray-50 font-medium text-gray-900 shadow-sm sm:text-sm">
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" @click="removeItem(index)" class="text-danger hover:text-red-700" x-show="items.length > 1">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                
                <button type="button" @click="addItem()" class="text-sm font-medium text-primary hover:text-blue-700">+ Tambah Baris Layanan</button>
            </div>

            <!-- Grand Total -->
            <div class="bg-gray-50 p-4 rounded-lg flex justify-between items-center mb-6">
                <span class="text-lg font-medium text-gray-700">Total Harga:</span>
                <span class="text-2xl font-bold text-primary" x-text="grandTotalFormatted">Rp 0</span>
            </div>

            <div class="flex items-center justify-end border-t border-gray-100 pt-4">
                <a href="{{ route('transactions.index') }}" class="mr-4 text-sm font-medium text-secondary hover:text-gray-900">Batal</a>
                <button type="submit" class="bg-primary text-white px-6 py-2 rounded-md font-medium hover:bg-blue-600 transition" :disabled="items.length === 0 || !items[0].service_id">
                    Simpan & Buat Pesanan
                </button>
            </div>
        </form>
    </div>

    <!-- Script AlpineJS untuk Dinamis Form (Harga & Subtotal) -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('transactionForm', () => ({
                availableServices: JSON.parse('{!! json_encode($services) !!}'),
                items: [
                    { service_id: '', price: 0, price_formatted: '0', quantity: 1, subtotal: 0, subtotal_formatted: '0' }
                ],
                grandTotal: 0,
                grandTotalFormatted: 'Rp 0',
                
                addItem() {
                    this.items.push({ service_id: '', price: 0, price_formatted: '0', quantity: 1, subtotal: 0, subtotal_formatted: '0' });
                },
                
                removeItem(index) {
                    this.items.splice(index, 1);
                    this.calculateTotal();
                },
                
                updateService(index) {
                    let serviceId = this.items[index].service_id;
                    let service = this.availableServices.find(s => s.id == serviceId);
                    
                    if (service) {
                        this.items[index].price = service.price;
                        this.items[index].price_formatted = this.formatCurrency(service.price);
                    } else {
                        this.items[index].price = 0;
                        this.items[index].price_formatted = '0';
                    }
                    this.calculateTotal();
                },
                
                calculateTotal() {
                    this.grandTotal = 0;
                    this.items.forEach(item => {
                        let qty = parseFloat(item.quantity) || 0;
                        item.subtotal = item.price * qty;
                        item.subtotal_formatted = this.formatCurrency(item.subtotal);
                        this.grandTotal += item.subtotal;
                    });
                    this.grandTotalFormatted = 'Rp ' + this.formatCurrency(this.grandTotal);
                },
                
                formatCurrency(value) {
                    return Number(value).toLocaleString('id-ID');
                }
            }))
        })
    </script>
</x-app-layout>