<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Flower;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryAndOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_delete_empty_category_but_not_populated_category(): void
    {
        $admin = User::factory()->admin()->create();

        $createResponse = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Bunga Papan',
            'description' => 'Ucapan selamat pembukaan dan pernikahan.',
        ]);

        $category = Category::query()->where('slug', 'bunga-papan')->first();

        $this->assertNotNull($category);
        $createResponse->assertRedirect(route('admin.categories.index'));

        $flower = Flower::factory()->create(['category_id' => $category->id]);

        $blockedDelete = $this->actingAs($admin)
            ->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $category));

        $blockedDelete->assertRedirect(route('admin.categories.index'));
        $blockedDelete->assertSessionHas('error');
        $this->assertModelExists($category);

        $flower->delete();

        $allowedDelete = $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category));

        $allowedDelete->assertRedirect(route('admin.categories.index'));
        $this->assertModelMissing($category);
    }

    public function test_admin_cancelling_order_restores_flower_stock_and_reactivating_deducts_it(): void
    {
        $admin = User::factory()->admin()->create();
        $flower = Flower::factory()->create(['stock' => 5]);
        $order = Order::factory()->create(['status' => Order::STATUS_PENDING]);

        OrderItem::query()->create([
            'order_id' => $order->id,
            'flower_id' => $flower->id,
            'flower_name' => $flower->name,
            'unit_price' => $flower->price,
            'quantity' => 2,
            'subtotal' => $flower->price * 2,
        ]);

        $cancelResponse = $this->actingAs($admin)
            ->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => Order::STATUS_CANCELLED,
            ]);

        $cancelResponse->assertRedirect(route('admin.orders.show', $order));
        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(7, $flower->fresh()->stock);

        $reactivateResponse = $this->actingAs($admin)
            ->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => Order::STATUS_PROCESSING,
            ]);

        $reactivateResponse->assertRedirect(route('admin.orders.show', $order));
        $this->assertSame(Order::STATUS_PROCESSING, $order->fresh()->status);
        $this->assertSame(5, $flower->fresh()->stock);
    }

    public function test_dashboard_renders_admin_and_customer_views_appropriately(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        Order::factory()->create([
            'user_id' => $customer->id,
            'order_number' => 'FLR-CUST-99',
        ]);

        $adminResponse = $this->actingAs($admin)->get(route('dashboard'));
        $adminResponse->assertOk();
        $adminResponse->assertSee('Ringkasan Toko Bunga');

        $customerResponse = $this->actingAs($customer)->get(route('dashboard'));
        $customerResponse->assertOk();
        $customerResponse->assertSee('Riwayat Pesanan Saya');
        $customerResponse->assertSee('FLR-CUST-99');
    }
}
