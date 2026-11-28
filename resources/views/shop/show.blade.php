<x-storefront-layout :title="$flower->name">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-flash-messages />

        <nav class="mb-8 flex flex-wrap items-center gap-2 text-xs font-medium text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-emerald-900">Beranda</a>
            <span>/</span>
            <a href="{{ route('shop.catalog') }}" class="hover:text-emerald-900">Katalog</a>
            @if ($flower->category)
                <span>/</span>
                <a href="{{ route('shop.catalog', ['category' => $flower->category->slug]) }}" class="hover:text-emerald-900">
                    {{ $flower->category->name }}
                </a>
            @endif
            <span>/</span>
            <span class="text-stone-900 font-semibold">{{ $flower->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-[2rem] border border-stone-200 bg-white p-3 shadow-sm">
                    <img
                        src="{{ $flower->imageUrl() }}"
                        alt="{{ $flower->name }}"
                        class="aspect-[4/5] w-full rounded-[1.5rem] object-cover bg-[#F5F1EA]"
                    />
                </div>
            </div>

            <div class="lg:col-span-6 space-y-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5 mb-3">
                        <span class="rounded-full bg-rose-50 border border-rose-200 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-rose-800">
                            {{ $flower->category?->name ?? 'Koleksi Bunga' }}
                        </span>

                        @if ($flower->isAvailable())
                            <span class="rounded-full bg-emerald-50 border border-emerald-200 px-3.5 py-1 text-xs font-semibold text-emerald-800">
                                Stok Tersedia: {{ $flower->stock }}
                            </span>
                        @else
                            <span class="rounded-full bg-stone-200 px-3.5 py-1 text-xs font-semibold text-stone-700">
                                Stok Habis
                            </span>
                        @endif
                    </div>

                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 leading-tight">
                        {{ $flower->name }}
                    </h1>

                    @if ($flower->subtitle)
                        <p class="mt-2 text-base text-stone-600">{{ $flower->subtitle }}</p>
                    @endif
                </div>

                <div class="py-4 border-y border-stone-200">
                    <span class="block text-xs uppercase tracking-wider text-stone-400">Harga Rangkaian</span>
                    <span class="font-serif text-3xl font-bold text-emerald-950">{{ $flower->formattedPrice() }}</span>
                </div>

                <div class="prose prose-stone prose-sm max-w-none text-stone-600 leading-relaxed">
                    <p>{{ $flower->description }}</p>
                </div>

                @if ($flower->isAvailable())
                    <form method="POST" action="{{ route('cart.store', $flower) }}" x-data="{ qty: 1, max: {{ $flower->stock }} }" class="space-y-4 pt-2">
                        @csrf

                        <div>
                            <label for="quantity" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">
                                Jumlah Pesanan
                            </label>

                            <div class="inline-flex items-center rounded-full border border-stone-300 bg-white p-1">
                                <button
                                    type="button"
                                    @click="qty = Math.max(1, qty - 1)"
                                    class="flex h-9 w-9 items-center justify-center rounded-full text-stone-700 hover:bg-stone-100 font-bold"
                                >
                                    -
                                </button>
                                <input
                                    id="quantity"
                                    type="number"
                                    name="quantity"
                                    x-model.number="qty"
                                    min="1"
                                    max="{{ $flower->stock }}"
                                    class="w-14 border-0 text-center text-sm font-bold text-stone-900 focus:ring-0"
                                />
                                <button
                                    type="button"
                                    @click="qty = Math.min(max, qty + 1)"
                                    class="flex h-9 w-9 items-center justify-center rounded-full text-stone-700 hover:bg-stone-100 font-bold"
                                >
                                    +
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 rounded-full bg-emerald-900 px-8 py-3.5 text-sm font-semibold text-white hover:bg-emerald-800 transition shadow-sm">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                                </svg>
                                Tambah ke Keranjang
                            </button>

                            <a href="{{ route('cart.index') }}" class="inline-flex items-center justify-center rounded-full border border-stone-300 bg-white px-6 py-3.5 text-sm font-semibold text-stone-800 hover:border-emerald-900 transition">
                                Lihat Keranjang
                            </a>
                        </div>
                    </form>
                @else
                    <div class="rounded-2xl border border-stone-200 bg-stone-100 px-5 py-4 text-sm text-stone-600">
                        Maaf, rangkaian bunga ini sedang habis. Silakan pilih koleksi lain di katalog kami.
                    </div>
                @endif

                <div class="rounded-2xl border border-stone-200 bg-white p-5 space-y-2.5 text-xs text-stone-600">
                    <div class="flex items-center gap-2.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-700"></span>
                        <span>Termasuk kartu ucapan cetak gratis sesuai pesan Anda saat checkout.</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-700"></span>
                        <span>Bunga dirangkai segar sesaat sebelum jadwal pengiriman.</span>
                    </div>
                </div>
            </div>
        </div>

        @if ($relatedFlowers->isNotEmpty())
            <section class="mt-20 pt-12 border-t border-stone-200">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Rekomendasi Serupa</p>
                        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-emerald-950 mt-1">Koleksi Terkait Lainnya</h2>
                    </div>
                    <a href="{{ route('shop.catalog', ['category' => $flower->category?->slug]) }}" class="text-sm font-semibold text-emerald-900 hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($relatedFlowers as $related)
                        <x-flower-card :flower="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-storefront-layout>
