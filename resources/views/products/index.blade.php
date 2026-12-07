<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-gray-800">
                Product Management
            </h2>
            <a href="{{ route('products.create') }}"
                class="px-5 py-2.5 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700">
                + Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-5 p-4 rounded-xl bg-green-100 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 mb-6">
                <form method="GET" action="{{ route('products.index') }}" class="flex flex-col md:flex-row gap-3">

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama produk..." class="flex-1 rounded-xl border-slate-200">

                    <select name="platform" class="rounded-xl border-slate-200">
                        <option value="">Semua Platform</option>
                        <option value="Shopee" @selected(request('platform') == 'Shopee')>Shopee</option>
                        <option value="TikTok" @selected(request('platform') == 'TikTok')>TikTok</option>
                        <option value="Instagram" @selected(request('platform') == 'Instagram')>Instagram</option>
                        <option value="YouTube" @selected(request('platform') == 'YouTube')>YouTube</option>
                    </select>

                    <button type="submit" class="px-5 py-2 rounded-xl bg-slate-800 text-white">
                        Cari
                    </button>

                    <a href="{{ route('products.index') }}" class="px-5 py-2 rounded-xl bg-slate-100 text-center">
                        Reset
                    </a>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h3 class="font-bold text-lg text-slate-800">Daftar Produk Affiliate</h3>
                    <p class="text-sm text-slate-500">
                        Total {{ $products->total() }} produk terdaftar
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
                                <th class="p-4">AI Score</th>
                                <th class="p-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($products as $product)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-4 font-semibold text-slate-800">
                                        {{ $product->name }}
                                        <div class="text-xs text-slate-400">
                                            {{ $product->category ?? 'Tanpa kategori' }}
                                        </div>
                                    </td>

                                    <td class="p-4">
                                        {{ $product->platform ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td class="p-4">
                                        {{ number_format($product->commission_rate, 2, ',', '.') }}%
                                    </td>

                                    <td class="p-4">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs
                                            {{ $product->status == 'active' ? 'bg-green-100 text-green-700' : ($product->status == 'inactive' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                            {{ ucfirst($product->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        @if (!is_null($product->ai_score))
                                            <span
                                                class="px-3 py-1 rounded-full font-bold
            {{ $product->ai_score >= 80
                ? 'bg-green-100 text-green-700'
                : ($product->ai_score >= 60
                    ? 'bg-yellow-100 text-yellow-700'
                    : 'bg-red-100 text-red-700') }}">
                                                {{ $product->ai_score }}/100
                                            </span>
                                        @else
                                            <span class="text-slate-400">Belum dinilai</span>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <div class="flex gap-3">
                                            <a href="{{ route('products.edit', $product) }}"
                                                class="text-blue-600 font-semibold">
                                                Edit
                                            </a>

                                            <form method="POST" action="{{ route('products.destroy', $product) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="text-red-600 font-semibold">
                                                    Hapus
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('products.score', $product) }}"
                                                onsubmit="return confirm('Lakukan penilaian AI untuk produk ini?')">

                                                @csrf

                                                <button type="submit" class="text-purple-600 font-semibold">
                                                    ✨ Nilai AI
                                                </button>
                                            </form>

                                            <a href="{{ route('ai-content.index', $product) }}"
                                                class="text-purple-600 font-semibold">
                                                AI Content
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-10 text-center text-slate-400">
                                        Belum ada produk affiliate.
                                        <br>
                                        Silakan tambahkan produk pertama Anda.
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
</x-app-layout>
