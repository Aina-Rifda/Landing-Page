<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFlowerRequest;
use App\Http\Requests\Admin\UpdateFlowerRequest;
use App\Models\Category;
use App\Models\Flower;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FlowerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $categoryId = $request->integer('category_id');

        $flowers = Flower::query()
            ->with('category')
            ->when($categoryId > 0, fn (Builder $q) => $q->where('category_id', $categoryId))
            ->when($search !== '', function (Builder $q) use ($search): void {
                $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
                $q->where('name', 'like', "%{$escaped}%");
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.flowers.index', [
            'flowers' => $flowers,
            'categories' => Category::query()->orderBy('name')->get(),
            'search' => $search,
            'selectedCategoryId' => $categoryId,
        ]);
    }

    public function create(): View
    {
        return view('admin.flowers.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreFlowerRequest $request): RedirectResponse
    {
        $payload = $this->buildPayload($request);

        Flower::query()->create($payload);

        return redirect()->route('admin.flowers.index')
            ->with('success', 'Produk bunga baru berhasil ditambahkan.');
    }

    public function edit(Flower $flower): View
    {
        return view('admin.flowers.edit', [
            'flower' => $flower,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateFlowerRequest $request, Flower $flower): RedirectResponse
    {
        $payload = $this->buildPayload($request, $flower);

        $flower->update($payload);

        return redirect()->route('admin.flowers.index')
            ->with('success', "Data bunga {$flower->name} berhasil diperbarui.");
    }

    public function destroy(Flower $flower): RedirectResponse
    {
        $this->deleteStoredImage($flower->image_path);
        $flower->delete();

        return redirect()->route('admin.flowers.index')
            ->with('success', 'Produk bunga berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPayload(StoreFlowerRequest $request, ?Flower $existing = null): array
    {
        $validated = $request->validated();
        $name = $validated['name'];

        $imagePath = $existing?->image_path;
        if ($request->hasFile('image')) {
            $this->deleteStoredImage($existing?->image_path);
            $imagePath = $request->file('image')->store('flowers', 'public');
        }

        return [
            'category_id' => $validated['category_id'],
            'name' => $name,
            'slug' => Flower::generateUniqueSlug($name, $existing?->id),
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'],
            'price' => (int) $validated['price'],
            'stock' => (int) $validated['stock'],
            'image_path' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
