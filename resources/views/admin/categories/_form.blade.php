@props(['category' => null, 'submitLabel'])

<div class="space-y-5">
    <div>
        <x-input-label for="name" value="Nama Kategori" />
        <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $category?->name)" required />
        <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi Singkat (Opsional)" />
        <textarea id="description" name="description" rows="3" class="mt-1.5 block w-full rounded-xl border-stone-300 shadow-sm text-stone-900 focus:border-emerald-700 focus:ring-emerald-700">{{ old('description', $category?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1.5" />
    </div>

    <div class="flex items-center gap-3 pt-4 border-t border-stone-100">
        <x-primary-button>{{ $submitLabel }}</x-primary-button>
        <a href="{{ route('admin.categories.index') }}" class="rounded-full border border-stone-300 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-stone-700 hover:border-stone-500 transition">
            Batal
        </a>
    </div>
</div>
