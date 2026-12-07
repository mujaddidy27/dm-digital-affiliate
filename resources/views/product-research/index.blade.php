<x-app-layout>

    <x-slot name="header">
        <div>
            <p class="text-sm text-slate-500">AI Powered Research</p>
            <h2 class="font-bold text-xl text-gray-800">
                AI Product Research
            </h2>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="rounded-2xl p-8 mb-6 text-white shadow-lg"
                style="background:linear-gradient(110deg,#1d4ed8,#06b6d4)">

                <p class="text-sm opacity-80">
                    DM DIGITAL INTELLIGENCE
                </p>

                <h1 class="text-3xl font-bold mt-2">
                    AI Product Researcher
                </h1>

                <p class="mt-3 text-blue-50">
                    Temukan peluang produk affiliate dengan bantuan AI.
                </p>

            </div>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-100 text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-2xl shadow-sm border mb-6">

                <h3 class="font-bold text-lg mb-5">
                    Mulai Riset Produk
                </h3>

                <form method="POST" action="{{ route('product-research.run') }}">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Kata Kunci Produk
                            </label>

                            <input type="text" name="keyword" value="{{ old('keyword') }}"
                                placeholder="Contoh: Headphone Bluetooth" required
                                class="w-full rounded-xl border-slate-200">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Platform Affiliate
                            </label>

                            <select name="platform" required class="w-full rounded-xl border-slate-200">

                                <option value="Semua Platform">
                                    Semua Platform
                                </option>

                                <option value="Shopee" @selected(old('platform') == 'Shopee')>
                                    Shopee
                                </option>

                                <option value="TikTok" @selected(old('platform') == 'TikTok')>
                                    TikTok
                                </option>

                                <option value="Tokopedia" @selected(old('platform') == 'Tokopedia')>
                                    Tokopedia
                                </option>

                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-2">
                                Kategori Produk (Opsional)
                            </label>

                            <input type="text" name="category" value="{{ old('category') }}"
                                placeholder="Contoh: Elektronik, Fashion, Rumah Tangga"
                                class="w-full rounded-xl border-slate-200">
                        </div>

                    </div>

                    <button type="submit"
                        class="mt-6 px-7 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700">
                        ✨ Mulai Riset dengan AI
                    </button>

                </form>

            </div>


            @if (session('researchResult'))

                <div class="bg-white rounded-2xl shadow-sm border p-6">

                    <div class="mb-6">
                        <h3 class="font-bold text-xl text-slate-800">
                            Hasil AI Product Research
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ count(session('researchResult')) }} rekomendasi produk ditemukan.
                            Pilih produk yang ingin disimpan.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        @foreach (session('researchResult') as $product)
                            <div class="border border-slate-200 rounded-2xl p-5 hover:shadow-md transition">

                                <div class="flex items-start justify-between gap-3">

                                    <div>
                                        <h4 class="font-bold text-lg text-slate-800">
                                            {{ $product['name'] ?? 'Produk tanpa nama' }}
                                        </h4>

                                        <p class="text-sm text-slate-500 mt-1">
                                            {{ $product['category'] ?? 'Tanpa kategori' }}
                                        </p>
                                    </div>

                                    <span
                                        class="text-xs font-semibold px-3 py-1 rounded-full
                            {{ ($product['potential'] ?? '') == 'Tinggi'
                                ? 'bg-green-100 text-green-700'
                                : (($product['potential'] ?? '') == 'Sedang'
                                    ? 'bg-yellow-100 text-yellow-700'
                                    : 'bg-red-100 text-red-700') }}">
                                        {{ $product['potential'] ?? 'Belum dinilai' }}
                                    </span>

                                </div>

                                <div class="mt-5 space-y-3 text-sm">

                                    <div>
                                        <p class="font-semibold text-slate-700">
                                            Target Pembeli
                                        </p>
                                        <p class="text-slate-500">
                                            {{ $product['target_buyer'] ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-700">
                                            Alasan Layak Diuji
                                        </p>
                                        <p class="text-slate-500">
                                            {{ $product['reason_to_test'] ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-700">
                                            Ide Konten Promosi
                                        </p>
                                        <p class="text-slate-500">
                                            {{ $product['content_idea'] ?? '-' }}
                                        </p>
                                    </div>

                                </div>

                                <form method="POST" action="{{ route('product-research.save') }}" class="mt-5">

                                    @csrf

                                    <input type="hidden" name="name" value="{{ $product['name'] ?? '' }}">

                                    <input type="hidden" name="category" value="{{ $product['category'] ?? '' }}">

                                    <input type="hidden" name="platform" value="{{ session('researchPlatform') }}">

                                    <input type="hidden" name="target_buyer"
                                        value="{{ $product['target_buyer'] ?? '' }}">

                                    <input type="hidden" name="reason_to_test"
                                        value="{{ $product['reason_to_test'] ?? '' }}">

                                    <input type="hidden" name="content_idea"
                                        value="{{ $product['content_idea'] ?? '' }}">

                                    <input type="hidden" name="potential"
                                        value="{{ $product['potential'] ?? 'Sedang' }}">

                                    <button type="submit"
                                        class="w-full px-4 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700">
                                        + Simpan ke Daftar Produk
                                    </button>

                                </form>

                            </div>
                        @endforeach

                    </div>

                    <div class="mt-6 p-4 rounded-xl bg-yellow-50 text-yellow-800 text-sm">
                        Rekomendasi AI belum diverifikasi berdasarkan data penjualan aktual.
                        Periksa produk dan penawaran affiliate sebelum dipromosikan.
                    </div>

                </div>

            @endif


        </div>
    </div>

</x-app-layout>
