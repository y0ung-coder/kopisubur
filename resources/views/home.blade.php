@extends('layouts.app')

@section('title', 'KopiSubur — Pupuk Organik Cair Siap Semprot dari Ampas Kopi')

@section('content')
    {{-- HERO SECTION (Inspired by Final Pitch Slide 1 & Design Thinking Header) --}}
    <section class="relative overflow-hidden border-b border-cream-100/10">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <p class="eyebrow-kicker">KopiSubur &middot; Kelompok 9 &middot; Universitas Pembangunan Jaya</p>

                    <h1 class="mt-4 font-serif text-5xl font-bold leading-[1.05] tracking-tight text-cream-50 sm:text-6xl lg:text-7xl">
                        KOPI <span class="script-accent font-semibold text-latte-300">Subur</span>
                    </h1>

                    <p class="mt-4 text-lg font-medium text-latte-300 sm:text-xl">
                        Coffee Waste to Green Innovation
                    </p>

                    <p class="mt-5 max-w-xl text-base leading-relaxed text-cream-200/85 sm:text-lg">
                        Pupuk organik cair <strong class="font-semibold text-cream-50">siap semprot</strong> hasil fermentasi ampas kopi, air cucian beras, dan EM4.
                        <span class="italic text-cream-100">&ldquo;Suburkan tanaman, tanpa mengotori tangan.&rdquo;</span>
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="#pesan" class="inline-flex items-center gap-2 rounded-full bg-cream-100 px-7 py-3.5 text-sm font-bold text-espresso-900 shadow-lg transition hover:bg-latte-300">
                            Pesan Sekarang
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="#cara-pakai" class="inline-flex items-center gap-2 rounded-full border border-cream-100/30 px-6 py-3.5 text-sm font-semibold text-cream-100 transition hover:border-latte-300 hover:text-latte-300">
                            Lihat Cara Pakai
                        </a>
                    </div>

                    {{-- Key Validation Highlights from Design Thinking & Proposal --}}
                    <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div class="card-espresso px-4 py-3.5">
                            <p class="font-serif text-2xl font-bold text-cream-50">100%</p>
                            <p class="mt-0.5 text-xs text-cream-200/75">Bahan Organik Alami</p>
                        </div>
                        <div class="card-espresso px-4 py-3.5">
                            <p class="font-serif text-2xl font-bold text-latte-300">5 / 5</p>
                            <p class="mt-0.5 text-xs text-cream-200/75">Skor Higienitas Uji Coba</p>
                        </div>
                        <div class="card-espresso px-4 py-3.5">
                            <p class="font-serif text-2xl font-bold text-cream-50">Rp 15rb</p>
                            <p class="mt-0.5 text-xs text-cream-200/75">Botol Spray 250 ml</p>
                        </div>
                        <div class="card-espresso px-4 py-3.5">
                            <p class="font-serif text-2xl font-bold text-leaf-100">2x / mgg</p>
                            <p class="mt-0.5 text-xs text-cream-200/75">Cukup Kocok &amp; Semprot</p>
                        </div>
                    </div>
                </div>

                {{-- Product Hero Bottle Photo --}}
                <div class="lg:col-span-5">
                    <div class="relative mx-auto max-w-sm">
                        <div class="overflow-hidden rounded-[2rem] border border-cream-100/20 bg-wood-800/70 p-3 shadow-2xl">
                            <img
                                src="{{ asset('images/kopisubur-bottle.jpg') }}"
                                alt="Botol Spray KopiSubur Pupuk Organik Cair 250 ml"
                                class="aspect-[3/4] w-full rounded-[1.5rem] object-cover"
                            >
                        </div>
                        <div class="card-cream absolute -bottom-5 -left-3 max-w-[230px] px-4 py-3 sm:-left-6">
                            <p class="text-[11px] font-bold uppercase tracking-widest text-leaf-600">Formula Anti-Bau</p>
                            <p class="mt-0.5 text-xs leading-snug text-espresso-700">
                                Aman untuk tanaman hias indoor, tidak mengganggu pernapasan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 01. PERMASALAHAN (Mirrors Final Pitch Slides 4, 5, 6) --}}
    <section id="masalah" class="py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="eyebrow-kicker">01 &middot; Permasalahan</p>
                <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50 sm:text-4xl">
                    3 Masalah Nyata di Sekitar Kita
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-cream-200/80 sm:text-base">
                    Tren minum kopi terus meningkat, sementara ampasnya terbuang sia-sia. Di sisi lain, banyak pemilik tanaman hias di rumah enggan memupuk secara rutin.
                </p>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($problems as $problem)
                    <article class="card-cream flex flex-col justify-between p-7">
                        <div>
                            <span class="inline-flex rounded-full bg-espresso-900/10 px-3 py-1 text-xs font-semibold text-espresso-800">
                                {{ $problem['stat'] }}
                            </span>
                            <h3 class="mt-4 font-serif text-xl font-bold text-espresso-900">
                                {{ $problem['title'] }}
                            </h3>
                            <p class="mt-3 text-sm leading-relaxed text-espresso-700">
                                {{ $problem['description'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Opportunity Pill Banner directly inspired by Final Pitch Slide 4 --}}
            <div class="mt-8 inline-flex flex-wrap items-center gap-2 rounded-2xl bg-cream-100 px-6 py-4 text-sm text-espresso-900 shadow-lg sm:rounded-full">
                <span class="font-bold text-leaf-600">Peluang:</span>
                <span>Ampas kopi mengandung Nitrogen, Fosfor, dan Kalium (NPK) yang dapat diolah menjadi pupuk cair praktis siap semprot.</span>
            </div>
        </div>
    </section>

    {{-- 02. SOLUSI, BAHAN & PROSES PEMBUATAN (Mirrors Final Pitch Slides 10, 11, 12) --}}
    <section id="solusi" class="border-y border-cream-100/10 bg-wood-950/45 py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <p class="eyebrow-kicker">02 &middot; Solusi Yang Ditawarkan</p>
                    <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50 sm:text-4xl">
                        Kenapa Memilih KopiSubur?
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-cream-200/80 sm:text-base">
                        KopiSubur memanfaatkan limbah ampas kopi kedai lokal dan air cucian beras yang difermentasi bersama EM4 (Effective Microorganisms) menjadi nutrisi cair bersih siap pakai.
                    </p>

                    <div class="mt-7 overflow-hidden rounded-3xl border border-cream-100/15 shadow-xl">
                        <img
                            src="{{ asset('images/kopisubur-lifestyle.jpg') }}"
                            alt="Menyemprot tanaman hias indoor menggunakan KopiSubur"
                            class="aspect-[16/10] w-full object-cover"
                        >
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="card-cream p-7 sm:p-8">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-espresso-900/10 pb-4">
                            <h3 class="font-serif text-2xl font-bold text-espresso-900">Bahan &amp; Proses Pembuatan</h3>
                            <span class="rounded-full bg-leaf-100 px-3 py-1 text-xs font-semibold text-leaf-600">Fermentasi 7–14 Hari</span>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-2">
                            <span class="rounded-xl bg-espresso-900 px-3.5 py-2 text-xs font-semibold text-cream-100">Ampas Kopi (NPK Alami)</span>
                            <span class="rounded-xl bg-espresso-800 px-3.5 py-2 text-xs font-semibold text-cream-100">Air Cucian Beras</span>
                            <span class="rounded-xl bg-leaf-600 px-3.5 py-2 text-xs font-semibold text-cream-50">EM4 Penetral Bau</span>
                        </div>

                        <ol class="mt-6 space-y-3">
                            @foreach ($processSteps as $step)
                                <li class="flex items-start gap-3.5 rounded-2xl bg-cream-200/75 px-4 py-3.5">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-espresso-900 text-xs font-bold text-cream-100">
                                        {{ $step['step'] }}
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-espresso-900">{{ $step['title'] }}</p>
                                        <p class="mt-0.5 text-xs leading-relaxed text-espresso-700">{{ $step['detail'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>

            {{-- 3 Core Benefits Cards --}}
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ($benefits as $benefit)
                    <div class="card-espresso p-7">
                        <p class="text-xs font-semibold uppercase tracking-widest text-latte-300">{{ $benefit['subtitle'] }}</p>
                        <h3 class="mt-2 font-serif text-xl font-bold text-cream-50">{{ $benefit['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-cream-200/80">{{ $benefit['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 03. KATALOG PRODUK (Loaded from SQLite Database via Laravel Eloquent) --}}
    <section id="produk" class="py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="eyebrow-kicker">03 &middot; Varian &amp; Harga</p>
                    <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50 sm:text-4xl">
                        Pilih Kemasan KopiSubur
                    </h2>
                </div>
                <p class="max-w-md text-sm text-cream-200/75">
                    Teruji di pasar dengan 100% responden berminat membeli di kisaran harga Rp 10.000 – Rp 20.000.
                </p>
            </div>

            <div class="mt-10 grid gap-7 lg:grid-cols-3">
                @foreach ($products as $product)
                    <article class="card-cream flex flex-col overflow-hidden {{ $product->is_featured ? 'ring-2 ring-latte-400' : '' }}">
                        <div class="relative aspect-[16/11] w-full overflow-hidden bg-wood-800">
                            <img
                                src="{{ asset($product->image_path) }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover"
                            >
                            @if ($product->badge)
                                <span class="absolute left-4 top-4 rounded-full bg-espresso-900/90 px-3.5 py-1 text-xs font-semibold text-latte-300 backdrop-blur-sm">
                                    {{ $product->badge }}
                                </span>
                            @endif
                            <span class="absolute bottom-3 right-3 rounded-full bg-cream-100/95 px-3 py-1 text-xs font-bold text-espresso-900">
                                {{ $product->size_label }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex items-baseline justify-between gap-3">
                                <h3 class="font-serif text-xl font-bold text-espresso-900">{{ $product->name }}</h3>
                            </div>
                            <p class="mt-1 font-serif text-2xl font-bold text-leaf-600">{{ $product->formatted_price }}</p>

                            <p class="mt-3 text-sm leading-relaxed text-espresso-700">
                                {{ $product->short_description }}
                            </p>

                            <ul class="mt-4 space-y-2 border-t border-espresso-900/10 pt-4 text-xs text-espresso-700">
                                @foreach ($product->features as $feature)
                                    <li class="flex items-start gap-2">
                                        <span class="mt-0.5 text-leaf-600">&#10003;</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="mt-6 pt-2">
                                <button
                                    type="button"
                                    data-select-product="{{ $product->id }}"
                                    class="select-product-btn w-full cursor-pointer rounded-full bg-espresso-900 px-5 py-3 text-sm font-semibold text-cream-100 transition hover:bg-leaf-600"
                                >
                                    Pilih Varian Ini
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 04. CARA PAKAI 3 LANGKAH (Mirrors Final Pitch Slide 13) --}}
    <section id="cara-pakai" class="border-y border-cream-100/10 bg-wood-950/45 py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="eyebrow-kicker">04 &middot; Cara Pakai</p>
                <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50 sm:text-4xl">
                    3 Langkah Mudah Merawat Tanaman
                </h2>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($howToUse as $step)
                    <div class="card-cream p-8">
                        <div class="flex items-baseline gap-2">
                            <span class="font-serif text-4xl font-bold text-espresso-500/60">{{ $step['number'] }}.</span>
                            <h3 class="font-serif text-2xl font-bold text-espresso-900">{{ $step['title'] }}</h3>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-espresso-700">
                            {{ $step['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 05. PERBANDINGAN: KOPISUBUR VS PUPUK PABRIK (Mirrors Final Pitch Slide 14) --}}
    <section id="perbandingan" class="py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="eyebrow-kicker">05 &middot; Perbandingan Produk</p>
                <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50 sm:text-4xl">
                    KopiSubur vs Pupuk Pabrik
                </h2>
            </div>

            <div class="mt-8 overflow-hidden rounded-3xl border border-cream-100/20 shadow-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px] border-collapse text-left text-sm">
                        <thead>
                            <tr class="bg-cream-50 text-espresso-900">
                                <th class="border-b border-espresso-900/15 px-6 py-4 font-bold">Aspek</th>
                                <th class="border-b border-l border-espresso-900/15 bg-leaf-100 px-6 py-4 font-bold text-leaf-600">
                                    KopiSubur (Organik)
                                </th>
                                <th class="border-b border-l border-espresso-900/15 px-6 py-4 font-bold text-espresso-700">
                                    Pupuk Pabrik
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($comparisons as $index => $row)
                                <tr class="{{ $index % 2 === 0 ? 'bg-cream-200' : 'bg-cream-50' }} text-espresso-900">
                                    <td class="border-b border-espresso-900/10 px-6 py-4 font-bold">{{ $row['aspect'] }}</td>
                                    <td class="border-b border-l border-espresso-900/10 px-6 py-4 font-semibold text-espresso-900">
                                        {{ $row['kopisubur'] }}
                                    </td>
                                    <td class="border-b border-l border-espresso-900/10 px-6 py-4 text-espresso-700">
                                        {{ $row['factory'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- 06. DAMPAK LINGKUNGAN (Mirrors Final Pitch Slide 22 & Design Thinking Poster) --}}
    <section class="border-y border-cream-100/10 bg-canvas-grid py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="eyebrow-kicker">06 &middot; Nilai Ramah Lingkungan</p>
                    <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50 sm:text-4xl">
                        Dampak Nyata untuk Lingkungan
                    </h2>
                </div>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-latte-300 transition hover:text-cream-50">
                    Lihat Design Thinking &amp; Lean Canvas Lengkap
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($impacts as $impact)
                    <div class="card-espresso p-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-leaf-600/25 text-leaf-100">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 font-serif text-lg font-bold text-cream-50">{{ $impact['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-cream-200/75">{{ $impact['detail'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 07. FORM PEMESANAN & MITRA (Real Laravel Form -> SQLite DB) --}}
    <section id="pesan" class="py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <p class="eyebrow-kicker">07 &middot; Pesan &amp; Kemitraan</p>
                    <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50 sm:text-4xl">
                        Pesan KopiSubur Sekarang
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-cream-200/80 sm:text-base">
                        Tersedia untuk pembelian satuan rumah tangga, kebutuhan komunitas urban farming, layanan isi ulang (refill), maupun kerja sama titip jual toko bunga lokal.
                    </p>

                    <div class="mt-8 space-y-4">
                        <div class="card-espresso p-5">
                            <p class="text-xs font-semibold uppercase tracking-widest text-latte-300">Target &amp; Saluran</p>
                            <ul class="mt-2.5 space-y-1.5 text-sm text-cream-200/85">
                                <li>&bull; Penjualan langsung sekitar kampus &amp; komplek perumahan</li>
                                <li>&bull; Pemesanan via Web, WhatsApp, Instagram &amp; TikTok</li>
                                <li>&bull; Titip jual toko bunga &amp; komunitas urban farming</li>
                            </ul>
                        </div>

                        <div class="card-espresso p-5">
                            <p class="text-xs font-semibold uppercase tracking-widest text-latte-300">Punya Kedai Kopi?</p>
                            <p class="mt-1.5 text-sm text-cream-200/80">
                                Ingin menyalurkan ampas kopi harian agar tidak berakhir di TPA? Tulis di kolom catatan, tim COO kami siap berkolaborasi.
                            </p>
                        </div>

                        <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-latte-300 hover:underline">
                            Lihat Daftar Pesanan Masuk &rarr;
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="card-cream p-7 sm:p-9">
                        @if (session('order_success'))
                            @php($receipt = session('order_success'))
                            <div class="mb-6 rounded-2xl border border-leaf-600/30 bg-leaf-100 p-5 text-espresso-900">
                                <p class="text-xs font-bold uppercase tracking-widest text-leaf-600">Pesanan Berhasil Tercatat</p>
                                <h3 class="mt-1 font-serif text-xl font-bold">Terima kasih, {{ $receipt['customer_name'] }}!</h3>
                                <p class="mt-1 text-sm text-espresso-700">
                                    Kode Pesanan: <strong class="text-espresso-900">{{ $receipt['order_code'] }}</strong> &middot;
                                    {{ $receipt['product_name'] }} ({{ $receipt['quantity'] }}x) &middot;
                                    Total <strong class="text-leaf-600">{{ $receipt['total_formatted'] }}</strong>.
                                </p>
                                <div class="mt-3">
                                    <a href="{{ route('orders.index') }}" class="text-xs font-bold text-leaf-600 underline">
                                        Lihat status pesanan di halaman Pesanan &rarr;
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mb-6 rounded-2xl border border-red-300 bg-red-50 p-4 text-sm text-red-800">
                                <p class="font-bold">Mohon periksa kembali data pesanan:</p>
                                <ul class="mt-1 list-disc pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('orders.store') }}" method="POST" class="space-y-5">
                            @csrf

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="customer_name" class="block text-xs font-bold uppercase tracking-wider text-espresso-800">Nama Lengkap</label>
                                    <input
                                        type="text"
                                        id="customer_name"
                                        name="customer_name"
                                        value="{{ old('customer_name') }}"
                                        required
                                        placeholder="Contoh: Ibu Dewi Lestari"
                                        class="mt-1.5 w-full rounded-xl border border-espresso-900/20 bg-cream-50 px-4 py-3 text-sm text-espresso-900 placeholder:text-espresso-500/60 focus:border-leaf-600 focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label for="customer_phone" class="block text-xs font-bold uppercase tracking-wider text-espresso-800">No. WhatsApp</label>
                                    <input
                                        type="text"
                                        id="customer_phone"
                                        name="customer_phone"
                                        value="{{ old('customer_phone') }}"
                                        required
                                        placeholder="08xx-xxxx-xxxx"
                                        class="mt-1.5 w-full rounded-xl border border-espresso-900/20 bg-cream-50 px-4 py-3 text-sm text-espresso-900 placeholder:text-espresso-500/60 focus:border-leaf-600 focus:outline-none"
                                    >
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-3">
                                <div class="sm:col-span-2">
                                    <label for="product_id" class="block text-xs font-bold uppercase tracking-wider text-espresso-800">Varian Produk</label>
                                    <select
                                        id="product_id"
                                        name="product_id"
                                        required
                                        class="mt-1.5 w-full rounded-xl border border-espresso-900/20 bg-cream-50 px-4 py-3 text-sm text-espresso-900 focus:border-leaf-600 focus:outline-none"
                                    >
                                        @foreach ($products as $product)
                                            <option
                                                value="{{ $product->id }}"
                                                data-price="{{ $product->price }}"
                                                @selected(old('product_id') == $product->id)
                                            >
                                                {{ $product->name }} — {{ $product->formatted_price }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="quantity" class="block text-xs font-bold uppercase tracking-wider text-espresso-800">Jumlah</label>
                                    <input
                                        type="number"
                                        id="quantity"
                                        name="quantity"
                                        min="1"
                                        max="200"
                                        value="{{ old('quantity', 1) }}"
                                        required
                                        class="mt-1.5 w-full rounded-xl border border-espresso-900/20 bg-cream-50 px-4 py-3 text-sm text-espresso-900 focus:border-leaf-600 focus:outline-none"
                                    >
                                </div>
                            </div>

                            <div>
                                <label for="customer_type" class="block text-xs font-bold uppercase tracking-wider text-espresso-800">Kategori Pembeli</label>
                                <select
                                    id="customer_type"
                                    name="customer_type"
                                    class="mt-1.5 w-full rounded-xl border border-espresso-900/20 bg-cream-50 px-4 py-3 text-sm text-espresso-900 focus:border-leaf-600 focus:outline-none"
                                >
                                    @foreach (['Rumah Tangga / Penghobi', 'Mahasiswa / Kampus', 'Komunitas Urban Farming', 'Toko Bunga / Mitra Titip Jual'] as $type)
                                        <option value="{{ $type }}" @selected(old('customer_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="delivery_address" class="block text-xs font-bold uppercase tracking-wider text-espresso-800">Alamat Pengiriman / Titik COD</label>
                                <textarea
                                    id="delivery_address"
                                    name="delivery_address"
                                    rows="2"
                                    required
                                    placeholder="Tuliskan alamat lengkap atau lokasi COD sekitar UPJ / Bintaro"
                                    class="mt-1.5 w-full rounded-xl border border-espresso-900/20 bg-cream-50 px-4 py-3 text-sm text-espresso-900 placeholder:text-espresso-500/60 focus:border-leaf-600 focus:outline-none"
                                >{{ old('delivery_address') }}</textarea>
                            </div>

                            <div>
                                <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-espresso-800">Catatan (Opsional)</label>
                                <input
                                    type="text"
                                    id="notes"
                                    name="notes"
                                    value="{{ old('notes') }}"
                                    placeholder="Misal: untuk tanaman hias indoor / kerja sama titip jual"
                                    class="mt-1.5 w-full rounded-xl border border-espresso-900/20 bg-cream-50 px-4 py-3 text-sm text-espresso-900 placeholder:text-espresso-500/60 focus:border-leaf-600 focus:outline-none"
                                >
                            </div>

                            <div class="flex flex-col items-start justify-between gap-4 rounded-2xl bg-cream-200/80 px-5 py-4 sm:flex-row sm:items-center">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-espresso-700">Estimasi Total Pembayaran</p>
                                    <p id="order-total-preview" class="font-serif text-2xl font-bold text-espresso-900">Rp 15.000</p>
                                </div>
                                <button
                                    type="submit"
                                    class="w-full cursor-pointer rounded-full bg-espresso-900 px-7 py-3.5 text-sm font-bold text-cream-100 shadow-md transition hover:bg-leaf-600 sm:w-auto"
                                >
                                    Kirim Pesanan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const productSelect = document.getElementById('product_id');
        const qtyInput = document.getElementById('quantity');
        const totalEl = document.getElementById('order-total-preview');

        function updateTotal() {
            if (!productSelect || !qtyInput || !totalEl) return;
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const price = parseInt(selectedOption?.dataset?.price || '15000', 10);
            const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
            const total = price * qty;
            totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        productSelect?.addEventListener('change', updateTotal);
        qtyInput?.addEventListener('input', updateTotal);
        updateTotal();

        document.querySelectorAll('.select-product-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const productId = btn.getAttribute('data-select-product');
                if (productSelect && productId) {
                    productSelect.value = productId;
                    updateTotal();
                }
                document.getElementById('pesan')?.scrollIntoView({ behavior: 'smooth' });
            });
        });
    })();
</script>
@endpush
