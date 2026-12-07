<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">
            Affiliate Products
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">

                <div class="bg-white p-5 rounded-2xl shadow-sm">
                    <p class="text-sm text-slate-500">Total Affiliate Products</p>
                    <h3 class="text-3xl font-bold mt-2">
                        {{ $totalAffiliateProducts }}
                    </h3>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm">
                    <p class="text-sm text-slate-500">Active Products</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2">
                        {{ $activeAffiliateProducts }}
                    </h3>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm">
                    <p class="text-sm text-slate-500">Average Commission</p>
                    <h3 class="text-3xl font-bold text-blue-600 mt-2">
                        {{ number_format($averageCommission, 2) }}%
                    </h3>
                </div>

            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm mb-6">

                <form method="GET" action="{{ route('affiliate-products.index') }}"
                    class="flex flex-col md:flex-row gap-3">

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
                        class="flex-1 rounded-xl border-slate-200">

                    <select name="platform" class="rounded-xl border-slate-200">

                        <option value="">Semua Platform</option>

                        <option value="Shopee" @selected(request('platform') == 'Shopee')>
                            Shopee
                        </option>

                        <option value="TikTok" @selected(request('platform') == 'TikTok')>
                            TikTok
                        </option>

                        <option value="Instagram" @selected(request('platform') == 'Instagram')>
                            Instagram
                        </option>

                        <option value="YouTube" @selected(request('platform') == 'YouTube')>
                            YouTube
                        </option>

                    </select>

                    <select name="status" class="rounded-xl border-slate-200">

                        <option value="">Semua Status</option>

                        <option value="active" @selected(request('status') == 'active')>
                            Active
                        </option>

                        <option value="inactive" @selected(request('status') == 'inactive')>
                            Inactive
                        </option>

                        <option value="draft" @selected(request('status') == 'draft')>
                            Draft
                        </option>

                    </select>

                    <button class="px-5 py-2 rounded-xl bg-slate-800 text-white">
                        Cari
                    </button>

                    <a href="{{ route('affiliate-products.index') }}"
                        class="px-5 py-2 rounded-xl bg-slate-100 text-center">
                        Reset
                    </a>

                </form>

            </div>

            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

                <div class="p-5 border-b">
                    <h3 class="font-bold text-lg">
                        Daftar Affiliate Products
                    </h3>
                    <p class="text-sm text-slate-500">
                        Produk yang sudah memiliki affiliate URL.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="p-4">Produk</th>
                                <th class="p-4">Platform</th>
                                <th class="p-4">Harga</th>
                                <th class="p-4">Komisi</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Affiliate URL</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">

                            @forelse($products as $product)
                                <tr class="hover:bg-slate-50">

                                    <td class="p-4 font-semibold">
                                        {{ $product->name }}
                                    </td>

                                    <td class="p-4">
                                        {{ $product->platform ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td class="p-4">
                                        {{ number_format($product->commission_rate, 2) }}%
                                    </td>

                                    <td class="p-4">
                                        {{ ucfirst($product->status) }}
                                    </td>


                                    <td class="p-4">
                                        <div class="flex items-center gap-3">

                                            <a href="{{ $product->affiliate_url }}" target="_blank"
                                                rel="noopener noreferrer"
                                                class="px-3 py-2 rounded-lg bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200">
                                                Buka Link
                                            </a>

                                            <button type="button"
                                                onclick="copyAffiliateLink(@js($product->affiliate_url))"
                                                class="px-3 py-2 rounded-lg bg-green-100 text-green-700 font-semibold hover:bg-green-200">
                                                Salin Link
                                            </button>

                                        </div>
                                    </td>


                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="p-10 text-center text-slate-400">
                                        Belum ada produk dengan affiliate URL.
                                        <br>
                                        Tambahkan affiliate URL melalui Product Management.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="p-5">
                    {{ $products->links() }}
                </div>

            </div>

        </div>
    </div>


    <script>
        function copyAffiliateLink(url) {
            navigator.clipboard.writeText(url)
                .then(() => {
                    alert('Link affiliate berhasil disalin!');
                })
                .catch(() => {
                    alert('Gagal menyalin link. Silakan coba kembali.');
                });
        }
    </script>

</x-app-layout>
