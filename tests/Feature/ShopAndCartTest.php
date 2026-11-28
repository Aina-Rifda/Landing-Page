<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Flower;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopAndCartTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_active_featured_flowers_only(): void
    {
        $category = Category::factory()->create(['name' => 'Buket Mawar']);
        $featured = Flower::factory()->featured()->create([
            'category_id' => $category->id,
            'name' => 'Mawar Merah Spesial',
            'is_active' => true,
        ]);
        $inactive = Flower::factory()->featured()->create([
            'category_id' => $category->id,
            'name' => 'Bunga Nonaktif',
            'is_active' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee($featured->name);
        $response->assertDontSee($inactive->name);
    }

    public function test_catalog_filters_by_category_and_search_keyword(): void
    {
        $roseCategory = Category::factory()->create(['name' => 'Mawar', 'slug' => 'mawar']);
        $gradCategory = Category::factory()->create(['name' => 'Wisuda', 'slug' => 'wisuda']);

        $rose = Flower::factory()->create([
            'category_id' => $roseCategory->id,
            'name' => 'Crimson Rose',
        ]);
        $sunflower = Flower::factory()->create([
            'category_id' => $gradCategory->id,
            'name' => 'Sunflower Joy',
        ]);

        $response = $this->get(route('shop.catalog', [
            'category' => 'mawar',
            'search' => 'Crimson',
        ]));

        $response->assertOk();
        $response->assertSee($rose->name);
        $response->assertDontSee($sunflower->name);
    }

    public function test_flower_detail_returns_not_found_for_inactive_flower(): void
    {
        $inactiveFlower = Flower::factory()->create(['is_active' => false]);

        $response = $this->get(route('shop.show', $inactiveFlower->slug));

        $response->assertNotFound();
    }

    public function test_visitor_can_add_update_and_remove_flower_in_cart(): void
    {
        $flower = Flower::factory()->create([
            'name' => 'Peony Blush',
            'price' => 250000,
            'stock' => 5,
        ]);

        $addResponse = $this->from(route('shop.show', $flower->slug))
            ->post(route('cart.store', $flower), ['quantity' => 2]);

        $addResponse->assertRedirect(route('shop.show', $flower->slug));
        $this->assertSame([
            $flower->id => 2,
        ], session('florist_cart'));

        $updateResponse = $this->patch(route('cart.update', $flower), ['quantity' => 10]);

        $updateResponse->assertRedirect(route('cart.index'));
        $this->assertSame([
            $flower->id => 5,
        ], session('florist_cart'));

        $cartPage = $this->get(route('cart.index'));
        $cartPage->assertOk();
        $cartPage->assertSee('Peony Blush');
        $cartPage->assertSee('Rp 1.250.000');

        $deleteResponse = $this->delete(route('cart.destroy', $flower));

        $deleteResponse->assertRedirect(route('cart.index'));
        $this->assertSame([], session('florist_cart'));
    }

    public function test_out_of_stock_flower_cannot_be_added_to_cart(): void
    {
        $flower = Flower::factory()->outOfStock()->create();

        $response = $this->from(route('shop.catalog'))
            ->post(route('cart.store', $flower), ['quantity' => 1]);

        $response->assertRedirect(route('shop.catalog'));
        $response->assertSessionHas('error');
        $this->assertNull(session('florist_cart'));
    }
}
