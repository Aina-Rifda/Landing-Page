<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-serif text-2xl font-bold text-emerald-950 leading-tight">Kelola Produk Bunga</h2>
            <a href="{{ route('admin.flowers.create') }}" class="inline-flex items-center rounded-full bg-emerald-900 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-800 transition">
                + Tambah Bunga
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <form method="GET" action="{{ route('admin.flowers.index') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama bunga..." class="rounded-full border-stone-300 bg-white px-4 py-2 text-sm focus:border-emerald-700 focus:ring-emerald-700 sm:w-64" />
                <select name="category_id" class="rounded-full border-stone-300 bg-white px-4 py-2 text-sm focus:border-emerald-700 focus:ring-emerald-700">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($selectedCategoryId === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-full bg-emerald-900 px-5 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-emerald-800">Filter</button>
            </form>

            <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-[#FAF7F2] text-left text-xs uppercase tracking-wider text-stone-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Produk</th>
                                <th class="px-6 py-4 font-semibold">Kategori</th>
                                <th class="px-6 py-4 font-semibold">Harga</th>
                                <th class="px-6 py-4 font-semibold">Stok</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse ($flowers as $flower)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3.5">
                                            <img src="{{ $flower->imageUrl() }}" alt="{{ $flower->name }}" class="h-12 w-12 rounded-xl object-cover bg-[#F5F1EA] shrink-0">
                                            <div>
                                                <p class="font-semibold text-stone-900">{{ $flower->name }}</p>
                                                @if ($flower->is_featured)
                                                    <span class="text-[11px] font-semibold text-rose-700">Favorit Beranda</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-stone-600">{{ $flower->category?->name ?? '-' }}</td>
                                    <td class="px-6 py-4 font-semibold text-stone-900">{{ $flower->formattedPrice() }}</td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $flower->stock <= 5 ? 'bg-amber-50 text-amber-800' : 'bg-stone-100 text-stone-700' }}">
                                            {{ $flower->stock }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $flower->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-stone-100 text-stone-500' }}">
                                            {{ $flower->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.flowers.edit', $flower) }}" class="rounded-full border border-stone-300 px-3.5 py-1.5 text-xs font-semibold text-stone-700 hover:border-emerald-800 hover:text-emerald-900">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.flowers.destroy', $flower) }}" onsubmit="return confirm('Hapus produk bunga ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-full border border-rose-200 px-3.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-stone-500">Belum ada produk bunga.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $flowers->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
