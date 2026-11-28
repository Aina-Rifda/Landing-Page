@props(['flower'])

<article class="group flex flex-col overflow-hidden rounded-3xl border border-stone-200/90 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
    <a href="{{ route('shop.show', $flower->slug) }}" class="relative aspect-[4/5] w-full overflow-hidden bg-[#F5F1EA]">
        <img
            src="{{ $flower->imageUrl() }}"
            alt="{{ $flower->name }}"
            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
            loading="lazy"
        />

        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            @if ($flower->is_featured)
                <span class="rounded-full bg-emerald-900/90 px-3 py-1 text-[11px] font-semibold tracking-wide text-white backdrop-blur-sm">
                    Pilihan Favorit
                </span>
            @endif

            @if ($flower->stock <= 0)
                <span class="rounded-full bg-stone-900/85 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-sm">
                    Stok Habis
                </span>
            @elseif ($flower->stock <= 5)
                <span class="rounded-full bg-amber-500/90 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-sm">
                    Sisa {{ $flower->stock }}
                </span>
            @endif
        </div>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-rose-700">
            {{ $flower->category?->name ?? 'Koleksi Bunga' }}
        </div>

        <h3 class="font-serif text-lg font-bold text-stone-900 leading-snug">
            <a href="{{ route('shop.show', $flower->slug) }}" class="hover:text-emerald-900 transition">
                {{ $flower->name }}
            </a>
        </h3>

        @if ($flower->subtitle)
            <p class="mt-1 text-xs text-stone-500 line-clamp-2">
                {{ $flower->subtitle }}
            </p>
        @endif

        <div class="mt-auto pt-4 flex items-center justify-between gap-3 border-t border-stone-100">
            <div>
                <span class="block text-[11px] text-stone-400">Harga</span>
                <span class="text-base font-bold text-emerald-950">{{ $flower->formattedPrice() }}</span>
            </div>

            @if ($flower->isAvailable())
                <form method="POST" action="{{ route('cart.store', $flower) }}">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1.5 rounded-full bg-emerald-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-800 transition"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Keranjang
                    </button>
                </form>
            @else
                <span class="rounded-full bg-stone-100 px-3.5 py-2 text-xs font-medium text-stone-400">
                    Habis
                </span>
            @endif
        </div>
    </div>
</article>
