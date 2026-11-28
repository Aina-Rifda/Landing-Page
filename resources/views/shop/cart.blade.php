<x-storefront-layout title="Keranjang Belanja">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-flash-messages />

        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Pesanan Anda</p>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 mt-1">Keranjang Belanja</h1>
        </div>

        @if ($items->isEmpty())
            <div class="rounded-3xl border border-stone-200 bg-white p-12 text-center shadow-sm max-w-2xl mx-auto">
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-rose-50 text-rose-700">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                    </svg>
                </div>
                <h2 class="font-serif text-2xl font-bold text-stone-900">Keranjang Anda masih kosong</h2>
                <p class="mt-2 text-sm text-stone-500">Mulai jelajahi rangkaian bunga segar dan temukan buket terbaik untuk orang tersayang.</p>
                <a href="{{ route('shop.catalog') }}" class="mt-6 inline-flex items-center rounded-full bg-emerald-900 px-7 py-3 text-sm font-semibold text-white hover:bg-emerald-800 transition">
                    Jelajahi Katalog Bunga
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 space-y-4">
                    @foreach ($items as $item)
                        @php($flower = $item['flower'])
                        <div class="rounded-3xl border border-stone-200 bg-white p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row items-start sm:items-center gap-5">
                            <a href="{{ route('shop.show', $flower->slug) }}" class="shrink-0">
                                <img
                                    src="{{ $flower->imageUrl() }}"
                                    alt="{{ $flower->name }}"
                                    class="h-24 w-24 rounded-2xl object-cover bg-[#F5F1EA]"
                                />
                            </a>

                            <div class="flex-1 min-w-0">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-rose-700">
                                    {{ $flower->category?->name }}
                                </p>
                                <h3 class="font-serif text-lg font-bold text-stone-900 truncate">
                                    <a href="{{ route('shop.show', $flower->slug) }}" class="hover:text-emerald-900">
                                        {{ $flower->name }}
                                    </a>
                                </h3>
                                <p class="text-sm font-medium text-stone-500 mt-0.5">{{ $flower->formattedPrice() }} / buket</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-4 w-full sm:w-auto justify-between sm:justify-end">
                                <form method="POST" action="{{ route('cart.update', $flower) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="number"
                                        name="quantity"
                                        value="{{ $item['quantity'] }}"
                                        min="1"
                                        max="{{ $flower->stock }}"
                                        class="w-16 rounded-xl border-stone-300 text-center text-sm font-semibold focus:border-emerald-800 focus:ring-emerald-800"
                                    />
                                    <button type="submit" class="rounded-full border border-stone-300 px-3.5 py-1.5 text-xs font-semibold text-stone-700 hover:border-emerald-800 hover:text-emerald-900 transition">
                                        Ubah
                                    </button>
                                </form>

                                <div class="text-right min-w-[110px]">
                                    <span class="block text-[11px] text-stone-400">Subtotal</span>
                                    <span class="font-bold text-emerald-950">
                                        {{ \App\Services\CartService::formatRupiah($item['subtotal']) }}
                                    </span>
                                </div>

                                <form method="POST" action="{{ route('cart.destroy', $flower) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full p-2 text-stone-400 hover:bg-rose-50 hover:text-rose-600 transition" title="Hapus item">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-4 rounded-3xl border border-stone-200 bg-white p-6 shadow-sm space-y-5 sticky top-28">
                    <h2 class="font-serif text-xl font-bold text-emerald-950">Ringkasan Belanja</h2>

                    <div class="space-y-3 text-sm border-y border-stone-100 py-4">
                        <div class="flex justify-between text-stone-600">
                            <span>Subtotal Produk</span>
                            <span class="font-semibold text-stone-900">{{ \App\Services\CartService::formatRupiah($totalAmount) }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Kartu Ucapan Eksklusif</span>
                            <span class="font-semibold text-emerald-700">Gratis</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-sm font-semibold text-stone-700">Total Pembayaran</span>
                        <span class="font-serif text-2xl font-bold text-emerald-950">{{ \App\Services\CartService::formatRupiah($totalAmount) }}</span>
                    </div>

                    <div class="space-y-2.5 pt-2">
                        <a href="{{ route('checkout.create') }}" class="block w-full text-center rounded-full bg-emerald-900 px-6 py-3.5 text-sm font-semibold text-white hover:bg-emerald-800 transition">
                            Lanjut ke Checkout
                        </a>
                        <a href="{{ route('shop.catalog') }}" class="block w-full text-center rounded-full border border-stone-300 px-6 py-3 text-sm font-semibold text-stone-700 hover:border-emerald-900 transition">
                            Tambah Bunga Lain
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-storefront-layout>
