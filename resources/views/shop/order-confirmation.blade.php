<x-storefront-layout :title="'Pesanan ' . $order->order_number">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <x-flash-messages />

        <div class="rounded-3xl border border-stone-200 bg-white p-6 sm:p-10 shadow-sm space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-stone-100 pb-6">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-widest text-rose-700">Konfirmasi Pesanan</span>
                    <h1 class="font-serif text-3xl font-bold text-emerald-950 mt-1">#{{ $order->order_number }}</h1>
                    <p class="text-xs text-stone-500 mt-1">Dipesan pada {{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                </div>

                <span class="inline-flex items-center rounded-full px-4 py-1.5 text-xs font-bold ring-1 ring-inset {{ $order->statusBadgeClasses() }}">
                    {{ $order->statusLabel() }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div class="rounded-2xl bg-[#FAF7F2] p-5 space-y-2 border border-stone-200/70">
                    <h2 class="font-semibold text-stone-900 mb-2">Informasi Pengiriman</h2>
                    <p><span class="text-stone-500">Penerima:</span> <span class="font-medium text-stone-900">{{ $order->customer_name }}</span></p>
                    <p><span class="text-stone-500">WhatsApp:</span> <span class="font-medium text-stone-900">{{ $order->customer_phone }}</span></p>
                    <p><span class="text-stone-500">Tanggal Kirim:</span> <span class="font-medium text-stone-900">{{ $order->delivery_date->format('d M Y') }}</span></p>
                    <p><span class="text-stone-500">Alamat:</span> <span class="font-medium text-stone-900">{{ $order->delivery_address }}</span></p>
                </div>

                <div class="rounded-2xl bg-[#FAF7F2] p-5 space-y-2 border border-stone-200/70">
                    <h2 class="font-semibold text-stone-900 mb-2">Pembayaran & Ucapan</h2>
                    <p><span class="text-stone-500">Metode:</span> <span class="font-medium text-stone-900">{{ $order->paymentMethodLabel() }}</span></p>
                    @if ($order->payment_method === 'transfer_bca')
                        <p class="text-xs text-emerald-900 bg-emerald-50 rounded-xl px-3 py-2 border border-emerald-200">
                            Silakan transfer ke Rekening BCA <strong>1234-567-890</strong> a.n. <strong>Rifda Florist</strong> dan konfirmasi nomor pesanan Anda.
                        </p>
                    @endif
                    @if ($order->greeting_card)
                        <div class="mt-3 rounded-xl border border-rose-200 bg-white p-3.5 italic text-stone-700 text-xs leading-relaxed">
                            <span class="block not-italic font-semibold text-rose-700 mb-1">Isi Kartu Ucapan:</span>
                            "{{ $order->greeting_card }}"
                        </div>
                    @endif
                </div>
            </div>

            <div>
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-4">Rincian Bunga</h2>
                <div class="divide-y divide-stone-100 border-y border-stone-100">
                    @foreach ($order->items as $item)
                        <div class="py-3.5 flex items-center justify-between gap-4 text-sm">
                            <div>
                                <p class="font-semibold text-stone-900">{{ $item->flower_name }}</p>
                                <p class="text-xs text-stone-500">{{ $item->quantity }} &times; {{ $item->formattedUnitPrice() }}</p>
                            </div>
                            <span class="font-bold text-stone-900">{{ $item->formattedSubtotal() }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-between pt-5">
                    <span class="text-base font-semibold text-stone-700">Total Pembayaran</span>
                    <span class="font-serif text-2xl font-bold text-emerald-950">{{ $order->formattedTotal() }}</span>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('shop.catalog') }}" class="rounded-full bg-emerald-900 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-800 transition">
                    Lanjut Belanja Bunga
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full border border-stone-300 px-6 py-3 text-sm font-semibold text-stone-700 hover:border-emerald-900 transition">
                        Lihat Riwayat di Dashboard
                    </a>
                @endauth
            </div>
        </div>
    </div>
</x-storefront-layout>
