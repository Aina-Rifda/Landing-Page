<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-2xl font-bold text-emerald-950 leading-tight">Pesanan Masuk</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.orders.index') }}" class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeStatus === '' ? 'bg-emerald-900 text-white' : 'bg-white border border-stone-200 text-stone-700 hover:border-emerald-800' }}">
                    Semua Status
                </a>
                @foreach ($statuses as $key => $label)
                    <a href="{{ route('admin.orders.index', ['status' => $key]) }}" class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeStatus === $key ? 'bg-emerald-900 text-white' : 'bg-white border border-stone-200 text-stone-700 hover:border-emerald-800' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-[#FAF7F2] text-left text-xs uppercase tracking-wider text-stone-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">No. Pesanan</th>
                                <th class="px-6 py-4 font-semibold">Pemesan</th>
                                <th class="px-6 py-4 font-semibold">Jadwal Kirim</th>
                                <th class="px-6 py-4 font-semibold">Total</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-emerald-900">#{{ $order->order_number }}</td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-stone-900">{{ $order->customer_name }}</p>
                                        <p class="text-xs text-stone-500">{{ $order->customer_phone }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-stone-600">{{ $order->delivery_date->format('d M Y') }}</td>
                                    <td class="px-6 py-4 font-semibold text-stone-900">{{ $order->formattedTotal() }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $order->statusBadgeClasses() }}">
                                            {{ $order->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="rounded-full border border-stone-300 px-4 py-1.5 text-xs font-semibold text-stone-700 hover:border-emerald-800 hover:text-emerald-900">
                                            Kelola
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-stone-500">Belum ada pesanan pada status ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
