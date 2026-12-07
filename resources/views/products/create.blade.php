
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">
            Tambah Produk Affiliate
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-800">
                        Informasi Produk
                    </h3>
                    <p class="text-sm text-slate-500">
                        Masukkan informasi produk yang akan dipromosikan.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl bg-red-50 p-4 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.store') }}"
                      method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Nama Produk *
                        </label>
                        <input type="text" name="name"
                            value="{{ old('name') }}"
                            required
                            class="w-full rounded-xl border-slate-200"
                            placeholder="Contoh: Headphone Bluetooth">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Platform *
                            </label>
                            <select name="platform"
                                class="w-full rounded-xl border-slate-200">
                                <option value="">Pilih platform</option>
                                @foreach (['Shopee','TikTok','Instagram','YouTube'] as $platform)
                                    <option value="{{ $platform }}"
                                        @selected(old('platform') == $platform)>
                                        {{ $platform }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Kategori
                            </label>
                            <input type="text" name="category"
                                value="{{ old('category') }}"
                                class="w-full rounded-xl border-slate-200"
                                placeholder="Elektronik, Fashion, dll.">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Harga Produk (Rp) *
                            </label>
                            <input type="number" name="price"
                                value="{{ old('price', 0) }}"
                                min="0" step="0.01" required
                                class="w-full rounded-xl border-slate-200">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Komisi (%)
                            </label>
                            <input type="number" name="commission_rate"
                                value="{{ old('commission_rate', 0) }}"
                                min="0" max="100" step="0.01"
                                class="w-full rounded-xl border-slate-200">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Link Affiliate
                        </label>
                        <input type="url" name="affiliate_url"
                            value="{{ old('affiliate_url') }}"
                            class="w-full rounded-xl border-slate-200"
                            placeholder="https://...">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            URL Gambar Produk
                        </label>
                        <input type="url" name="image_url"
                            value="{{ old('image_url') }}"
                            class="w-full rounded-xl border-slate-200"
                            placeholder="https://...">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Status Produk
                        </label>
                        <select name="status"
                            class="w-full rounded-xl border-slate-200">
                            <option value="draft">Draft</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Catatan
                        </label>
                        <textarea name="notes" rows="4"
                            class="w-full rounded-xl border-slate-200"
                            placeholder="Catatan produk...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-4">
                        <button type="submit"
                            class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">
                            Simpan Produk
                        </button>

                        <a href="{{ route('products.index') }}"
                            class="rounded-xl bg-slate-100 px-6 py-3 font-semibold text-slate-700">
                            Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
