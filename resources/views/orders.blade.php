@extends('layouts.app')

@section('title', 'Daftar Pesanan Masuk — KopiSubur')

@section('content')
    <section class="py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="eyebrow-kicker">KopiSubur &middot; Manajemen Penjualan</p>
                    <h1 class="mt-2 font-serif text-3xl font-bold text-cream-50 sm:text-4xl">
                        Ringkasan &amp; Pesanan Masuk
                    </h1>
                    <p class="mt-2 text-sm text-cream-200/80">
                        Pantau pesanan pelanggan, estimasi omzet, dan proyeksi keuntungan bersih per batch produksi.
                    </p>
                </div>
                <a href="{{ route('home') }}#pesan" class="inline-flex items-center justify-center rounded-full bg-cream-100 px-6 py-3 text-sm font-bold text-espresso-900 transition hover:bg-latte-300">
                    + Buat Pesanan Baru
                </a>
            </div>

            {{-- Summary KPI Cards --}}
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="card-cream p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-espresso-500">Total Pesanan</p>
                    <p class="mt-2 font-serif text-3xl font-bold text-espresso-900">{{ $totalOrders }}</p>
                    <p class="mt-1 text-xs text-espresso-700">Transaksi tercatat di database</p>
                </div>
                <div class="card-cream p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-espresso-500">Total Botol / Refill</p>
                    <p class="mt-2 font-serif text-3xl font-bold text-espresso-900">{{ $totalBottles }}</p>
                    <p class="mt-1 text-xs text-espresso-700">Unit dipesan pelanggan &amp; mitra</p>
                </div>
                <div class="card-cream p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-espresso-500">Total Pendapatan</p>
                    <p class="mt-2 font-serif text-3xl font-bold text-espresso-900">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-espresso-700">Akumulasi seluruh pesanan</p>
                </div>
                <div class="card-cream p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-espresso-500">Estimasi Laba Bersih</p>
                    <p class="mt-2 font-serif text-3xl font-bold text-leaf-600">
                        Rp {{ number_format($totalProfit, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-espresso-700">Setelah biaya produksi per botol</p>
                </div>
            </div>

            @if (session('status_updated'))
                <div class="mt-6 rounded-2xl border border-leaf-500/40 bg-leaf-600/20 px-5 py-3.5 text-sm font-medium text-leaf-100">
                    {{ session('status_updated') }}
                </div>
            @endif

            {{-- Status Filters --}}
            <div class="mt-8 flex flex-wrap items-center gap-2.5">
                @foreach (['semua' => 'Semua Pesanan', 'baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $key => $label)
                    <a
                        href="{{ route('orders.index', ['status' => $key]) }}"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $statusFilter === $key ? 'bg-cream-100 text-espresso-900' : 'border border-cream-100/20 text-cream-200 hover:border-latte-300' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            {{-- Orders Table --}}
            <div class="card-cream mt-6 overflow-hidden">
                @if ($orders->isEmpty())
                    <div class="p-10 text-center text-sm text-espresso-700">
                        Belum ada pesanan pada kategori status ini.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[780px] border-collapse text-left text-sm">
                            <thead>
                                <tr class="border-b border-espresso-900/15 bg-cream-200/70 text-xs uppercase tracking-wider text-espresso-700">
                                    <th class="px-5 py-4">Kode &amp; Pembeli</th>
                                    <th class="px-5 py-4">Produk</th>
                                    <th class="px-5 py-4">Alamat &amp; Catatan</th>
                                    <th class="px-5 py-4">Total</th>
                                    <th class="px-5 py-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-espresso-900/10">
                                @foreach ($orders as $order)
                                    <tr class="hover:bg-cream-50/70">
                                        <td class="px-5 py-4 align-top">
                                            <p class="text-xs font-bold text-espresso-500">{{ $order->order_code }}</p>
                                            <p class="mt-0.5 font-bold text-espresso-900">{{ $order->customer_name }}</p>
                                            <p class="text-xs text-espresso-700">{{ $order->customer_phone }}</p>
                                            <span class="mt-1.5 inline-block rounded-full bg-cream-200 px-2.5 py-0.5 text-[11px] font-medium text-espresso-800">
                                                {{ $order->customer_type }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 align-top">
                                            <p class="font-semibold text-espresso-900">{{ $order->product?->name ?? '-' }}</p>
                                            <p class="mt-0.5 text-xs text-espresso-700">
                                                {{ $order->quantity }} &times; Rp {{ number_format($order->unit_price, 0, ',', '.') }}
                                            </p>
                                        </td>
                                        <td class="max-w-xs px-5 py-4 align-top">
                                            <p class="text-xs leading-relaxed text-espresso-800">{{ $order->delivery_address }}</p>
                                            @if ($order->notes)
                                                <p class="mt-1 text-xs italic text-espresso-500">&ldquo;{{ $order->notes }}&rdquo;</p>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 align-top font-serif text-base font-bold text-leaf-600">
                                            {{ $order->formatted_total }}
                                        </td>
                                        <td class="px-5 py-4 align-top">
                                            <form action="{{ route('orders.status', $order) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="current_filter" value="{{ $statusFilter }}">
                                                <select
                                                    name="status"
                                                    onchange="this.form.submit()"
                                                    class="rounded-lg border border-espresso-900/20 bg-cream-50 px-2.5 py-1.5 text-xs font-semibold text-espresso-900 focus:border-leaf-600 focus:outline-none"
                                                >
                                                    <option value="baru" @selected($order->status === 'baru')>Baru</option>
                                                    <option value="diproses" @selected($order->status === 'diproses')>Diproses</option>
                                                    <option value="selesai" @selected($order->status === 'selesai')>Selesai</option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
