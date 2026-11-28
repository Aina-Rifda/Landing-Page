<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Flower;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function home(): View
    {
        $categories = Category::query()
            ->withCount(['flowers' => fn (Builder $query) => $query->active()])
            ->orderBy('name')
            ->get();

        $featuredFlowers = Flower::query()
            ->with('category')
            ->active()
            ->featured()
            ->latest()
            ->limit(4)
            ->get();

        if ($featuredFlowers->isEmpty()) {
            $featuredFlowers = Flower::query()
                ->with('category')
                ->active()
                ->latest()
                ->limit(4)
                ->get();
        }

        $totalCatalogCount = Flower::query()->active()->count();

        return view('welcome', [
            'categories' => $categories,
            'featuredFlowers' => $featuredFlowers,
            'totalCatalogCount' => $totalCatalogCount,
        ]);
    }

    public function catalog(Request $request): View
    {
        $categorySlug = $request->string('category')->trim()->toString();
        $search = $request->string('search')->trim()->toString();
        $sort = $request->string('sort', 'latest')->toString();

        $categories = Category::query()
            ->withCount(['flowers' => fn (Builder $query) => $query->active()])
            ->orderBy('name')
            ->get();

        $query = Flower::query()
            ->with('category')
            ->active()
            ->when($categorySlug !== '', function (Builder $builder) use ($categorySlug): void {
                $builder->whereHas('category', fn (Builder $q) => $q->where('slug', $categorySlug));
            })
            ->when($search !== '', function (Builder $builder) use ($search): void {
                $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
                $like = "%{$escaped}%";

                $builder->where(function (Builder $q) use ($like): void {
                    $q->where('name', 'like', $like)
                        ->orWhere('subtitle', 'like', $like);
                });
            });

        match ($sort) {
            'price_asc' => $query->orderBy('price')->orderByDesc('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            default => $query->orderByDesc('is_featured')->orderByDesc('created_at')->orderByDesc('id'),
        };

        $flowers = $query->paginate(12)->withQueryString();

        return view('shop.catalog', [
            'categories' => $categories,
            'flowers' => $flowers,
            'activeCategory' => $categorySlug,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function show(Flower $flower): View
    {
        abort_unless($flower->is_active, 404);

        $flower->load('category');

        $relatedFlowers = Flower::query()
            ->with('category')
            ->active()
            ->where('category_id', $flower->category_id)
            ->whereKeyNot($flower->id)
            ->latest()
            ->limit(4)
            ->get();

        return view('shop.show', [
            'flower' => $flower,
            'relatedFlowers' => $relatedFlowers,
        ]);
    }
}
