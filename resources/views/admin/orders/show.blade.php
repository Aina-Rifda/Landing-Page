<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-emerald-900 hover:underline">&larr; Kembali ke Daftar Pesanan</a>
                <h2 class="font-serif text-2xl font-bold text-emerald-950 leading-tight mt-1">Pesanan #{{ $order->order_number }}</h2>
            </div>

            <span class="inline-flex rounded-full px-4 py-1.5 text-xs font-bold ring-1 ring-inset {{ $order->statusBadgeClasses() }}">
                {{ $order->statusLabel() }}
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-8 space-y-6">
                    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm space-y-4">
                        <h3 class="font-serif text-xl font-bold text-stone-900">Item Pesanan</h3>
                        <div class="divide-y divide-stone-100">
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
                        <div class="border-t border-stone-200 pt-4 flex justify-between items-center">
                            <span class="font-semibold text-stone-700">Total Pembayaran</span>
                            <span class="font-serif text-2xl font-bold text-emerald-950">{{ $order->formattedTotal() }}</span>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm space-y-3 text-sm">
                        <h3 class="font-serif text-xl font-bold text-stone-900">Detail Pengiriman & Kartu Ucapan</h3>
                        <p><span class="text-stone-500">Penerima:</span> <span class="font-semibold text-stone-900">{{ $order->customer_name }}</span></p>
                        <p><span class="text-stone-500">WhatsApp:</span> <span class="font-semibold text-stone-900">{{ $order->customer_phone }}</span></p>
                        <p><span class="text-stone-500">Jadwal Kirim:</span> <span class="font-semibold text-stone-900">{{ $order->delivery_date->format('d M Y') }}</span></p>
                        <p><span class="text-stone-500">Alamat:</span> <span class="font-semibold text-stone-900">{{ $order->delivery_address }}</span></p>
                        <p><span class="text-stone-500">Metode Bayar:</span> <span class="font-semibold text-stone-900">{{ $order->paymentMethodLabel() }}</span></p>
                        @if ($order->greeting_card)
                            <div class="mt-3 rounded-2xl border border-rose-200 bg-[#FAF7F2] p-4 italic text-stone-700">
                                <span class="block not-italic text-xs font-semibold text-rose-700 mb-1">Pesan Kartu Ucapan:</span>
                                "{{ $order->greeting_card }}"
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-4 rounded-3xl border border-stone-200 bg-white p-6 shadow-sm space-y-4">
                    <h3 class="font-serif text-xl font-bold text-stone-900">Ubah Status Pesanan</h3>
                    <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <x-input-label for="status" value="Status Terbaru" />
                            <select id="status" name="status" class="mt-1.5 block w-full rounded-xl border-stone-300 shadow-sm text-sm text-stone-900 focus:border-emerald-700 focus:ring-emerald-700">
                                @foreach ($statuses as $key => $label)
                                    <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-1.5" />
                        </div>

                        <x-primary-button class="w-full">Simpan Status</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
