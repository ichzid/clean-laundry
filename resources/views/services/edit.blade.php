<x-app-layout>
    <x-slot name="title">Edit Layanan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Layanan') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto bg-surface rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('services.update', $service) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Layanan <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" value="{{ old('name', $service->name) }}" required>
                @error('name')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Jenis Layanan <span class="text-danger">*</span></label>
                <select name="type" id="type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" required>
                    <option value="kiloan" {{ old('type', $service->type) == 'kiloan' ? 'selected' : '' }}>Kiloan</option>
                    <option value="satuan" {{ old('type', $service->type) == 'satuan' ? 'selected' : '' }}>Satuan</option>
                </select>
                @error('type')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) <span class="text-danger">*</span></label>
                <!-- Casting the decimal value to float/int to remove trailing zeros if needed, or simply let HTML handle it -->
                <input type="number" name="price" id="price" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" value="{{ old('price', (float)$service->price) }}" min="0" required>
                @error('price')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="estimated_days" class="block text-sm font-medium text-gray-700 mb-1">Estimasi Waktu Selesai (Hari) <span class="text-danger">*</span></label>
                <input type="number" name="estimated_days" id="estimated_days" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" value="{{ old('estimated_days', $service->estimated_days) }}" min="1" required>
                @error('estimated_days')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end border-t border-gray-100 pt-4 mt-4">
                <a href="{{ route('services.index') }}" class="mr-4 text-sm font-medium text-secondary hover:text-gray-900">Batal</a>
                <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-600 transition">
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
</x-app-layout>