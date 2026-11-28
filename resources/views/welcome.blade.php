<x-storefront-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <x-flash-messages />
    </div>

    <!-- Hero Section -->
    <section class="relative overflow-hidden pt-4 pb-16 lg:pt-8 lg:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-rose-800">
                        <span class="h-2 w-2 rounded-full bg-rose-600"></span>
                        Bunga Segar Pilihan Setiap Hari
                    </div>

                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-emerald-950 leading-[1.12]">
                        Rangkai Momen Indah dengan <span class="text-rose-700 italic font-semibold">Bunga Segar</span> Pilihan
                    </h1>

                    <p class="text-base sm:text-lg text-stone-600 leading-relaxed max-w-xl">
                        Dari buket mawar romantis, bunga wisuda ceria, hingga rangkaian vas elegan. Setiap tangkai dipilih langsung dan dirangkai oleh florist berpengalaman lengkap dengan kartu ucapan personal.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('shop.catalog') }}" class="inline-flex items-center gap-2 rounded-full bg-emerald-900 px-7 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                            Jelajahi Katalog ({{ $totalCatalogCount }})
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>

                        <a href="#unggulan" class="inline-flex items-center rounded-full border border-stone-300 bg-white px-7 py-3.5 text-sm font-semibold text-stone-800 hover:border-emerald-900 hover:text-emerald-950 transition">
                            Lihat Buket Favorit
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-6 pt-6 border-t border-stone-200/80 max-w-lg">
                        <div>
                            <p class="font-serif text-2xl font-bold text-emerald-950">100%</p>
                            <p class="text-xs text-stone-500">Bunga Segar Pilihan</p>
                        </div>
                        <div>
                            <p class="font-serif text-2xl font-bold text-emerald-950">Gratis</p>
                            <p class="text-xs text-stone-500">Kartu Ucapan Cetak</p>
                        </div>
                        <div>
                            <p class="font-serif text-2xl font-bold text-emerald-950">Same Day</p>
                            <p class="text-xs text-stone-500">Kirim Hari Ini</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative">
                        <div class="overflow-hidden rounded-[2rem] border border-stone-200 bg-white p-2.5 shadow-xl">
                            <img
                                src="{{ asset('images/flowers/hero-florist.jpg') }}"
                                alt="Rangkaian Bunga Segar Rifda Florist"
                                class="aspect-[4/3] w-full rounded-[1.5rem] object-cover"
                            />
                        </div>

                        <div class="mt-4 sm:mt-0 sm:absolute sm:-bottom-5 sm:left-6 rounded-2xl border border-stone-200 bg-white/95 backdrop-blur px-5 py-3.5 shadow-lg flex items-center gap-3.5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-stone-900">Dirangkai Fresh Saat Dipesan</p>
                                <p class="text-[11px] text-stone-500">Garansi kesegaran & pengemasan rapi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Showcase -->
    <section class="py-10 border-y border-stone-200/80 bg-white/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Kategori Rangkaian</p>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-emerald-950 mt-1">Temukan Bunga Sesuai Momen</h2>
                </div>
                <a href="{{ route('shop.catalog') }}" class="text-sm font-semibold text-emerald-900 hover:underline">
                    Semua Kategori &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach ($categories as $category)
                    <a
                        href="{{ route('shop.catalog', ['category' => $category->slug]) }}"
                        class="group rounded-2xl border border-stone-200 bg-white p-5 transition hover:border-emerald-800 hover:shadow-md flex flex-col justify-between gap-3"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-serif text-base font-bold text-stone-900 group-hover:text-emerald-900 transition">
                                    {{ $category->name }}
                                </span>
                                <span class="rounded-full bg-stone-100 px-2.5 py-0.5 text-xs font-semibold text-stone-600 group-hover:bg-emerald-50 group-hover:text-emerald-800">
                                    {{ $category->flowers_count }}
                                </span>
                            </div>
                            @if ($category->description)
                                <p class="mt-2 text-xs text-stone-500 line-clamp-2 leading-relaxed">
                                    {{ $category->description }}
                                </p>
                            @endif
                        </div>
                        <span class="text-xs font-semibold text-emerald-800 group-hover:translate-x-0.5 transition-transform">
                            Lihat koleksi &rarr;
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Bouquets -->
    <section id="unggulan" class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Kurasi Pilihan</p>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 mt-1">Buket Favorit Minggu Ini</h2>
                </div>
                <a href="{{ route('shop.catalog') }}" class="inline-flex items-center gap-1.5 rounded-full border border-stone-300 bg-white px-5 py-2.5 text-sm font-semibold text-stone-800 hover:border-emerald-900 hover:text-emerald-950 transition">
                    Lihat Semua Koleksi
                </a>
            </div>

            @if ($featuredFlowers->isEmpty())
                <div class="rounded-3xl border border-dashed border-stone-300 bg-white p-12 text-center text-stone-500">
                    Belum ada koleksi bunga yang tersedia saat ini.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($featuredFlowers as $flower)
                        <x-flower-card :flower="$flower" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Why Choose Us -->
    <section id="keunggulan" class="py-16 bg-white border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Layanan Kami</p>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 mt-1">Mengapa Memilih Rifda Florist?</h2>
                <p class="mt-3 text-sm sm:text-base text-stone-600">
                    Kami merawat setiap kelopak bunga dan detail pembungkus agar pesan hangat Anda tersampaikan sempurna.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-3xl border border-stone-200 bg-[#FAF7F2] p-7 space-y-3">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-900 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                        </svg>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-stone-900">Bunga Segar Langsung Kebun</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Setiap bunga melewati seleksi kesegaran ketat setiap pagi sebelum dirangkai sehingga tetap mekar lebih lama.
                    </p>
                </div>

                <div class="rounded-3xl border border-stone-200 bg-[#FAF7F2] p-7 space-y-3">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-700 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-stone-900">Gratis Kartu Ucapan Personal</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Tuliskan pesan spesial saat checkout, dan kami cetak di atas kartu bertekstur premium tanpa biaya tambahan.
                    </p>
                </div>

                <div class="rounded-3xl border border-stone-200 bg-[#FAF7F2] p-7 space-y-3">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-900 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                        </svg>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-stone-900">Pengiriman Aman & Terjadwal</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Atur tanggal pengiriman sesuai acara penting Anda. Kurir khusus kami menjaga buket tetap tegak dan segar.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-storefront-layout>
