
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('products.update', $product->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- Nama Produk -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Nama Produk
                        </label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        >
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Platform -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Platform
                        </label>
                        <select
                            name="platform"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                        >
                            <option value="">Pilih Platform</option>
                            @foreach (['Shopee', 'TikTok', 'Instagram', 'YouTube'] as $platform)
                                <option value="{{ $platform }}"
                                    {{ old('platform', $product->platform) == $platform ? 'selected' : '' }}>
                                    {{ $platform }}
                                </option>
                            @endforeach
                        </select>
                        @error('platform')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Kategori
                        </label>
                        <input
                            type="text"
                            name="category"
                            value="{{ old('category', $product->category) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                        >
                        @error('category')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Harga -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Harga Produk (Rp)
                        </label>
                        <input
                            type="number"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            min="0"
                            step="0.01"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        >
                        @error('price')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Komisi -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Komisi (%)
                        </label>
                        <input
                            type="number"
                            name="commission_rate"
                            value="{{ old('commission_rate', $product->commission_rate) }}"
                            min="0"
                            max="100"
                            step="0.01"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        >
                        @error('commission_rate')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Link Affiliate -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Link Affiliate
                        </label>
                        <input
                            type="url"
                            name="affiliate_url"
                            value="{{ old('affiliate_url', $product->affiliate_url) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                        >
                        @error('affiliate_url')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- URL Gambar -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            URL Gambar Produk
                        </label>
                        <input
                            type="url"
                            name="image_url"
                            value="{{ old('image_url', $product->image_url) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                        >
                        @error('image_url')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="block font-medium text-sm text-gray-700">
                            Status
                        </label>
                        <select
                            name="status"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required
                        >
                            @foreach (['draft' => 'Draft', 'active' => 'Active', 'inactive' => 'Inactive'] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('status', $product->status) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Catatan -->
                    <div class="mb-6">
                        <label class="block font-medium text-sm text-gray-700">
                            Catatan
                        </label>
                        <textarea
                            name="notes"
                            rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                        >{{ old('notes', $product->notes) }}</textarea>
                        @error('notes')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="flex items-center gap-3">
                        <button
                            type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                        >
                            Simpan Perubahan
                        </button>

                        <a
                            href="{{ route('products.index') }}"
                            class="px-5 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300"
                        >
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
