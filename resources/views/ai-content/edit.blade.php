
<x-app-layout>

    <x-slot name="header">
        <div>
            <p class="text-sm text-slate-500">DM DIGITAL AI Studio</p>
            <h2 class="font-bold text-xl text-gray-800">
                Edit Konten AI
            </h2>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4">

            <div class="bg-white rounded-2xl border shadow-sm p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-800">
                        Edit Konten Promosi
                    </h1>

                    <p class="text-sm text-slate-500 mt-2">
                        Produk: {{ $product->name }}
                    </p>
                </div>

                @if($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-red-100 text-red-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('ai-content.update', [$product, $content]) }}">

                    @csrf
                    @method('PUT')

                    {{-- PLATFORM --}}
                    <div class="mb-5">
                        <label class="block font-semibold text-sm mb-2">
                            Platform
                        </label>

                        <select name="platform"
                                class="w-full rounded-xl border-slate-200"
                                required>

                            @foreach(['TikTok', 'Instagram', 'YouTube'] as $platform)
                                <option value="{{ $platform }}"
                                    {{ old('platform', $content->platform) == $platform ? 'selected' : '' }}>
                                    {{ $platform }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- JENIS KONTEN --}}
                    <div class="mb-5">
                        <label class="block font-semibold text-sm mb-2">
                            Jenis Konten
                        </label>

                        <select name="content_type"
                                class="w-full rounded-xl border-slate-200"
                                required>

                            @foreach(['Video', 'Caption', 'Review'] as $type)
                                <option value="{{ $type }}"
                                    {{ old('content_type', $content->content_type) == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- HOOK --}}
                    <div class="mb-5">
                        <label class="block font-semibold text-sm mb-2">
                            Hook / Kalimat Pembuka
                        </label>

                        <input type="text"
                               name="hook"
                               value="{{ old('hook', $content->hook) }}"
                               maxlength="255"
                               class="w-full rounded-xl border-slate-200">
                    </div>

                    {{-- JUDUL --}}
                    <div class="mb-5">
                        <label class="block font-semibold text-sm mb-2">
                            Judul Konten
                        </label>

                        <input type="text"
                               name="title"
                               value="{{ old('title', $content->title) }}"
                               maxlength="255"
                               class="w-full rounded-xl border-slate-200">
                    </div>

                    {{-- CAPTION --}}
                    <div class="mb-5">
                        <label class="block font-semibold text-sm mb-2">
                            Caption
                        </label>

                        <textarea name="caption"
                                  rows="5"
                                  class="w-full rounded-xl border-slate-200">{{ old('caption', $content->caption) }}</textarea>
                    </div>

                    {{-- HASHTAG --}}
                    <div class="mb-5">
                        <label class="block font-semibold text-sm mb-2">
                            Hashtag
                        </label>

                        <textarea name="hashtags_text"
                                  rows="3"
                                  placeholder="Contoh: affiliate, produkmurah, rekomendasi"
                                  class="w-full rounded-xl border-slate-200">{{ old('hashtags_text', implode(', ', $content->hashtags ?? [])) }}</textarea>

                        <p class="text-xs text-slate-400 mt-1">
                            Pisahkan setiap hashtag menggunakan koma.
                        </p>
                    </div>

                    {{-- NASKAH VIDEO --}}
                    <div class="mb-5">
                        <label class="block font-semibold text-sm mb-2">
                            Naskah Video
                        </label>

                        <textarea name="video_script"
                                  rows="7"
                                  class="w-full rounded-xl border-slate-200">{{ old('video_script', $content->video_script) }}</textarea>
                    </div>

                    {{-- CALL TO ACTION --}}
                    <div class="mb-5">
                        <label class="block font-semibold text-sm mb-2">
                            Call To Action
                        </label>

                        <textarea name="call_to_action"
                                  rows="3"
                                  class="w-full rounded-xl border-slate-200">{{ old('call_to_action', $content->call_to_action) }}</textarea>
                    </div>

                    {{-- STATUS --}}
                    <div class="mb-6">
                        <label class="block font-semibold text-sm mb-2">
                            Status Konten
                        </label>

                        <select name="status"
                                class="w-full rounded-xl border-slate-200"
                                required>

                            @foreach(['draft', 'review', 'published'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('status', $content->status) == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex flex-wrap gap-3">

                        <button type="submit"
                                class="px-6 py-3 rounded-xl bg-blue-600
                                       text-white font-bold hover:bg-blue-700">
                            💾 Simpan Perubahan
                        </button>

                        <a href="{{ route('ai-content.index', $product) }}"
                           class="px-6 py-3 rounded-xl bg-slate-200
                                  text-slate-700 font-bold hover:bg-slate-300">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
