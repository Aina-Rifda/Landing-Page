<?php

namespace App\Services;

use App\Models\Flower;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'florist_cart';

    /**
     * Get raw flower_id => quantity pairs from session.
     *
     * @return array<int, int>
     */
    public function rawItems(): array
    {
        $cart = session(self::SESSION_KEY, []);

        if (! is_array($cart)) {
            return [];
        }

        $normalized = [];
        foreach ($cart as $flowerId => $quantity) {
            $id = (int) $flowerId;
            $qty = (int) $quantity;
            if ($id > 0 && $qty > 0) {
                $normalized[$id] = $qty;
            }
        }

        return $normalized;
    }

    /**
     * Hydrate cart items with active flower models in a single query.
     *
     * @return Collection<int, array{flower: Flower, quantity: int, subtotal: int}>
     */
    public function items(): Collection
    {
        $raw = $this->rawItems();

        if ($raw === []) {
            return collect();
        }

        $flowers = Flower::query()
            ->with('category')
            ->active()
            ->whereIn('id', array_keys($raw))
            ->get()
            ->keyBy('id');

        $items = collect();

        foreach ($raw as $flowerId => $quantity) {
            $flower = $flowers->get($flowerId);
            if (! $flower || $flower->stock < 1) {
                continue;
            }

            $boundedQty = min($quantity, $flower->stock);

            $items->push([
                'flower' => $flower,
                'quantity' => $boundedQty,
                'subtotal' => $flower->price * $boundedQty,
            ]);
        }

        return $items;
    }

    public function totalCount(): int
    {
        return array_sum($this->rawItems());
    }

    public function totalAmount(): int
    {
        return (int) $this->items()->sum('subtotal');
    }

    public function add(Flower $flower, int $quantity = 1): bool
    {
        if (! $flower->isAvailable() || $quantity < 1) {
            return false;
        }

        $cart = $this->rawItems();
        $currentQty = $cart[$flower->id] ?? 0;
        $newQty = min($currentQty + $quantity, $flower->stock);

        if ($newQty < 1) {
            return false;
        }

        $cart[$flower->id] = $newQty;
        session([self::SESSION_KEY => $cart]);

        return true;
    }

    public function updateQuantity(int $flowerId, int $quantity, ?int $maxStock = null): void
    {
        $cart = $this->rawItems();

        if ($quantity <= 0) {
            unset($cart[$flowerId]);
        } else {
            $cart[$flowerId] = $maxStock !== null ? min($quantity, max(1, $maxStock)) : $quantity;
        }

        session([self::SESSION_KEY => $cart]);
    }

    public function remove(int $flowerId): void
    {
        $cart = $this->rawItems();
        unset($cart[$flowerId]);
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public static function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
