
<x-app-layout>

    <x-slot name="header">
        <div>
            <p class="text-sm text-slate-500">DM DIGITAL AI Studio</p>
            <h2 class="font-bold text-xl text-gray-800">
                AI Content Generator
            </h2>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4">

            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-green-100 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-4 rounded-xl bg-red-100 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-100 text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-gradient-to-r from-blue-700 to-cyan-500
                        rounded-2xl p-7 text-white mb-6">

                <p class="text-sm opacity-80">
                    AI POWERED MARKETING
                </p>

                <h1 class="text-3xl font-bold mt-2">
                    Content Generator
                </h1>

                <p class="mt-2">
                    Buat konten promosi otomatis dengan Gemini AI.
                </p>

            </div>

            <div class="bg-white rounded-2xl border shadow-sm p-6 mb-7">

                <h3 class="text-lg font-bold mb-4">
                    Produk yang akan dipromosikan
                </h3>

                <p class="text-xl font-bold text-blue-700">
                    {{ $product->name }}
                </p>

                <p class="text-sm text-slate-500 mt-1">
                    {{ $product->category ?? 'Tanpa kategori' }}
                    | Rp{{ number_format($product->price, 0, ',', '.') }}
                </p>

            </div>

            <div class="bg-white rounded-2xl border shadow-sm p-6 mb-7">

                <h3 class="text-lg font-bold mb-5">
                    Pengaturan Konten AI
                </h3>

                <form method="POST"
                      action="{{ route('ai-content.generate', $product) }}">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block font-semibold text-sm mb-2">
                                Platform
                            </label>

                            <select name="platform" required
                                    class="w-full rounded-xl border-slate-200">

                                <option value="TikTok">TikTok</option>
                                <option value="Instagram">Instagram</option>
                                <option value="YouTube">YouTube</option>

                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-sm mb-2">
                                Jenis Konten
                            </label>

                            <select name="content_type" required
                                    class="w-full rounded-xl border-slate-200">

                                <option value="Video">Video</option>
                                <option value="Caption">Caption</option>
                                <option value="Review">Review</option>

                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-sm mb-2">
                                Gaya Bahasa
                            </label>

                            <select name="tone" required
                                    class="w-full rounded-xl border-slate-200">

                                <option value="Persuasif">Persuasif</option>
                                <option value="Santai">Santai</option>
                                <option value="Profesional">Profesional</option>
                                <option value="Edukatif">Edukatif</option>

                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-sm mb-2">
                                Target Audiens
                            </label>

                            <input type="text"
                                   name="audience"
                                   required
                                   maxlength="255"
                                   placeholder="Contoh: Anak muda usia 18-30 tahun"
                                   class="w-full rounded-xl border-slate-200">
                        </div>

                    </div>

                    <button type="submit"
                            class="mt-6 px-7 py-3 rounded-xl
                                   bg-blue-600 text-white font-bold
                                   hover:bg-blue-700">

                        ✨ Generate Konten AI

                    </button>

                </form>

            </div>

            <div class="bg-white rounded-2xl border shadow-sm p-6">

                <h3 class="font-bold text-xl mb-5">
                    Riwayat Konten
                </h3>

                @forelse($contents as $content)

                    <div class="border rounded-xl p-5 mb-4">

                        <div class="flex justify-between flex-wrap gap-3">

                            <div>
                                <h4 class="font-bold text-lg">
                                    {{ $content->title }}
                                </h4>

                                <p class="text-sm text-slate-500">
                                    {{ $content->platform }}
                                    | {{ $content->content_type }}
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-full
                                         bg-yellow-100 text-yellow-700
                                         text-xs h-fit">
                                {{ ucfirst($content->status) }}
                            </span>

                        </div>

                        <div class="mt-4">
                            <p class="font-semibold text-sm">Hook</p>
                            <p class="text-slate-600">
                                {{ $content->hook }}
                            </p>
                        </div>

                        <div class="mt-4">
                            <p class="font-semibold text-sm">Caption</p>
                            <p class="text-slate-600 whitespace-pre-line">
                                {{ $content->caption }}
                            </p>
                        </div>

                        <div class="mt-4">
                            <p class="font-semibold text-sm">Naskah Konten</p>
                            <p class="text-slate-600 whitespace-pre-line">
                                {{ $content->video_script }}
                            </p>
                        </div>

                        <div class="mt-4">
                            <p class="font-semibold text-sm">Hashtag</p>
                            <p class="text-blue-600">
                                @foreach($content->hashtags ?? [] as $tag)
                                    #{{ ltrim($tag, '#') }}
                                @endforeach
                            </p>
                        </div>

                        <div class="mt-4">
                            <p class="font-semibold text-sm">Call To Action</p>
                            <p class="text-slate-600">
                                {{ $content->call_to_action }}
                            </p>
                        </div>

                                                {{-- TOMBOL AKSI KONTEN --}}
                        <div class="mt-5 pt-4 border-t flex gap-3">

                            <a href="{{ route('ai-content.edit', [$product, $content]) }}"
                               class="px-4 py-2 rounded-lg bg-blue-600
                                      text-white text-sm font-semibold
                                      hover:bg-blue-700">
                                ✏️ Edit Konten
                            </a>

                            <form method="POST"
                                  action="{{ route('ai-content.destroy', [$product, $content]) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus konten ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-4 py-2 rounded-lg bg-red-600
                                               text-white text-sm font-semibold
                                               hover:bg-red-700">
                                    🗑 Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-10 text-slate-400">
                        Belum ada konten yang dibuat.
                        <br>
                        Silakan mulai generate konten AI.
                    </div>

                @endforelse

                <div class="mt-5">
                    {{ $contents->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
