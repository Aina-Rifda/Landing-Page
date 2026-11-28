@props(['flower' => null, 'categories', 'submitLabel'])

<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <x-input-label for="name" value="Nama Rangkaian Bunga" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $flower?->name)" required />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="category_id" value="Kategori" />
            <select id="category_id" name="category_id" required class="mt-1.5 block w-full rounded-xl border-stone-300 shadow-sm text-stone-900 focus:border-emerald-700 focus:ring-emerald-700">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $flower?->category_id) === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('category_id')" class="mt-1.5" />
        </div>
    </div>

    <div>
        <x-input-label for="subtitle" value="Subjudul Singkat (Opsional)" />
        <x-text-input id="subtitle" name="subtitle" type="text" placeholder="Contoh: 12 tangkai mawar merah & daun eucalyptus" class="mt-1.5 block w-full" :value="old('subtitle', $flower?->subtitle)" />
        <x-input-error :messages="$errors->get('subtitle')" class="mt-1.5" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <x-input-label for="price" value="Harga (Rp)" />
            <x-text-input id="price" name="price" type="number" min="1000" step="1000" class="mt-1.5 block w-full" :value="old('price', $flower?->price)" required />
            <x-input-error :messages="$errors->get('price')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="stock" value="Stok Tersedia" />
            <x-text-input id="stock" name="stock" type="number" min="0" class="mt-1.5 block w-full" :value="old('stock', $flower?->stock ?? 10)" required />
            <x-input-error :messages="$errors->get('stock')" class="mt-1.5" />
        </div>
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi Lengkap" />
        <textarea id="description" name="description" rows="4" required class="mt-1.5 block w-full rounded-xl border-stone-300 shadow-sm text-stone-900 focus:border-emerald-700 focus:ring-emerald-700">{{ old('description', $flower?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1.5" />
    </div>

    <div>
        <x-input-label for="image" value="Foto Bunga (JPG, PNG, WEBP maks. 2MB)" />
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1.5 block w-full text-sm text-stone-600 file:mr-4 file:rounded-full file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-emerald-900 hover:file:bg-emerald-100" />
        <x-input-error :messages="$errors->get('image')" class="mt-1.5" />

        @if ($flower?->image_path)
            <div class="mt-3 flex items-center gap-3">
                <img src="{{ $flower->imageUrl() }}" alt="{{ $flower->name }}" class="h-20 w-20 rounded-xl object-cover border border-stone-200">
                <span class="text-xs text-stone-500">Foto saat ini. Unggah file baru jika ingin mengganti.</span>
            </div>
        @endif
    </div>

    <div class="flex flex-wrap gap-6 pt-2">
        <label class="inline-flex items-center gap-2.5 text-sm text-stone-700 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $flower?->is_featured)) class="rounded border-stone-300 text-emerald-900 focus:ring-emerald-700">
            <span>Tampilkan sebagai Buket Favorit (Beranda)</span>
        </label>

        <label class="inline-flex items-center gap-2.5 text-sm text-stone-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $flower?->is_active ?? true)) class="rounded border-stone-300 text-emerald-900 focus:ring-emerald-700">
            <span>Produk Aktif (Tampil di Katalog)</span>
        </label>
    </div>

    <div class="flex items-center gap-3 pt-4 border-t border-stone-100">
        <x-primary-button>{{ $submitLabel }}</x-primary-button>
        <a href="{{ route('admin.flowers.index') }}" class="rounded-full border border-stone-300 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-stone-700 hover:border-stone-500 transition">
            Batal
        </a>
    </div>
</div>
