<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SellerOrderApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_approving_an_order_that_was_already_processed_returns_to_the_order_list(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $order = $this->orderForSeller($seller, ['status' => 'processing']);

        $this->actingAs($seller)
            ->from('/seller/orders')
            ->put(route('seller.orders.approve', $order))
            ->assertRedirect('/seller/orders')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
        ]);
    }

    public function test_an_order_with_a_pending_cancellation_cannot_be_approved(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $order = $this->orderForSeller($seller, ['cancellation_status' => 'pending']);

        $this->actingAs($seller)
            ->from('/seller/orders')
            ->put(route('seller.orders.approve', $order))
            ->assertRedirect('/seller/orders')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'pending_seller_approval',
            'cancellation_status' => 'pending',
        ]);
    }

    public function test_a_pending_cod_order_can_still_be_approved(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $order = $this->orderForSeller($seller);

        $this->actingAs($seller)
            ->from('/seller/orders')
            ->put(route('seller.orders.approve', $order))
            ->assertRedirect('/seller/orders')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
        ]);
    }

    private function orderForSeller(User $seller, array $overrides = []): Order
    {
        $buyer = User::factory()->create(['role' => 'buyer']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'name' => 'Test product',
            'price' => 100,
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = Order::create(array_merge([
            'buyer_id' => $buyer->id,
            'order_number' => 'TEST-'.Str::uuid(),
            'subtotal' => 100,
            'shipping_fee' => 0,
            'total' => 100,
            'status' => 'pending_seller_approval',
            'shipping_address' => 'Test address',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'cancellation_status' => null,
        ], $overrides));

        $order->items()->create([
            'product_id' => $product->id,
            'seller_id' => $seller->id,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price' => 100,
            'line_total' => 100,
        ]);

        return $order;
    }
}
