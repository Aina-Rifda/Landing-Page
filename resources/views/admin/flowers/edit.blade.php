<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-2xl font-bold text-emerald-950 leading-tight">Edit Bunga: {{ $flower->name }}</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-sm">
                <form method="POST" action="{{ route('admin.flowers.update', $flower) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.flowers._form', ['flower' => $flower, 'categories' => $categories, 'submitLabel' => 'Simpan Perubahan'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
