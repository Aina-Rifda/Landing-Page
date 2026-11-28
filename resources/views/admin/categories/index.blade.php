<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-serif text-2xl font-bold text-emerald-950 leading-tight">Kelola Kategori Bunga</h2>
            <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center rounded-full bg-emerald-900 px-5 py-2.5 text-xs font-semibold text-white hover:bg-emerald-800 transition">
                + Tambah Kategori
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-[#FAF7F2] text-left text-xs uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Nama Kategori</th>
                            <th class="px-6 py-4 font-semibold">Jumlah Produk</th>
                            <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($categories as $category)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-stone-900">{{ $category->name }}</p>
                                    @if ($category->description)
                                        <p class="text-xs text-stone-500 mt-0.5">{{ $category->description }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-stone-600">{{ $category->flowers_count }} bunga</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-full border border-stone-300 px-3.5 py-1.5 text-xs font-semibold text-stone-700 hover:border-emerald-800 hover:text-emerald-900">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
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
                                <td colspan="3" class="px-6 py-10 text-center text-stone-500">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
