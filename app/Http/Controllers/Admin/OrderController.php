<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flower;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();

        $orders = Order::query()
            ->with(['items', 'user'])
            ->when($status !== '', fn (Builder $q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::statuses(),
            'activeStatus' => $status,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items.flower', 'user']);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::statuses(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::statuses()))],
        ]);

        $newStatus = $validated['status'];

        DB::transaction(function () use ($order, $newStatus): void {
            $lockedOrder = Order::query()
                ->with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $previousStatus = $lockedOrder->status;

            if ($previousStatus === $newStatus) {
                return;
            }

            if ($previousStatus !== Order::STATUS_CANCELLED && $newStatus === Order::STATUS_CANCELLED) {
                foreach ($lockedOrder->items as $item) {
                    if ($item->flower_id !== null) {
                        Flower::query()->whereKey($item->flower_id)->increment('stock', $item->quantity);
                    }
                }
            } elseif ($previousStatus === Order::STATUS_CANCELLED && $newStatus !== Order::STATUS_CANCELLED) {
                $flowerIds = $lockedOrder->items->pluck('flower_id')->filter()->unique()->values()->all();
                $flowers = Flower::query()
                    ->whereIn('id', $flowerIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($lockedOrder->items as $item) {
                    $flower = $item->flower_id ? $flowers->get($item->flower_id) : null;
                    if (! $flower || $flower->stock < $item->quantity) {
                        throw ValidationException::withMessages([
                            'status' => "Tidak dapat mengaktifkan kembali pesanan karena stok {$item->flower_name} tidak mencukupi.",
                        ]);
                    }
                }

                foreach ($lockedOrder->items as $item) {
                    Flower::query()->whereKey($item->flower_id)->decrement('stock', $item->quantity);
                }
            }

            $lockedOrder->update(['status' => $newStatus]);
        });

        return back()->with('success', "Status pesanan #{$order->order_number} berhasil diperbarui.");
    }
}
