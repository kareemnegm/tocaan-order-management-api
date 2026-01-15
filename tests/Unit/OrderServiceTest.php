<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    private OrderService $orderService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderService = app(OrderService::class);
    }

    /**
     * Test creating an order successfully.
     */
    public function test_create_order_successfully(): void
    {
        $user = User::factory()->create();

        $data = [
            'address' => '123 Main St',
            'phone' => '1234567890',
            'items' => [
                ['product_name' => 'Product 1', 'quantity' => 2, 'price' => 10.00],
            ],
        ];

        $result = $this->orderService->createOrder($user, $data);

        $this->assertInstanceOf(Order::class, $result);
        $this->assertEquals($user->id, $result->user_id);
        $this->assertEquals(20.00, $result->total_amount);
    }

    /**
     * Test updating an order without payments.
     */
    public function test_update_order_without_payments(): void
    {
        $order = Order::factory()->create();

        $result = $this->orderService->updateOrder($order->id, ['address' => 'New Address']);

        $this->assertInstanceOf(Order::class, $result);
        $this->assertEquals('New Address', $result->address);
    }

    /**
     * Test cannot update order with payments.
     */
    public function test_cannot_update_order_with_payments(): void
    {
        $order = Order::factory()->create();
        Payment::factory()->create(['order_id' => $order->id]);

        $this->expectException(ValidationException::class);

        $this->orderService->updateOrder($order->id, ['address' => 'New Address']);
    }

    /**
     * Test deleting an order without payments.
     */
    public function test_delete_order_without_payments(): void
    {
        $order = Order::factory()->create();

        $result = $this->orderService->deleteOrder($order->id);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    /**
     * Test cannot delete order with payments.
     */
    public function test_cannot_delete_order_with_payments(): void
    {
        $order = Order::factory()->create();
        Payment::factory()->create(['order_id' => $order->id]);

        $this->expectException(ValidationException::class);

        $this->orderService->deleteOrder($order->id);
    }

    /**
     * Test get order or fail throws exception when not found.
     */
    public function test_get_order_or_fail_throws_exception_when_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->orderService->getOrderOrFail(999);
    }
}
