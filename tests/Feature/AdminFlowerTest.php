<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Flower;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFlowerTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_user_cannot_access_admin_flowers(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->get(route('admin.flowers.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_flower_with_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $image = UploadedFile::fake()->image('mawar.jpg', 600, 750);

        $storeResponse = $this->actingAs($admin)->post(route('admin.flowers.store'), [
            'category_id' => $category->id,
            'name' => 'Buket Mawar Elegan',
            'subtitle' => '15 tangkai segar',
            'description' => 'Buket spesial dengan mawar merah segar.',
            'price' => 320000,
            'stock' => 12,
            'image' => $image,
            'is_featured' => '1',
            'is_active' => '1',
        ]);

        $flower = Flower::query()->first();

        $this->assertNotNull($flower);
        $storeResponse->assertRedirect(route('admin.flowers.index'));
        $this->assertSame('buket-mawar-elegan', $flower->slug);
        $this->assertTrue($flower->is_featured);
        $this->assertTrue($flower->is_active);
        Storage::disk('public')->assertExists($flower->image_path);

        $oldImagePath = $flower->image_path;

        $updateResponse = $this->actingAs($admin)->put(route('admin.flowers.update', $flower), [
            'category_id' => $category->id,
            'name' => 'Buket Mawar Premium',
            'subtitle' => '20 tangkai segar',
            'description' => 'Versi diperbarui dengan 20 tangkai mawar.',
            'price' => 390000,
            'stock' => 8,
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('admin.flowers.index'));
        $flower->refresh();
        $this->assertSame('Buket Mawar Premium', $flower->name);
        $this->assertFalse($flower->is_featured);
        $this->assertSame(390000, $flower->price);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.flowers.destroy', $flower));

        $deleteResponse->assertRedirect(route('admin.flowers.index'));
        $this->assertModelMissing($flower);
        Storage::disk('public')->assertMissing($oldImagePath);
    }

    public function test_admin_flower_store_validates_price_and_image_type(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $invalidFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->actingAs($admin)
            ->from(route('admin.flowers.create'))
            ->post(route('admin.flowers.store'), [
                'category_id' => $category->id,
                'name' => 'Bunga Test',
                'description' => 'Deskripsi valid.',
                'price' => 500,
                'stock' => -1,
                'image' => $invalidFile,
            ]);

        $response->assertRedirect(route('admin.flowers.create'));
        $response->assertSessionHasErrors(['price', 'stock', 'image']);
        $this->assertDatabaseCount('flowers', 0);
    }
}
