@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title.' — Rifda Florist' : 'Rifda Florist — Toko Bunga Segar & Buket Artisan' }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=playfair-display:500,600,700|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#FAF7F2] text-stone-900 min-h-screen flex flex-col">
        <header x-data="{ open: false }" class="sticky top-0 z-40 bg-[#FAF7F2]/90 backdrop-blur-md border-b border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <x-application-logo class="h-10 w-10 text-emerald-900 transition-transform duration-300 group-hover:scale-105" />
                        <div class="leading-tight">
                            <span class="block font-serif text-xl font-bold tracking-tight text-emerald-950">Rifda Florist</span>
                            <span class="block text-[11px] uppercase tracking-[0.18em] text-stone-500">Artisan Flower Shop</span>
                        </div>
                    </a>

                    <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-emerald-900 font-semibold' : 'text-stone-600 hover:text-emerald-900' }} transition">
                            Beranda
                        </a>
                        <a href="{{ route('shop.catalog') }}" class="{{ request()->routeIs('shop.catalog', 'shop.show') ? 'text-emerald-900 font-semibold' : 'text-stone-600 hover:text-emerald-900' }} transition">
                            Katalog Bunga
                        </a>
                        <a href="{{ route('home') }}#keunggulan" class="text-stone-600 hover:text-emerald-900 transition">
                            Keunggulan
                        </a>
                    </nav>

                    <div class="hidden md:flex items-center gap-3">
                        <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-800 hover:border-emerald-800 hover:text-emerald-900 transition">
                            <svg class="h-4 w-4 text-emerald-900" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                            </svg>
                            <span>Keranjang</span>
                            @if (($cartCount ?? 0) > 0)
                                <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-rose-600 text-[11px] font-bold text-white">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>

                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-full bg-emerald-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 transition">
                                {{ Auth::user()->isAdmin() ? 'Panel Toko' : 'Dashboard' }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-stone-700 hover:text-emerald-900 transition">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center rounded-full bg-emerald-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 transition">
                                Daftar
                            </a>
                        @endauth
                    </div>

                    <div class="flex items-center gap-2 md:hidden">
                        <a href="{{ route('cart.index') }}" class="relative inline-flex items-center rounded-full border border-stone-300 bg-white p-2.5 text-stone-800" aria-label="Keranjang">
                            <svg class="h-5 w-5 text-emerald-900" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                            </svg>
                            @if (($cartCount ?? 0) > 0)
                                <span class="absolute -top-1 -right-1 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-[10px] font-bold text-white">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>

                        <button @click="open = !open" type="button" class="inline-flex items-center justify-center rounded-xl p-2 text-stone-700 hover:bg-stone-200/60" aria-label="Menu">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': !open}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div x-show="open" x-transition class="md:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-2">
                <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-stone-800 hover:bg-stone-100">Beranda</a>
                <a href="{{ route('shop.catalog') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-stone-800 hover:bg-stone-100">Katalog Bunga</a>
                <a href="{{ route('cart.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-stone-800 hover:bg-stone-100">Keranjang ({{ $cartCount ?? 0 }})</a>
                <div class="pt-2 border-t border-stone-100 flex gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="flex-1 text-center rounded-full bg-emerald-900 px-4 py-2.5 text-sm font-semibold text-white">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="flex-1 text-center rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700">Masuk</a>
                        <a href="{{ route('register') }}" class="flex-1 text-center rounded-full bg-emerald-900 px-4 py-2 text-sm font-semibold text-white">Daftar</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="bg-emerald-950 text-stone-300 mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <div>
                        <div class="flex items-center gap-3 text-white mb-4">
                            <x-application-logo class="h-9 w-9 text-emerald-200" />
                            <span class="font-serif text-xl font-bold">Rifda Florist</span>
                        </div>
                        <p class="text-sm text-stone-400 leading-relaxed max-w-sm">
                            Studio rangkaian bunga segar dan hadiah floral penuh makna untuk merayakan setiap momen istimewa Anda.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Navigasi</h3>
                        <ul class="space-y-2.5 text-sm">
                            <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                            <li><a href="{{ route('shop.catalog') }}" class="hover:text-white transition">Semua Koleksi Bunga</a></li>
                            <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Keranjang Belanja</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk / Daftar Pelanggan</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Layanan Toko</h3>
                        <ul class="space-y-2.5 text-sm text-stone-400">
                            <li>Buka Setiap Hari: 08.00 – 20.00 WIB</li>
                            <li>Pengiriman Same-Day Area Kota</li>
                            <li>Gratis Kartu Ucapan Eksklusif</li>
                            <li>Rangkaian Custom untuk Acara Spesial</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-10 pt-8 border-t border-emerald-900 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-400">
                    <p>&copy; {{ date('Y') }} Rifda Florist. Dirangkai dengan sepenuh hati.</p>
                    <p>Bunga Segar • Pengiriman Aman • Pembayaran Mudah</p>
                </div>
            </div>
        </footer>
    </body>
</html>
