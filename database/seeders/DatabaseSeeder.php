<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Member;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database safely without wiping existing records.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@zulmarket.com'],
            [
                'name' => 'Zulfani Zahran',
                'role' => 'admin',
                'phone' => '081234567890',
                'is_active' => true,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $kasir = User::firstOrCreate(
            ['email' => 'kasir@zulmarket.com'],
            [
                'name' => 'Kasir ZulMarket',
                'role' => 'kasir',
                'phone' => '081298765432',
                'is_active' => true,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $categoriesData = [
            ['name' => 'Makanan', 'icon' => 'bi-egg-fried', 'color' => 'warning', 'description' => 'Menu makanan berat dan hidangan hangat'],
            ['name' => 'Minuman', 'icon' => 'bi-cup-straw', 'color' => 'info', 'description' => 'Aneka minuman segar dan kopi'],
            ['name' => 'Snack & Cemilan', 'icon' => 'bi-cookie', 'color' => 'success', 'description' => 'Makanan ringan dan jajanan'],
            ['name' => 'Elektronik', 'icon' => 'bi-laptop', 'color' => 'primary', 'description' => 'Perangkat komputer dan aksesoris'],
            ['name' => 'Kebutuhan Harian', 'icon' => 'bi-basket', 'color' => 'secondary', 'description' => 'Produk kebutuhan sehari-hari'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = Category::firstOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'icon' => $cat['icon'],
                    'color' => $cat['color'],
                    'is_active' => true,
                ]
            );
        }

        // Enrich existing products without category/SKU
        Product::whereNull('category_id')->get()->each(function (Product $product) use ($categories): void {
            $product->update([
                'category_id' => $categories['Makanan']->id,
                'sku' => $product->sku ?: 'PRD-'.str_pad((string) $product->id, 4, '0', STR_PAD_LEFT),
                'description' => $product->description ?: 'Produk unggulan ZulMarket',
                'is_active' => true,
            ]);
        });

        $sampleProducts = [
            [
                'name' => 'Es Teh Manis',
                'sku' => 'MNM-0001',
                'category_id' => $categories['Minuman']->id,
                'description' => 'Teh melati segar dengan es batu dan gula asli.',
                'price' => 5000,
                'stock' => 60,
                'image' => 'assets/assets/img/prod-1.jpg',
            ],
            [
                'name' => 'Kopi Susu Gula Aren',
                'sku' => 'MNM-0002',
                'category_id' => $categories['Minuman']->id,
                'description' => 'Espresso arabika dengan susu segar dan gula aren.',
                'price' => 18000,
                'stock' => 35,
                'image' => 'assets/assets/img/prod-2.jpg',
            ],
            [
                'name' => 'Keripik Singkong Balado',
                'sku' => 'SNK-0001',
                'category_id' => $categories['Snack & Cemilan']->id,
                'description' => 'Keripik singkong renyah rasa balado pedas manis.',
                'price' => 12000,
                'stock' => 8,
                'image' => 'assets/assets/img/prod-3.jpg',
            ],
            [
                'name' => 'Air Mineral 600ml',
                'sku' => 'MNM-0003',
                'category_id' => $categories['Minuman']->id,
                'description' => 'Air mineral botol kemasan praktis 600ml.',
                'price' => 4000,
                'stock' => 120,
                'image' => 'assets/assets/img/prod-4.jpg',
            ],
            [
                'name' => 'Mouse Wireless Ergonomis',
                'sku' => 'ELK-0001',
                'category_id' => $categories['Elektronik']->id,
                'description' => 'Mouse nirkabel presisi tinggi untuk kerja dan gaming.',
                'price' => 145000,
                'stock' => 5,
                'image' => 'assets/assets/img/prod-5.jpg',
            ],
        ];

        foreach ($sampleProducts as $item) {
            Product::firstOrCreate(
                ['sku' => $item['sku']],
                array_merge($item, ['is_active' => true])
            );
        }

        if (Member::count() === 0) {
            Member::create([
                'name' => 'Zulfani Z',
                'email' => 'zulfanxq@gmail.com',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 12',
                'status' => 'active',
            ]);
            Member::create([
                'name' => 'Farisz',
                'email' => 'fariz@gmail.com',
                'phone' => '089976554321',
                'address' => 'Jl. Sudirman No. 8',
                'status' => 'active',
            ]);
        }

        if (Order::count() === 0) {
            $members = Member::all();
            $products = Product::take(5)->get();

            if ($products->isNotEmpty()) {
                $sampleOrders = [
                    ['days_ago' => 4, 'method' => 'cash', 'member' => $members->first(), 'user' => $admin, 'discount' => 0],
                    ['days_ago' => 2, 'method' => 'qris', 'member' => $members->last(), 'user' => $kasir, 'discount' => 5],
                    ['days_ago' => 1, 'method' => 'transfer', 'member' => null, 'user' => $kasir, 'discount' => 0],
                    ['days_ago' => 0, 'method' => 'cash', 'member' => $members->first(), 'user' => $admin, 'discount' => 10],
                ];

                foreach ($sampleOrders as $index => $spec) {
                    $picked = $products->slice($index % max(1, $products->count() - 1), 2);
                    if ($picked->isEmpty()) {
                        $picked = $products->take(1);
                    }

                    $subtotal = 0;
                    foreach ($picked as $p) {
                        $subtotal += $p->price * 2;
                    }

                    $discountAmount = (int) round($subtotal * ($spec['discount'] / 100));
                    $total = max(0, $subtotal - $discountAmount);
                    $createdAt = now()->subDays($spec['days_ago'])->setHour(10 + $index * 2);

                    $order = Order::create([
                        'invoice_number' => 'INV-'.$createdAt->format('Ymd').'-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                        'user_id' => $spec['user']->id,
                        'member_id' => $spec['member']?->id,
                        'subtotal' => $subtotal,
                        'discount_percent' => $spec['discount'],
                        'discount_amount' => $discountAmount,
                        'tax_percent' => 0,
                        'tax_amount' => 0,
                        'total_amount' => $total,
                        'payment_method' => $spec['method'],
                        'paid_amount' => $total,
                        'change_amount' => 0,
                        'status' => 'completed',
                        'notes' => 'Transaksi sample awal',
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);

                    foreach ($picked as $p) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $p->id,
                            'product_name' => $p->name,
                            'product_sku' => $p->sku,
                            'price' => $p->price,
                            'quantity' => 2,
                            'subtotal' => $p->price * 2,
                            'created_at' => $createdAt,
                            'updated_at' => $createdAt,
                        ]);
                    }
                }
            }
        }
    }
}
