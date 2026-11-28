<?php

namespace Tests\Feature;

use App\Models\Flower;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_cart_redirects_away_from_checkout(): void
    {
        $response = $this->get(route('checkout.create'));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error');
    }

    public function test_authenticated_customer_can_complete_checkout_and_stock_is_decremented(): void
    {
        $customer = User::factory()->create();
        $flower = Flower::factory()->create([
            'name' => 'Mawar Putih Klasik',
            'price' => 200000,
            'stock' => 6,
        ]);

        $this->post(route('cart.store', $flower), ['quantity' => 2]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => 'Rifda Aina',
            'customer_phone' => '081234567890',
            'delivery_address' => 'Jl. Anggrek No. 10, Bandung',
            'delivery_date' => now()->addDay()->toDateString(),
            'greeting_card' => 'Selamat ulang tahun!',
            'payment_method' => 'transfer_bca',
        ]);

        $order = Order::query()->first();

        $this->assertNotNull($order);
        $response->assertRedirect(route('orders.show', $order));
        $this->assertSame(400000, $order->total_amount);
        $this->assertSame($customer->id, $order->user_id);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame(4, $flower->fresh()->stock);
        $this->assertNull(session('florist_cart'));

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'flower_id' => $flower->id,
            'flower_name' => 'Mawar Putih Klasik',
            'quantity' => 2,
            'subtotal' => 400000,
        ]);
    }

    public function test_checkout_validates_required_fields_and_delivery_date(): void
    {
        $flower = Flower::factory()->create(['stock' => 5]);
        $this->post(route('cart.store', $flower), ['quantity' => 1]);

        $response = $this->from(route('checkout.create'))
            ->post(route('checkout.store'), [
                'delivery_date' => now()->subDay()->toDateString(),
            ]);

        $response->assertRedirect(route('checkout.create'));
        $response->assertSessionHasErrors([
            'customer_name',
            'customer_phone',
            'delivery_address',
            'delivery_date',
            'payment_method',
        ]);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_fails_atomically_when_stock_becomes_insufficient(): void
    {
        $flower = Flower::factory()->create(['stock' => 3]);
        $this->post(route('cart.store', $flower), ['quantity' => 3]);

        $flower->update(['stock' => 1]);

        $response = $this->from(route('checkout.create'))
            ->post(route('checkout.store'), [
                'customer_name' => 'Budi Santoso',
                'customer_phone' => '081298765432',
                'delivery_address' => 'Jl. Dahlia No. 8',
                'delivery_date' => now()->addDay()->toDateString(),
                'payment_method' => 'qris',
            ]);

        $response->assertRedirect(route('checkout.create'));
        $response->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $flower->fresh()->stock);
    }

    public function test_other_user_cannot_view_another_customers_order_confirmation(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $owner->id]);

        $response = $this->actingAs($stranger)->get(route('orders.show', $order));

        $response->assertForbidden();
    }
}
