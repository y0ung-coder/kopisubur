@extends('layouts.app')

@section('title', 'Riset, Design Thinking & Lean Canvas — KopiSubur')

@section('content')
    {{-- Page Header --}}
    <section class="border-b border-cream-100/10 py-14 sm:py-18">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <p class="eyebrow-kicker">KopiSubur &middot; Kelompok 9 &middot; Prodi Sistem Informasi B+</p>
            <h1 class="mt-3 font-serif text-4xl font-bold text-cream-50 sm:text-5xl">
                Riset, Design Thinking &amp; Lean Canvas
            </h1>
            <p class="mt-4 max-w-2xl text-sm leading-relaxed text-cream-200/80 sm:text-base">
                Rangkuman lengkap pengembangan produk <strong class="text-cream-50">KopiSubur</strong> untuk mata kuliah Wawasan Kewirausahaan, Universitas Pembangunan Jaya (2026) — Dosen Pengampu: Ayuningtyas Sujono Putri, S.Psi., M.Psi., Psikolog.
            </p>
        </div>
    </section>

    {{-- 5 TAHAP DESIGN THINKING (Mirrors Final Pitch Slides 18-20 & Design Thinking Poster) --}}
    <section class="py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div>
                <p class="eyebrow-kicker">01 &middot; Proses Dari Ide Menjadi Solusi</p>
                <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50 sm:text-4xl">
                    5 Tahap Design Thinking
                </h2>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($designThinking as $index => $item)
                    <article class="card-cream flex flex-col justify-between p-7">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="rounded-full bg-espresso-900 px-3 py-1 text-xs font-bold text-latte-300">
                                    0{{ $index + 1 }} &middot; {{ $item['stage'] }}
                                </span>
                                <span class="text-xs font-semibold text-espresso-500">{{ $item['subtitle'] }}</span>
                            </div>
                            <p class="mt-4 text-sm leading-relaxed text-espresso-700">
                                {{ $item['summary'] }}
                            </p>
                        </div>
                        <div class="mt-5 rounded-xl bg-cream-200/80 px-4 py-3 text-xs font-semibold text-espresso-900">
                            {{ $item['highlight'] }}
                        </div>
                    </article>
                @endforeach

                {{-- Flow Summary Card from Design Thinking Poster --}}
                <article class="card-espresso flex flex-col justify-center p-7">
                    <p class="eyebrow-kicker">Alur Transformasi</p>
                    <h3 class="mt-2 font-serif text-2xl font-bold text-cream-50">Dari Limbah Jadi Subur</h3>
                    <div class="mt-5 space-y-2.5 text-sm font-medium text-cream-100">
                        <div class="rounded-xl border border-cream-100/15 bg-wood-950/60 px-4 py-2.5">1. Ampas Kopi + Air Beras</div>
                        <div class="rounded-xl border border-cream-100/15 bg-wood-950/60 px-4 py-2.5">2. Fermentasi EM4 (7–14 Hari)</div>
                        <div class="rounded-xl border border-cream-100/15 bg-wood-950/60 px-4 py-2.5">3. Pupuk Cair KopiSubur</div>
                        <div class="rounded-xl border border-leaf-500/40 bg-leaf-600/25 px-4 py-2.5 text-leaf-100">4. Tanaman Hias &amp; Sayur Subur</div>
                    </div>
                </article>
            </div>

            {{-- Rencana Pengujian 5 Aspek (Mirrors Final Pitch Slide 21) --}}
            <div class="mt-14">
                <h3 class="font-serif text-2xl font-bold text-cream-50">Rencana Pengujian Produk (Test)</h3>
                <div class="mt-5 overflow-hidden rounded-3xl border border-cream-100/20 shadow-xl">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[600px] border-collapse text-left text-sm">
                            <thead>
                                <tr class="bg-cream-50 text-espresso-900">
                                    <th class="border-b border-espresso-900/15 px-6 py-4 font-bold">Aspek</th>
                                    <th class="border-b border-l border-espresso-900/15 px-6 py-4 font-bold">Cara Pengujian</th>
                                    <th class="border-b border-l border-espresso-900/15 px-6 py-4 font-bold">Indikator Berhasil</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($testPlans as $index => $plan)
                                    <tr class="{{ $index % 2 === 0 ? 'bg-cream-200' : 'bg-cream-50' }} text-espresso-900">
                                        <td class="border-b border-espresso-900/10 px-6 py-3.5 font-bold">{{ $plan['aspect'] }}</td>
                                        <td class="border-b border-l border-espresso-900/10 px-6 py-3.5 text-espresso-700">{{ $plan['method'] }}</td>
                                        <td class="border-b border-l border-espresso-900/10 px-6 py-3.5 font-semibold text-leaf-600">{{ $plan['indicator'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- LEAN CANVAS 9 ELEMEN (Mirrors Lean Canvas-KopiSubur.pdf dark architectural bento layout) --}}
    <section class="border-y border-cream-100/10 bg-canvas-grid py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="eyebrow-kicker">02 &middot; Model Bisnis Satu Halaman</p>
                    <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50 sm:text-4xl">
                        Lean Canvas KopiSubur
                    </h2>
                </div>
                <span class="text-xs text-latte-300">Design by Kelompok 9 SIF B+ &middot; 2026</span>
            </div>

            <div class="mt-10 grid gap-5 lg:grid-cols-12">
                {{-- Brand Pillar Left Column (Matches Lean Canvas PDF left card) --}}
                <div class="card-espresso flex flex-col items-center justify-between p-7 text-center lg:col-span-3">
                    <div>
                        <p class="font-serif text-4xl font-bold leading-none text-cream-50">Kopi</p>
                        <p class="script-accent text-5xl leading-none text-latte-300">Subur</p>
                    </div>
                    <img
                        src="{{ asset('images/kopisubur-bottle.jpg') }}"
                        alt="KopiSubur Bottle"
                        class="my-6 aspect-[3/4] w-40 rounded-2xl border border-cream-100/15 object-cover shadow-lg"
                    >
                    <div class="text-xs text-cream-200/75">
                        <p class="font-semibold text-cream-100">Kelompok 9 SIF B+</p>
                        <p class="mt-0.5">Universitas Pembangunan Jaya</p>
                    </div>
                </div>

                {{-- 8 Canvas Cards Grid --}}
                <div class="grid gap-4 sm:grid-cols-2 lg:col-span-9 lg:grid-cols-3">
                    <div class="card-espresso p-5">
                        <h3 class="border-b border-cream-100/15 pb-2 font-serif text-lg font-bold text-latte-300">Problem</h3>
                        <p class="mt-3 text-xs leading-relaxed text-cream-200/85">{{ $leanCanvas['problem'] }}</p>
                    </div>
                    <div class="card-espresso p-5">
                        <h3 class="border-b border-cream-100/15 pb-2 font-serif text-lg font-bold text-latte-300">Solution</h3>
                        <p class="mt-3 text-xs leading-relaxed text-cream-200/85">{{ $leanCanvas['solution'] }}</p>
                    </div>
                    <div class="card-espresso p-5">
                        <h3 class="border-b border-cream-100/15 pb-2 font-serif text-lg font-bold text-latte-300">Unfair Advantage</h3>
                        <p class="mt-3 text-xs leading-relaxed text-cream-200/85">{{ $leanCanvas['unfair_advantage'] }}</p>
                    </div>
                    <div class="card-espresso p-5">
                        <h3 class="border-b border-cream-100/15 pb-2 font-serif text-lg font-bold text-latte-300">Customer Segments</h3>
                        <p class="mt-3 text-xs leading-relaxed text-cream-200/85">{{ $leanCanvas['customer_segments'] }}</p>
                    </div>
                    <div class="card-espresso p-5">
                        <h3 class="border-b border-cream-100/15 pb-2 font-serif text-lg font-bold text-latte-300">Key Metrics</h3>
                        <p class="mt-3 text-xs leading-relaxed text-cream-200/85">{{ $leanCanvas['key_metrics'] }}</p>
                    </div>
                    <div class="card-espresso p-5">
                        <h3 class="border-b border-cream-100/15 pb-2 font-serif text-lg font-bold text-latte-300">Cost Structure</h3>
                        <p class="mt-3 text-xs leading-relaxed text-cream-200/85">{{ $leanCanvas['cost_structure'] }}</p>
                    </div>
                    <div class="card-espresso p-5 sm:col-span-1 lg:col-span-2">
                        <h3 class="border-b border-cream-100/15 pb-2 font-serif text-lg font-bold text-latte-300">Channels</h3>
                        <p class="mt-3 text-xs leading-relaxed text-cream-200/85">{{ $leanCanvas['channels'] }}</p>
                    </div>
                    <div class="card-espresso p-5">
                        <h3 class="border-b border-cream-100/15 pb-2 font-serif text-lg font-bold text-latte-300">Revenue Streams</h3>
                        <p class="mt-3 text-xs leading-relaxed text-cream-200/85">{{ $leanCanvas['revenue_streams'] }}</p>
                    </div>

                    {{-- Full-width Value Proposition Bar (Matches bottom bar of Lean Canvas PDF) --}}
                    <div class="card-cream p-5 sm:col-span-2 lg:col-span-3">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <h3 class="font-serif text-lg font-bold text-espresso-900">Unique Value Proposition</h3>
                            <p class="max-w-2xl text-sm font-medium text-espresso-700">{{ $leanCanvas['uvp'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BIAYA, MARGIN & PROYEKSI (From Proposal Bab 4) --}}
    <section class="py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <p class="eyebrow-kicker">03 &middot; Biaya &amp; Pendapatan</p>
                    <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50">
                        Struktur Biaya Efisien
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-cream-200/80">
                        Karena bahan baku utama (ampas kopi &amp; air cucian beras) diperoleh gratis, modal awal untuk 10 botol hanya <strong class="text-cream-50">Rp 90.000</strong> dan balik modal pada penjualan botol ke-6.
                    </p>

                    <div class="mt-6 grid grid-cols-2 gap-4">
                        <div class="card-cream p-5">
                            <p class="text-xs font-semibold text-espresso-500">Biaya Produksi / Botol</p>
                            <p class="mt-1 font-serif text-2xl font-bold text-espresso-900">Rp 9.000</p>
                            <p class="mt-1 text-[11px] text-espresso-700">Botol Rp 5rb + Label Rp 1,5rb + EM4 Rp 2,5rb</p>
                        </div>
                        <div class="card-cream p-5">
                            <p class="text-xs font-semibold text-espresso-500">Keuntungan / Botol</p>
                            <p class="mt-1 font-serif text-2xl font-bold text-leaf-600">Rp 6.000</p>
                            <p class="mt-1 text-[11px] text-espresso-700">Margin ~40% &middot; BEP 6 botol</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="card-cream p-7">
                        <h3 class="font-serif text-xl font-bold text-espresso-900">Proyeksi Penjualan per Bulan (Varian 250 ml)</h3>
                        <div class="mt-5 overflow-x-auto">
                            <table class="w-full border-collapse text-left text-sm">
                                <thead>
                                    <tr class="border-b border-espresso-900/15 text-xs uppercase tracking-wider text-espresso-500">
                                        <th class="py-3 pr-4">Target Penjualan</th>
                                        <th class="px-4 py-3">Pendapatan</th>
                                        <th class="px-4 py-3">Biaya Produksi</th>
                                        <th class="py-3 pl-4 text-right">Keuntungan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($projections as $proj)
                                        <tr class="border-b border-espresso-900/10 last:border-0">
                                            <td class="py-3.5 pr-4 font-bold text-espresso-900">{{ $proj['target'] }}</td>
                                            <td class="px-4 py-3.5 text-espresso-700">{{ $proj['revenue'] }}</td>
                                            <td class="px-4 py-3.5 text-espresso-700">{{ $proj['cost'] }}</td>
                                            <td class="py-3.5 pl-4 text-right font-bold text-leaf-600">{{ $proj['profit'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- LANGKAH SELANJUTNYA (Mirrors Final Pitch Slide 24) & TIM KELOMPOK 9 (Slide 2 + Proposal Bab 3) --}}
    <section class="border-t border-cream-100/10 bg-wood-950/45 py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <p class="eyebrow-kicker">04 &middot; Roadmap Pengembangan</p>
            <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50">Langkah Selanjutnya</h2>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($roadmap as $item)
                    <div class="card-cream p-6">
                        <p class="font-serif text-4xl font-bold text-espresso-500/50">{{ $item['step'] }}</p>
                        <h3 class="mt-3 font-serif text-lg font-bold text-espresso-900">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-espresso-700">{{ $item['detail'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-16">
                <p class="eyebrow-kicker">05 &middot; Tim Pengembang</p>
                <h2 class="mt-2 font-serif text-3xl font-bold text-cream-50">Tim Kelompok 9</h2>

                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($team as $member)
                        <div class="card-cream flex flex-col justify-between p-7">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="rounded-full bg-espresso-900 px-3.5 py-1 text-xs font-bold text-latte-300">
                                        {{ $member['role'] }}
                                    </span>
                                    <span class="text-xs font-medium text-espresso-500">{{ $member['nim'] }}</span>
                                </div>
                                <h3 class="mt-4 font-serif text-2xl font-bold text-espresso-900">{{ $member['name'] }}</h3>
                                <p class="text-xs font-semibold text-leaf-600">{{ $member['role_full'] }}</p>
                                <p class="mt-3 text-sm leading-relaxed text-espresso-700">{{ $member['duties'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
