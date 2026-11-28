<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-serif text-2xl font-bold text-emerald-950 leading-tight">
                    {{ $isAdmin ? 'Ringkasan Toko Bunga' : 'Dashboard Pelanggan' }}
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    {{ $isAdmin ? 'Pantau pesanan masuk, stok rangkaian, dan katalog toko.' : 'Pantau status pesanan bunga dan riwayat belanja Anda.' }}
                </p>
            </div>

            @if ($isAdmin)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.flowers.create') }}" class="inline-flex items-center rounded-full bg-emerald-900 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-800 transition">
                        + Tambah Bunga
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center rounded-full border border-stone-300 bg-white px-5 py-2.5 text-xs font-semibold text-stone-700 hover:border-emerald-900 transition">
                        Kelola Pesanan
                    </a>
                </div>
            @else
                <a href="{{ route('shop.catalog') }}" class="inline-flex items-center rounded-full bg-emerald-900 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-800 transition">
                    Belanja Bunga Sekarang
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <x-flash-messages />

            @if ($isAdmin)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Estimasi Pendapatan</p>
                        <p class="font-serif text-2xl font-bold text-emerald-950 mt-2">
                            {{ \App\Services\CartService::formatRupiah($totalRevenue) }}
                        </p>
                    </div>
                    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Menunggu Konfirmasi</p>
                        <p class="font-serif text-2xl font-bold text-amber-700 mt-2">{{ $pendingOrdersCount }} Pesanan</p>
                    </div>
                    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Total Semua Pesanan</p>
                        <p class="font-serif text-2xl font-bold text-stone-900 mt-2">{{ $totalOrdersCount }} Pesanan</p>
                    </div>
                    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Produk Aktif</p>
                        <p class="font-serif text-2xl font-bold text-emerald-800 mt-2">{{ $activeFlowersCount }} Rangkaian</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <div class="lg:col-span-8 rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="font-serif text-xl font-bold text-stone-900">Pesanan Terbaru</h3>
                            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-emerald-900 hover:underline">Lihat Semua &rarr;</a>
                        </div>

                        @if ($recentOrders->isEmpty())
                            <p class="text-sm text-stone-500 py-6 text-center">Belum ada pesanan masuk.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-stone-100 text-sm">
                                    <thead>
                                        <tr class="text-left text-xs uppercase tracking-wider text-stone-400">
                                            <th class="pb-3 font-semibold">No. Pesanan</th>
                                            <th class="pb-3 font-semibold">Pemesan</th>
                                            <th class="pb-3 font-semibold">Tanggal Kirim</th>
                                            <th class="pb-3 font-semibold">Total</th>
                                            <th class="pb-3 font-semibold">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-stone-100">
                                        @foreach ($recentOrders as $order)
                                            <tr>
                                                <td class="py-3.5 font-semibold text-emerald-900">
                                                    <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">
                                                        #{{ $order->order_number }}
                                                    </a>
                                                </td>
                                                <td class="py-3.5 text-stone-700">{{ $order->customer_name }}</td>
                                                <td class="py-3.5 text-stone-500">{{ $order->delivery_date->format('d M Y') }}</td>
                                                <td class="py-3.5 font-semibold text-stone-900">{{ $order->formattedTotal() }}</td>
                                                <td class="py-3.5">
                                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $order->statusBadgeClasses() }}">
                                                        {{ $order->statusLabel() }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <div class="lg:col-span-4 rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="font-serif text-xl font-bold text-stone-900">Stok Perlu Diisi</h3>
                            <a href="{{ route('admin.flowers.index') }}" class="text-xs font-semibold text-emerald-900 hover:underline">Kelola &rarr;</a>
                        </div>

                        @if ($lowStockFlowers->isEmpty())
                            <p class="text-sm text-stone-500 py-6 text-center">Semua stok bunga dalam kondisi aman.</p>
                        @else
                            <div class="space-y-3">
                                @foreach ($lowStockFlowers as $flower)
                                    <a href="{{ route('admin.flowers.edit', $flower) }}" class="flex items-center justify-between gap-3 rounded-2xl border border-stone-100 bg-[#FAF7F2] p-3 hover:border-emerald-800 transition">
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-stone-900 truncate">{{ $flower->name }}</p>
                                            <p class="text-xs text-stone-500">{{ $flower->category?->name }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-bold {{ $flower->stock === 0 ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                            Stok: {{ $flower->stock }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-serif text-xl font-bold text-stone-900">Riwayat Pesanan Saya</h3>
                    </div>

                    @if ($orders->isEmpty())
                        <div class="text-center py-10">
                            <p class="text-stone-500 text-sm">Anda belum memiliki pesanan bunga.</p>
                            <a href="{{ route('shop.catalog') }}" class="mt-4 inline-flex items-center rounded-full bg-emerald-900 px-6 py-2.5 text-xs font-semibold text-white hover:bg-emerald-800">
                                Pilih Buket Pertama Anda
                            </a>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($orders as $order)
                                <div class="rounded-2xl border border-stone-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2.5">
                                            <span class="font-bold text-emerald-950">#{{ $order->order_number }}</span>
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $order->statusBadgeClasses() }}">
                                                {{ $order->statusLabel() }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-stone-500 mt-1">
                                            Pengiriman: {{ $order->delivery_date->format('d M Y') }} &bull; {{ $order->items->sum('quantity') }} item &bull; {{ $order->paymentMethodLabel() }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-4 justify-between sm:justify-end">
                                        <span class="font-serif text-lg font-bold text-stone-900">{{ $order->formattedTotal() }}</span>
                                        <a href="{{ route('orders.show', $order) }}" class="rounded-full border border-stone-300 px-4 py-2 text-xs font-semibold text-stone-700 hover:border-emerald-900 hover:text-emerald-950 transition">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
