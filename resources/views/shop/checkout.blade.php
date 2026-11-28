<x-storefront-layout title="Checkout Pesanan">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-flash-messages />

        <div class="mb-8">
            <a href="{{ route('cart.index') }}" class="text-xs font-semibold text-emerald-900 hover:underline">&larr; Kembali ke Keranjang</a>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-emerald-950 mt-2">Pengiriman & Pembayaran</h1>
        </div>

        <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @csrf

            <div class="lg:col-span-7 space-y-6 rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-sm">
                <h2 class="font-serif text-xl font-bold text-stone-900 border-b border-stone-100 pb-3">Detail Penerima & Pengiriman</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="customer_name" value="Nama Pemesan / Penerima" />
                        <x-text-input
                            id="customer_name"
                            name="customer_name"
                            type="text"
                            class="mt-1.5 block w-full"
                            :value="old('customer_name', Auth::user()?->name)"
                            required
                        />
                        <x-input-error :messages="$errors->get('customer_name')" class="mt-1.5" />
                    </div>

                    <div>
                        <x-input-label for="customer_phone" value="No. WhatsApp / Telepon" />
                        <x-text-input
                            id="customer_phone"
                            name="customer_phone"
                            type="text"
                            placeholder="0812xxxxxxxx"
                            class="mt-1.5 block w-full"
                            :value="old('customer_phone')"
                            required
                        />
                        <x-input-error :messages="$errors->get('customer_phone')" class="mt-1.5" />
                    </div>
                </div>

                <div>
                    <x-input-label for="delivery_date" value="Tanggal Pengiriman" />
                    <x-text-input
                        id="delivery_date"
                        name="delivery_date"
                        type="date"
                        min="{{ now()->toDateString() }}"
                        class="mt-1.5 block w-full sm:w-64"
                        :value="old('delivery_date', now()->addDay()->toDateString())"
                        required
                    />
                    <x-input-error :messages="$errors->get('delivery_date')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="delivery_address" value="Alamat Pengiriman Lengkap" />
                    <textarea
                        id="delivery_address"
                        name="delivery_address"
                        rows="3"
                        required
                        placeholder="Nama jalan, nomor rumah/gedung, patokan lokasi, kecamatan & kota..."
                        class="mt-1.5 block w-full rounded-xl border-stone-300 shadow-sm text-stone-900 focus:border-emerald-700 focus:ring-emerald-700"
                    >{{ old('delivery_address') }}</textarea>
                    <x-input-error :messages="$errors->get('delivery_address')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="greeting_card" value="Pesan Kartu Ucapan (Opsional — Gratis)" />
                    <textarea
                        id="greeting_card"
                        name="greeting_card"
                        rows="3"
                        placeholder="Contoh: Selamat Wisuda ya! Semoga sukses selalu langkah ke depannya."
                        class="mt-1.5 block w-full rounded-xl border-stone-300 shadow-sm text-stone-900 focus:border-emerald-700 focus:ring-emerald-700"
                    >{{ old('greeting_card') }}</textarea>
                    <x-input-error :messages="$errors->get('greeting_card')" class="mt-1.5" />
                </div>

                <div class="pt-2">
                    <span class="block text-sm font-medium text-stone-700 mb-3">Pilih Metode Pembayaran</span>
                    <div class="grid grid-cols-1 gap-3">
                        @foreach ($paymentMethods as $key => $label)
                            <label class="flex items-center gap-3 rounded-2xl border border-stone-200 p-4 cursor-pointer hover:border-emerald-800 has-[:checked]:border-emerald-800 has-[:checked]:bg-emerald-50/50 transition">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="{{ $key }}"
                                    @checked(old('payment_method', 'transfer_bca') === $key)
                                    class="text-emerald-900 focus:ring-emerald-700"
                                />
                                <span class="text-sm font-semibold text-stone-800">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('payment_method')" class="mt-1.5" />
                </div>
            </div>

            <div class="lg:col-span-5 rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-sm space-y-5 sticky top-28">
                <h2 class="font-serif text-xl font-bold text-emerald-950">Ringkasan Pesanan</h2>

                <div class="divide-y divide-stone-100">
                    @foreach ($items as $item)
                        @php($flower = $item['flower'])
                        <div class="py-3.5 flex items-center gap-3.5">
                            <img src="{{ $flower->imageUrl() }}" alt="{{ $flower->name }}" class="h-14 w-14 rounded-xl object-cover bg-[#F5F1EA] shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-stone-900 truncate">{{ $flower->name }}</p>
                                <p class="text-xs text-stone-500">{{ $item['quantity'] }} &times; {{ $flower->formattedPrice() }}</p>
                            </div>
                            <span class="text-sm font-bold text-stone-900">
                                {{ \App\Services\CartService::formatRupiah($item['subtotal']) }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-stone-200 pt-4 space-y-2">
                    <div class="flex justify-between text-sm text-stone-600">
                        <span>Kartu Ucapan</span>
                        <span class="text-emerald-700 font-semibold">Gratis</span>
                    </div>
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-base font-semibold text-stone-800">Total Tagihan</span>
                        <span class="font-serif text-2xl font-bold text-emerald-950">{{ \App\Services\CartService::formatRupiah($totalAmount) }}</span>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-full bg-emerald-900 px-6 py-4 text-sm font-semibold text-white hover:bg-emerald-800 transition shadow-sm">
                    Buat Pesanan Sekarang
                </button>
            </div>
        </form>
    </div>
</x-storefront-layout>
