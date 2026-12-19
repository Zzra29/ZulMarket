<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Member;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ZulMarketFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@zulmarket.com',
            'role' => 'admin',
            'is_active' => true,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
    }

    public function test_authentication_login_and_logout_flow(): void
    {
        $this->get('/login')->assertOk()->assertSee('ZulMarket');

        $this->post('/login', [
            'email' => 'admin@zulmarket.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'admin@zulmarket.com',
            'password' => 'password',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($this->admin);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::create([
            'name' => 'Inactive User',
            'email' => 'inactive@zulmarket.com',
            'role' => 'kasir',
            'is_active' => false,
            'password' => Hash::make('password'),
        ]);

        $this->post('/login', [
            'email' => 'inactive@zulmarket.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_dashboard_search_and_profile_pages_render_and_update(): void
    {
        $this->actingAs($this->admin);

        $this->get('/')->assertOk()->assertSee('Dashboard');
        $this->get('/search?q=bakso')->assertOk()->assertSee('Pencarian Global');
        $this->get('/profile')->assertOk()->assertSee($this->admin->email);

        $this->put('/profile', [
            'name' => 'Admin Updated',
            'email' => 'admin@zulmarket.com',
            'phone' => '08123456789',
        ])->assertRedirect('/profile');

        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
            'name' => 'Admin Updated',
            'phone' => '08123456789',
        ]);
    }

    public function test_members_full_crud_and_toggle_status(): void
    {
        $this->actingAs($this->admin);

        $this->get('/members')->assertOk();
        $this->get('/members/create')->assertOk();

        $this->post('/members', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081111222333',
            'address' => 'Jl. Mawar No. 1',
            'status' => 'active',
        ])->assertRedirect('/members');

        $member = Member::where('email', 'budi@example.com')->firstOrFail();

        $this->get("/members/{$member->id}")->assertOk()->assertSee('Budi Santoso');
        $this->get("/members/{$member->id}/edit")->assertOk();

        $this->put("/members/{$member->id}", [
            'name' => 'Budi Updated',
            'email' => 'budi@example.com',
            'phone' => '081111222333',
            'address' => 'Jl. Melati No. 2',
            'status' => 'inactive',
        ])->assertRedirect('/members');

        $this->assertDatabaseHas('members', ['id' => $member->id, 'name' => 'Budi Updated', 'status' => 'inactive']);

        $this->patch("/members/{$member->id}/toggle-status")->assertRedirect();
        $this->assertDatabaseHas('members', ['id' => $member->id, 'status' => 'active']);

        $this->delete("/members/{$member->id}")->assertRedirect('/members');
        $this->assertDatabaseMissing('members', ['id' => $member->id]);
    }

    public function test_categories_full_crud(): void
    {
        $this->actingAs($this->admin);

        $this->get('/categories')->assertOk();
        $this->get('/categories/create')->assertOk();

        $this->post('/categories', [
            'name' => 'Minuman Segar',
            'description' => 'Aneka minuman dingin',
            'icon' => 'bi-cup-straw',
            'color' => 'info',
            'is_active' => 1,
        ])->assertRedirect('/categories');

        $category = Category::where('name', 'Minuman Segar')->firstOrFail();
        $this->get("/categories/{$category->id}")->assertOk()->assertSee('Minuman Segar');
        $this->get("/categories/{$category->id}/edit")->assertOk();

        $this->put("/categories/{$category->id}", [
            'name' => 'Minuman Dingin',
            'description' => 'Updated desc',
            'icon' => 'bi-cup-straw',
            'color' => 'primary',
            'is_active' => 1,
        ])->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Minuman Dingin']);

        $this->delete("/categories/{$category->id}")->assertRedirect('/categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_products_full_crud_and_stock_adjustment(): void
    {
        $this->actingAs($this->admin);

        $category = Category::create([
            'name' => 'Makanan',
            'slug' => 'makanan',
            'icon' => 'bi-egg-fried',
            'color' => 'warning',
            'is_active' => true,
        ]);

        $this->get('/products')->assertOk();
        $this->get('/products/create')->assertOk();

        $this->post('/products', [
            'category_id' => $category->id,
            'name' => 'Nasi Goreng Spesial',
            'sku' => 'MKN-001',
            'description' => 'Nasi goreng enak',
            'price' => 25000,
            'stock' => 20,
            'is_active' => 1,
        ])->assertRedirect('/products');

        $product = Product::where('sku', 'MKN-001')->firstOrFail();
        $this->get("/products/{$product->id}")->assertOk()->assertSee('Nasi Goreng Spesial');
        $this->get("/products/{$product->id}/edit")->assertOk();

        $this->patch("/products/{$product->id}/adjust-stock", ['adjustment' => 5])->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 25]);

        $this->put("/products/{$product->id}", [
            'category_id' => $category->id,
            'name' => 'Nasi Goreng Jumbo',
            'sku' => 'MKN-001',
            'description' => 'Porsi jumbo',
            'price' => 30000,
            'stock' => 15,
            'is_active' => 1,
        ])->assertRedirect('/products');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Nasi Goreng Jumbo', 'price' => 30000]);

        $this->delete("/products/{$product->id}")->assertRedirect('/products');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_users_full_crud_and_self_delete_protection(): void
    {
        $this->actingAs($this->admin);

        $this->get('/users')->assertOk();
        $this->get('/users/create')->assertOk();

        $this->post('/users', [
            'name' => 'Kasir Baru',
            'email' => 'kasirbaru@zulmarket.com',
            'role' => 'kasir',
            'phone' => '081234000111',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'is_active' => 1,
        ])->assertRedirect('/users');

        $kasir = User::where('email', 'kasirbaru@zulmarket.com')->firstOrFail();
        $this->get("/users/{$kasir->id}")->assertOk()->assertSee('Kasir Baru');
        $this->get("/users/{$kasir->id}/edit")->assertOk();

        $this->put("/users/{$kasir->id}", [
            'name' => 'Kasir Edited',
            'email' => 'kasirbaru@zulmarket.com',
            'role' => 'admin',
            'is_active' => 1,
        ])->assertRedirect('/users');

        $this->assertDatabaseHas('users', ['id' => $kasir->id, 'name' => 'Kasir Edited', 'role' => 'admin']);

        // Cannot delete self
        $this->delete("/users/{$this->admin->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        $this->delete("/users/{$kasir->id}")->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['id' => $kasir->id]);
    }

    public function test_pos_order_checkout_history_receipt_and_cancel_restores_stock(): void
    {
        $this->actingAs($this->admin);

        $category = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'icon' => 'bi-cup-straw',
            'color' => 'info',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu',
            'sku' => 'KPI-01',
            'price' => 20000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $member = Member::create([
            'name' => 'Siti Member',
            'email' => 'siti@example.com',
            'status' => 'active',
        ]);

        $this->get('/transactions/order')->assertOk()->assertSee('Kopi Susu');

        // Reject insufficient stock
        $this->postJson('/transactions/order', [
            'member_id' => $member->id,
            'payment_method' => 'cash',
            'discount_percent' => 0,
            'tax_percent' => 0,
            'paid_amount' => 500000,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 50],
            ],
        ])->assertStatus(422);

        // Reject insufficient cash
        $this->postJson('/transactions/order', [
            'member_id' => $member->id,
            'payment_method' => 'cash',
            'discount_percent' => 0,
            'tax_percent' => 0,
            'paid_amount' => 10000,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ])->assertStatus(422);

        // Valid checkout: 3 * 20000 = 60000, 10% disc = 6000 => 54000, paid 60000 => change 6000
        $res = $this->postJson('/transactions/order', [
            'member_id' => $member->id,
            'payment_method' => 'cash',
            'discount_percent' => 10,
            'tax_percent' => 0,
            'paid_amount' => 60000,
            'notes' => 'Less sugar',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ]);

        $res->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('order.subtotal', 60000)
            ->assertJsonPath('order.discount_amount', 6000)
            ->assertJsonPath('order.total_amount', 54000)
            ->assertJsonPath('order.change_amount', 6000);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 7]);

        $order = Order::firstOrFail();

        $this->get('/transactions/history')->assertOk()->assertSee($order->invoice_number);
        $this->get("/transactions/{$order->id}")->assertOk()->assertSee($order->invoice_number);
        $this->get("/transactions/{$order->id}/receipt")->assertOk()->assertSee($order->invoice_number);

        // Cancel restores stock
        $this->patch("/transactions/{$order->id}/cancel")->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 10]);
    }

    public function test_reports_pages_and_csv_exports(): void
    {
        $this->actingAs($this->admin);

        $this->get('/reports/transactions')->assertOk()->assertSee('Reports: Transactions');
        $this->get('/reports/products')->assertOk()->assertSee('Reports: Products');
        $this->get('/reports/members')->assertOk()->assertSee('Reports: Members');

        $csvTx = $this->get('/reports/transactions?export=csv');
        $csvTx->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvTx->headers->get('content-type'));

        $csvProd = $this->get('/reports/products?export=csv');
        $csvProd->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvProd->headers->get('content-type'));

        $csvMem = $this->get('/reports/members?export=csv');
        $csvMem->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvMem->headers->get('content-type'));
    }
}
