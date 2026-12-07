<x-app-layout>
    <div class="min-h-screen bg-slate-100">
        <div class="flex min-h-screen">

            {{-- SIDEBAR --}}
            <aside class="hidden w-64 shrink-0 flex-col bg-slate-950 text-white md:flex">
                <div class="border-b border-white/10 p-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl font-bold">
                            DM
                        </div>
                        <div>
                            <h1 class="font-bold tracking-wide">DM DIGITAL</h1>
                            <p class="text-xs text-slate-400">AFFILIATE MANAGEMENT</p>
                        </div>
                    </div>
                </div>

                <nav class="flex-1 space-y-1 p-4">
                    <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-widest text-slate-500">
                        Main Menu
                    </p>

                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white">
                        <span>▦</span> Overview Dashboard
                    </a>


                    @php
                        $menus = [
                            ['Product Research', '⌕'],
                            ['Affiliate Products', '▣'],
                            ['AI Agents', '✧'],
                            ['Content Studio', '▤'],
                            ['Content Planner', '▦'],
                            ['Social Media', '◎'],
                            ['Analytics', '▥'],
                            ['Client Management', '♙'],
                            ['Automation Center', '⌘'],
                            ['Finance', 'Rp'],
                        ];
                    @endphp

                    {{-- @foreach ($menus as $menu) --}}
                    <div
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-slate-400 transition hover:bg-white/10 hover:text-white">
                        <a href="{{ route('product-research.index') }}">
                            Product Research ⌕
                        </a>
                        <span class="ml-auto text-xs text-slate-600">Soon</span>
                    </div>
                    <div
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-slate-400 transition hover:bg-white/10 hover:text-white">
                        <a href="{{ route('products.index') }}">
                            Product
                        </a>
                        <span class="ml-auto text-xs text-slate-600">Soon</span>
                    </div>
                    <div
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-slate-400 transition hover:bg-white/10 hover:text-white">
                        <a href="{{ route('affiliate-products.index') }}">
                            Affiliate Products ▣
                        </a>
                        <span class="ml-auto text-xs text-slate-600">Soon</span>
                    </div>
                    {{-- @endforeach --}}
                </nav>

                <div class="border-t border-white/10 p-4">
                    <p class="text-xs text-slate-500">DM DIGITAL AFFILIATE</p>
                    <p class="mt-1 text-xs text-slate-400">Version 1.0.0</p>
                </div>
            </aside>

            {{-- MAIN CONTENT --}}
            <main class="min-w-0 flex-1">

                {{-- HEADER --}}
                <header
                    class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-white/90 px-5 py-5 shadow-sm md:px-8">
                    <div>
                        <p class="text-sm text-slate-500">Company Overview</p>
                        <h2 class="text-2xl font-bold text-slate-800">
                            Dashboard
                        </h2>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-semibold text-slate-800">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-slate-500">Administrator</p>
                        </div>

                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:bg-slate-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </header>

                <div class="space-y-7 p-5 md:p-8">

                    {{-- WELCOME --}}
                    <section
                        class="overflow-hidden rounded-2xl bg-gradient-to-r from-blue-700 via-blue-600 to-cyan-500 p-7 text-white shadow-lg">
                        <p class="text-sm text-blue-100">Welcome Back, Administrator</p>
                        <h3 class="mt-2 text-2xl font-bold md:text-3xl">
                            Selamat datang di DM DIGITAL!
                        </h3>
                        <p class="mt-2 max-w-xl text-sm text-blue-100">
                            Pusat kendali bisnis affiliate marketing dan AI automation Anda.
                        </p>
                        <div class="mt-5 inline-flex rounded-lg bg-white/15 px-4 py-2 text-sm">
                            AI Powered Digital Marketing Company
                        </div>
                    </section>

                    {{-- STATISTICS --}}
                    <section>
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-800">
                                Business Overview
                            </h3>
                            <span class="text-xs text-slate-500">Data awal sistem</span>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                            @php
                                $stats = [
                                    ['Total Products', '0', 'Produk terdaftar', '📦', 'bg-blue-100 text-blue-700'],
                                    ['Total Contents', '0', 'Konten dibuat', '🎬', 'bg-cyan-100 text-cyan-700'],
                                    ['Affiliate Clicks', '0', 'Klik tercatat', '👆', 'bg-violet-100 text-violet-700'],
                                    [
                                        'Total Commission',
                                        'Rp 0',
                                        'Komisi tercatat',
                                        '💰',
                                        'bg-emerald-100 text-emerald-700',
                                    ],
                                ];
                            @endphp

                            @foreach ($stats as $stat)
                                <div
                                    class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm text-slate-500">{{ $stat[0] }}</p>
                                        <div
                                            class="flex h-11 w-11 items-center justify-center rounded-xl {{ $stat[4] }}">
                                            {{ $stat[3] }}
                                        </div>
                                    </div>
                                    <h4 class="mt-4 text-2xl font-bold text-slate-800">
                                        {{ $stat[1] }}
                                    </h4>
                                    <p class="mt-1 text-xs text-slate-400">{{ $stat[2] }}</p>
                                </div>
                            @endforeach

                        </div>
                    </section>

                    {{-- LOWER SECTION --}}
                    <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
                            <h3 class="font-bold text-slate-800">Affiliate Performance</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Grafik performa akan aktif setelah integrasi analytics.
                            </p>

                            <div
                                class="mt-6 flex h-48 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50">
                                <div class="text-center">
                                    <div class="text-4xl">📊</div>
                                    <p class="mt-2 text-sm font-medium text-slate-600">
                                        Belum ada data performa
                                    </p>
                                    <p class="text-xs text-slate-400">
                                        Tambahkan produk dan konten untuk memulai.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <h3 class="font-bold text-slate-800">System Status</h3>
                            <p class="mt-1 text-sm text-slate-500">Status modul perusahaan</p>

                            <div class="mt-5 space-y-4">
                                @foreach (['Laravel Application', 'MySQL Database', 'Administrator Login'] as $system)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-slate-600">{{ $system }}</span>
                                        <span
                                            class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Ready
                                        </span>
                                    </div>
                                @endforeach

                                @foreach (['AI Automation', 'n8n Integration'] as $system)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-slate-600">{{ $system }}</span>
                                        <span
                                            class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                            Pending
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </section>

                    {{-- FOOTER --}}
                    <footer class="border-t border-slate-200 pt-5 text-center text-xs text-slate-400">
                        © {{ date('Y') }} DM DIGITAL AFFILIATE. All Rights Reserved.
                    </footer>

                </div>
            </main>
        </div>
    </div>
</x-app-layout>
