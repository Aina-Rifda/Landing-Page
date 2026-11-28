<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-2xl font-bold text-emerald-950 leading-tight">Edit Kategori: {{ $category->name }}</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-sm">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.categories._form', ['category' => $category, 'submitLabel' => 'Simpan Perubahan'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
