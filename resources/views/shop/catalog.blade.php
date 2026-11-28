<x-storefront-layout title="Katalog Bunga">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-flash-messages />

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Koleksi Rifda Florist</p>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 mt-1">Katalog Bunga & Buket</h1>
                <p class="mt-2 text-sm text-stone-600">Pilih rangkaian bunga segar, bloom box, dan hadiah floral favorit Anda.</p>
            </div>

            <form method="GET" action="{{ route('shop.catalog') }}" class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                @if ($activeCategory !== '')
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif

                <div class="relative flex-1 sm:w-64">
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari mawar, wisuda, lily..."
                        class="w-full rounded-full border-stone-300 bg-white pl-4 pr-10 py-2.5 text-sm text-stone-900 focus:border-emerald-800 focus:ring-emerald-800"
                    />
                </div>

                <select
                    name="sort"
                    onchange="this.form.submit()"
                    class="rounded-full border-stone-300 bg-white px-4 py-2.5 text-sm text-stone-800 focus:border-emerald-800 focus:ring-emerald-800"
                >
                    <option value="latest" @selected($sort === 'latest')>Urutkan: Unggulan & Terbaru</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Harga: Terendah</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Harga: Tertinggi</option>
                </select>

                <button type="submit" class="rounded-full bg-emerald-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 transition">
                    Cari
                </button>
            </form>
        </div>

        <!-- Category Filter Pills -->
        <div class="flex flex-wrap items-center gap-2 mb-8">
            <a
                href="{{ route('shop.catalog', array_filter(['search' => $search, 'sort' => $sort !== 'latest' ? $sort : null])) }}"
                class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeCategory === '' ? 'bg-emerald-900 text-white' : 'bg-white border border-stone-200 text-stone-700 hover:border-emerald-800' }}"
            >
                Semua Koleksi
            </a>

            @foreach ($categories as $category)
                <a
                    href="{{ route('shop.catalog', array_filter(['category' => $category->slug, 'search' => $search, 'sort' => $sort !== 'latest' ? $sort : null])) }}"
                    class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeCategory === $category->slug ? 'bg-emerald-900 text-white' : 'bg-white border border-stone-200 text-stone-700 hover:border-emerald-800' }}"
                >
                    {{ $category->name }} ({{ $category->flowers_count }})
                </a>
            @endforeach
        </div>

        @if ($flowers->isEmpty())
            <div class="rounded-3xl border border-dashed border-stone-300 bg-white p-14 text-center">
                <h2 class="font-serif text-2xl font-bold text-stone-800">Bunga yang Anda cari belum ditemukan</h2>
                <p class="mt-2 text-sm text-stone-500">Coba kata kunci lain atau lihat semua koleksi bunga yang tersedia.</p>
                <a href="{{ route('shop.catalog') }}" class="mt-6 inline-flex items-center rounded-full bg-emerald-900 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-800 transition">
                    Reset Filter Katalog
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($flowers as $flower)
                    <x-flower-card :flower="$flower" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $flowers->links() }}
            </div>
        @endif
    </div>
</x-storefront-layout>
