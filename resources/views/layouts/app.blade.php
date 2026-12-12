<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KopiSubur — Pupuk Organik Cair Siap Semprot dari Ampas Kopi')</title>
    <meta name="description" content="KopiSubur adalah pupuk organik cair siap semprot hasil fermentasi ampas kopi, air cucian beras, dan EM4. Praktis, tidak bau, higienis, dan ramah lingkungan.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;1,600;1,700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-coffee-wood min-h-screen text-cream-100 antialiased selection:bg-latte-400 selection:text-wood-950">
    {{-- Sticky Navigation --}}
    <header class="sticky top-0 z-50 border-b border-cream-100/10 bg-wood-950/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                {{-- Bespoke KopiSubur Logo Mark (2 coffee beans + green sprout matching bottle label) --}}
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cream-100 shadow-sm transition-transform group-hover:scale-105">
                    <svg class="h-7 w-7" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M20 18C20 12.5 23.2 8.2 28.5 7.2C27.5 12.6 24.3 16.5 20 18Z" fill="#5D7B44"/>
                        <path d="M20 18C18.8 14 15.8 11.4 11.8 11C12.7 14.9 15.6 17.5 20 18Z" fill="#77965B"/>
                        <path d="M20 18V23" stroke="#4D6638" stroke-width="1.8" stroke-linecap="round"/>
                        <ellipse cx="14.2" cy="25.5" rx="5.2" ry="7" transform="rotate(-24 14.2 25.5)" fill="#593B28"/>
                        <path d="M12.2 19.6C13.8 23.2 14.4 26.8 16.2 31.2" stroke="#F6F1E7" stroke-width="1.4" stroke-linecap="round"/>
                        <ellipse cx="25.8" cy="25.5" rx="5.2" ry="7" transform="rotate(24 25.8 25.5)" fill="#432B1C"/>
                        <path d="M27.8 19.6C26.2 23.2 25.6 26.8 23.8 31.2" stroke="#F6F1E7" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                </span>
                <div class="leading-tight">
                    <div class="flex items-baseline gap-0.5 text-xl tracking-tight text-cream-50">
                        <span class="font-serif font-bold tracking-wide">KOPI</span>
                        <span class="script-accent text-2xl font-semibold text-latte-300">Subur</span>
                    </div>
                    <p class="text-[10px] tracking-[0.2em] uppercase text-cream-200/70">Pupuk Organik Cair</p>
                </div>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-cream-200/85 md:flex">
                <a href="{{ route('home') }}" class="transition hover:text-latte-300 {{ request()->routeIs('home') ? 'text-latte-300 font-semibold' : '' }}">Beranda</a>
                <a href="{{ route('home') }}#produk" class="transition hover:text-latte-300">Produk</a>
                <a href="{{ route('home') }}#cara-pakai" class="transition hover:text-latte-300">Cara Pakai</a>
                <a href="{{ route('about') }}" class="transition hover:text-latte-300 {{ request()->routeIs('about') ? 'text-latte-300 font-semibold' : '' }}">Riset &amp; Lean Canvas</a>
                <a href="{{ route('orders.index') }}" class="transition hover:text-latte-300 {{ request()->routeIs('orders.*') ? 'text-latte-300 font-semibold' : '' }}">Pesanan</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}#pesan" class="hidden rounded-full bg-cream-100 px-5 py-2.5 text-sm font-semibold text-espresso-900 shadow-sm transition hover:bg-latte-300 sm:inline-flex">
                    Pesan Sekarang
                </a>
                <button
                    type="button"
                    id="mobile-menu-btn"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-cream-100/20 text-cream-100 md:hidden"
                    aria-label="Buka menu navigasi"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Nav Drawer --}}
        <div id="mobile-menu" class="hidden border-t border-cream-100/10 bg-wood-950 px-4 py-4 md:hidden">
            <div class="flex flex-col gap-3 text-sm font-medium text-cream-100">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 hover:bg-wood-800">Beranda</a>
                <a href="{{ route('home') }}#produk" class="rounded-lg px-3 py-2 hover:bg-wood-800">Produk</a>
                <a href="{{ route('home') }}#cara-pakai" class="rounded-lg px-3 py-2 hover:bg-wood-800">Cara Pakai</a>
                <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 hover:bg-wood-800">Riset &amp; Lean Canvas</a>
                <a href="{{ route('orders.index') }}" class="rounded-lg px-3 py-2 hover:bg-wood-800">Pesanan</a>
                <a href="{{ route('home') }}#pesan" class="mt-1 rounded-full bg-cream-100 px-4 py-2.5 text-center font-semibold text-espresso-900">Pesan Sekarang</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-20 border-t border-cream-100/12 bg-wood-950/90">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-3">
                <div>
                    <div class="flex items-baseline gap-1 text-2xl text-cream-50">
                        <span class="font-serif font-bold tracking-wide">KOPI</span>
                        <span class="script-accent text-3xl text-latte-300">Subur</span>
                    </div>
                    <p class="mt-3 text-sm italic text-latte-300">
                        &ldquo;Dari Ampas Kopi, Tanaman Jadi Subur.&rdquo;
                    </p>
                    <p class="mt-2 text-sm leading-relaxed text-cream-200/75">
                        Pupuk organik cair siap semprot hasil fermentasi ampas kopi, air cucian beras, dan EM4. Praktis, higienis, tidak bau, dan ramah lingkungan.
                    </p>
                </div>

                <div>
                    <h3 class="eyebrow-kicker">Navigasi</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-cream-200/80">
                        <li><a href="{{ route('home') }}" class="transition hover:text-latte-300">Beranda Produk</a></li>
                        <li><a href="{{ route('home') }}#produk" class="transition hover:text-latte-300">Katalog &amp; Harga</a></li>
                        <li><a href="{{ route('home') }}#perbandingan" class="transition hover:text-latte-300">KopiSubur vs Pupuk Pabrik</a></li>
                        <li><a href="{{ route('about') }}" class="transition hover:text-latte-300">Design Thinking &amp; Lean Canvas</a></li>
                        <li><a href="{{ route('orders.index') }}" class="transition hover:text-latte-300">Daftar Pesanan Masuk</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="eyebrow-kicker">Kelompok 9 · UPJ 2026</h3>
                    <p class="mt-4 text-sm leading-relaxed text-cream-200/80">
                        Proyek Wawasan Kewirausahaan · Prodi Sistem Informasi B+<br>
                        Universitas Pembangunan Jaya
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2 text-xs text-cream-200/85">
                        <span class="rounded-full border border-cream-100/20 px-3 py-1">Instagram &amp; TikTok</span>
                        <span class="rounded-full border border-cream-100/20 px-3 py-1">WhatsApp Order</span>
                        <span class="rounded-full border border-cream-100/20 px-3 py-1">Titip Jual Toko Bunga</span>
                    </div>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-cream-100/10 pt-6 text-xs text-cream-200/60 sm:flex-row">
                <p>&copy; 2026 KopiSubur — Coffee Waste to Green Innovation.</p>
                <p>Dibangun dengan Laravel · Anggias Jonathan, Luviana Kallisha, Amanda Salsabila</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
