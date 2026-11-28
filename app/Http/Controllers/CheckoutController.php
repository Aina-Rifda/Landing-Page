<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCheckoutRequest;
use App\Models\Flower;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function create(): View|RedirectResponse
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong. Silakan pilih bunga terlebih dahulu.');
        }

        return view('shop.checkout', [
            'items' => $items,
            'totalAmount' => (int) $items->sum('subtotal'),
            'paymentMethods' => Order::paymentMethods(),
        ]);
    }

    public function store(StoreCheckoutRequest $request): RedirectResponse
    {
        $rawItems = $this->cart->rawItems();

        if ($rawItems === []) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $validated = $request->validated();

        $order = DB::transaction(function () use ($rawItems, $validated): Order {
            $flowers = Flower::query()
                ->whereIn('id', array_keys($rawItems))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineItems = [];
            $totalAmount = 0;

            foreach ($rawItems as $flowerId => $quantity) {
                $flower = $flowers->get($flowerId);

                if (! $flower || ! $flower->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Sebagian produk di keranjang sudah tidak tersedia.',
                    ]);
                }

                if ($flower->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok untuk {$flower->name} tidak mencukupi (tersisa {$flower->stock}).",
                    ]);
                }

                $subtotal = $flower->price * $quantity;
                $totalAmount += $subtotal;

                $lineItems[] = [
                    'flower' => $flower,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::query()->create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'delivery_address' => $validated['delivery_address'],
                'delivery_date' => $validated['delivery_date'],
                'greeting_card' => $validated['greeting_card'] ?? null,
                'payment_method' => $validated['payment_method'],
                'status' => Order::STATUS_PENDING,
                'total_amount' => $totalAmount,
            ]);

            foreach ($lineItems as $line) {
                /** @var Flower $flower */
                $flower = $line['flower'];

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'flower_id' => $flower->id,
                    'flower_name' => $flower->name,
                    'unit_price' => $flower->price,
                    'quantity' => $line['quantity'],
                    'subtotal' => $line['subtotal'],
                ]);

                $flower->decrement('stock', $line['quantity']);
            }

            return $order;
        });

        $this->cart->clear();

        $recentOrders = session('recent_order_numbers', []);
        $recentOrders[] = $order->order_number;
        session(['recent_order_numbers' => array_slice(array_unique($recentOrders), -10)]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan bunga Anda berhasil dibuat!');
    }

    public function showOrder(Request $request, Order $order): View
    {
        $user = $request->user();
        $isOwner = $user !== null && $order->user_id !== null && $order->user_id === $user->id;
        $isAdmin = $user?->isAdmin() ?? false;
        $isSessionGuest = in_array($order->order_number, session('recent_order_numbers', []), true);

        abort_unless($isAdmin || $isOwner || $isSessionGuest, 403);

        $order->load('items.flower');

        return view('shop.order-confirmation', [
            'order' => $order,
        ]);
    }

    private function generateOrderNumber(): string
    {
        do {
            $code = 'FLR-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
        } while (Order::query()->where('order_number', $code)->exists());

        return $code;
    }
}
