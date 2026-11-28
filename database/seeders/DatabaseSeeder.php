<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Flower;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $demoCustomer = User::query()->updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => 'password',
            ],
        );
        $demoCustomer->role = User::ROLE_CUSTOMER;
        $demoCustomer->save();

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@rifdaflorist.test'],
            [
                'name' => 'Admin Rifda Florist',
                'password' => 'password',
            ],
        );
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        $categoriesData = [
            [
                'name' => 'Buket Mawar',
                'slug' => 'buket-mawar',
                'description' => 'Rangkaian mawar segar pilihan untuk momen romantis, hari jadi, dan ungkapan kasih.',
            ],
            [
                'name' => 'Buket Wisuda',
                'slug' => 'buket-wisuda',
                'description' => 'Buket ceria dengan bunga matahari, pompom, dan warna cerah untuk merayakan kelulusan.',
            ],
            [
                'name' => 'Bunga Meja & Vas',
                'slug' => 'bunga-meja-vas',
                'description' => 'Rangkaian bunga segar lengkap dengan vas keramik elegan untuk mempercantik ruangan.',
            ],
            [
                'name' => 'Bloom Box & Hadiah',
                'slug' => 'bloom-box-hadiah',
                'description' => 'Rangkaian bunga premium dalam kotak eksklusif untuk ucapan selamat dan bingkisan spesial.',
            ],
            [
                'name' => 'Bunga Kering & Anggrek',
                'slug' => 'bunga-kering-anggrek',
                'description' => 'Keindahan tahan lama dari bunga kering artistik hingga anggrek bulan dalam pot.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                $cat,
            );
        }

        $flowersData = [
            [
                'category_id' => $categories['buket-mawar']->id,
                'name' => 'Crimson Velvet Rose',
                'slug' => 'crimson-velvet-rose',
                'subtitle' => '12 tangkai mawar merah segar & baby breath',
                'description' => 'Dirangkai dengan 12 tangkai mawar merah grade A berpadu baby breath putih lembut dan dedaunan segar, cocok untuk momen romantis maupun perayaan istimewa.',
                'price' => 285000,
                'stock' => 15,
                'image_path' => 'images/flowers/crimson-rose.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['buket-mawar']->id,
                'name' => 'Pastel Peony Blush',
                'slug' => 'pastel-peony-blush',
                'subtitle' => 'Peony merah muda lembut & baby breath',
                'description' => 'Perpaduan romantis peony merah muda pastel, mawar semak, dan baby breath putih yang anggun. Cocok untuk hadiah ulang tahun, lamaran, maupun kejutan manis.',
                'price' => 365000,
                'stock' => 10,
                'image_path' => 'images/flowers/pastel-peony.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['buket-wisuda']->id,
                'name' => 'Sunflower Joy Bouquet',
                'slug' => 'sunflower-joy-bouquet',
                'subtitle' => '3 bunga matahari cerah & chamomile putih',
                'description' => 'Buket penuh semangat dengan 3 tangkai bunga matahari mekar sempurna, chamomile putih, dan daun eucalyptus dalam balutan kertas kraft natural serta pita hijau sage.',
                'price' => 195000,
                'stock' => 20,
                'image_path' => 'images/flowers/sunflower-joy.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['bunga-meja-vas']->id,
                'name' => 'Casablanca White Lily Vase',
                'slug' => 'casablanca-white-lily-vase',
                'subtitle' => 'Lily putih wangi dalam vas kaca elegan',
                'description' => 'Rangkaian bunga lily Casablanca putih bersih yang harum menenangkan, tertata rapi bersama dedaunan hijau segar dalam vas kaca minimalis siap pajang di meja tamu atau kantor.',
                'price' => 420000,
                'stock' => 8,
                'image_path' => 'images/flowers/white-lily-vase.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['bloom-box-hadiah']->id,
                'name' => 'Royal Hydrangea Bouquet',
                'slug' => 'royal-hydrangea-bouquet',
                'subtitle' => 'Hydrangea ungu-biru lembut dengan pita satin',
                'description' => 'Rangkaian penuh bunga hydrangea ungu-biru yang rimbun dan elegan, diikat rapi dengan pita satin ungu mengilap untuk hadiah spesial maupun ucapan selamat.',
                'price' => 450000,
                'stock' => 7,
                'image_path' => 'images/flowers/royal-hydrangea.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['bunga-kering-anggrek']->id,
                'name' => 'Rustic Dried Lavender',
                'slug' => 'rustic-dried-lavender',
                'subtitle' => 'Ikatan lavender kering wangi alami tahan lama',
                'description' => 'Buket bunga kering estetik dari tangkai lavender pilihan yang diikat tali rami natural. Aromanya menenangkan dan tahan berbulan-bulan sebagai dekorasi.',
                'price' => 235000,
                'stock' => 12,
                'image_path' => 'images/flowers/dried-lavender.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['bunga-kering-anggrek']->id,
                'name' => 'Anggrek Bulan Putih Eksklusif',
                'slug' => 'anggrek-bulan-putih-eksklusif',
                'subtitle' => 'Anggrek Phalaenopsis putih dalam pot keramik',
                'description' => 'Tanaman anggrek bulan putih bermekaran indah dalam pot keramik putih minimalis. Pilihan berkelas untuk ucapan pembukaan toko maupun dekorasi ruang tamu.',
                'price' => 540000,
                'stock' => 6,
                'image_path' => 'images/flowers/orchid-gift.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['buket-wisuda']->id,
                'name' => 'Spring Tulip Bouquet',
                'slug' => 'spring-tulip-bouquet',
                'subtitle' => 'Rangkaian tulip warna cerah penuh semangat',
                'description' => 'Perpaduan segar tulip merah, kuning, dan merah muda pastel yang membawa energi ceria untuk sahabat dan keluarga di hari kelulusan atau ulang tahun.',
                'price' => 310000,
                'stock' => 14,
                'image_path' => 'images/flowers/spring-tulips.jpg',
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        $seededFlowers = [];
        foreach ($flowersData as $flowerData) {
            $seededFlowers[$flowerData['slug']] = Flower::query()->updateOrCreate(
                ['slug' => $flowerData['slug']],
                $flowerData,
            );
        }

        // Sample order for demo customer so dashboard shows realistic order tracking
        $sampleOrder = Order::query()->firstOrCreate(
            ['order_number' => 'FLR-SAMPLE-0001'],
            [
                'user_id' => $demoCustomer->id,
                'customer_name' => $demoCustomer->name,
                'customer_phone' => '081234567890',
                'delivery_address' => 'Jl. Melati Indah No. 24, Bandung',
                'delivery_date' => now()->addDay()->toDateString(),
                'greeting_card' => 'Selamat merayakan hari bahagiamu! Semoga selalu mekar dan penuh sukacita.',
                'payment_method' => 'transfer_bca',
                'status' => Order::STATUS_PROCESSING,
                'total_amount' => 480000,
            ],
        );

        if ($sampleOrder->wasRecentlyCreated) {
            $rose = $seededFlowers['crimson-velvet-rose'];
            $sunflower = $seededFlowers['sunflower-joy-bouquet'];

            OrderItem::query()->create([
                'order_id' => $sampleOrder->id,
                'flower_id' => $rose->id,
                'flower_name' => $rose->name,
                'unit_price' => $rose->price,
                'quantity' => 1,
                'subtotal' => $rose->price,
            ]);

            OrderItem::query()->create([
                'order_id' => $sampleOrder->id,
                'flower_id' => $sunflower->id,
                'flower_name' => $sunflower->name,
                'unit_price' => $sunflower->price,
                'quantity' => 1,
                'subtotal' => $sunflower->price,
            ]);
        }
    }
}
