<?php

namespace App\Http\Controllers;

use App\Models\Flower;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(): View
    {
        $items = $this->cart->items();

        return view('shop.cart', [
            'items' => $items,
            'totalAmount' => (int) $items->sum('subtotal'),
        ]);
    }

    public function store(Request $request, Flower $flower): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);

        if (! $this->cart->add($flower, $quantity)) {
            return back()->with('error', 'Maaf, stok bunga ini sedang kosong atau tidak tersedia.');
        }

        return back()->with('success', "{$flower->name} berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, Flower $flower): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $this->cart->updateQuantity($flower->id, (int) $validated['quantity'], $flower->stock);

        return redirect()->route('cart.index')->with('success', 'Jumlah pesanan di keranjang diperbarui.');
    }

    public function destroy(Flower $flower): RedirectResponse
    {
        $this->cart->remove($flower->id);

        return redirect()->route('cart.index')->with('success', "{$flower->name} dihapus dari keranjang.");
    }
}
