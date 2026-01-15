<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test order has payments relationship.
     */
    public function test_order_has_payments_relationship(): void
    {
        $order = Order::factory()->create();
        Payment::factory()->count(3)->create(['order_id' => $order->id]);

        $this->assertCount(3, $order->payments);
    }

    /**
     * Test order has items relationship.
     */
    public function test_order_has_items_relationship(): void
    {
        $order = Order::factory()->create();
        OrderItem::factory()->count(2)->create(['order_id' => $order->id]);

        $this->assertCount(2, $order->items);
    }

    /**
     * Test order belongs to user.
     */
    public function test_order_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $this->assertEquals($user->id, $order->user->id);
    }

    /**
     * Test hasPayments returns true when order has payments.
     */
    public function test_has_payments_returns_true_when_order_has_payments(): void
    {
        $order = Order::factory()->create();
        Payment::factory()->create(['order_id' => $order->id]);

        $this->assertTrue($order->hasPayments());
    }

    /**
     * Test hasPayments returns false when order has no payments.
     */
    public function test_has_payments_returns_false_when_order_has_no_payments(): void
    {
        $order = Order::factory()->create();

        $this->assertFalse($order->hasPayments());
    }

    /**
     * Test canBeDeleted returns false when order has payments.
     */
    public function test_can_be_deleted_returns_false_when_order_has_payments(): void
    {
        $order = Order::factory()->create();
        Payment::factory()->create(['order_id' => $order->id]);

        $this->assertFalse($order->canBeDeleted());
    }

    /**
     * Test canBeDeleted returns true when order has no payments.
     */
    public function test_can_be_deleted_returns_true_when_order_has_no_payments(): void
    {
        $order = Order::factory()->create();

        $this->assertTrue($order->canBeDeleted());
    }

    /**
     * Test calculateTotal calculates correct total from items.
     */
    public function test_calculate_total_calculates_correct_total_from_items(): void
    {
        $order = Order::factory()->create(['total_amount' => 0]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'quantity' => 2,
            'price' => 10.00,
            'subtotal' => 20.00,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'quantity' => 3,
            'price' => 15.00,
            'subtotal' => 45.00,
        ]);

        $total = $order->calculateTotal();

        $this->assertEquals(65.00, $total);
        $this->assertEquals(65.00, $order->fresh()->total_amount);
    }
}
