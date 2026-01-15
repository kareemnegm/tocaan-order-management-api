<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->token = auth('api')->login($this->user);
    }

    /**
     * Test user can list orders.
     */
    public function test_user_can_list_orders(): void
    {
        Order::factory()->count(5)->create(['user_id' => $this->user->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/orders');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'data' => [
                        '*' => ['id', 'user_id', 'status', 'total_amount', 'address', 'phone'],
                    ],
                    'current_page',
                    'per_page',
                ],
            ]);
    }

    /**
     * Test user can filter orders by status.
     */
    public function test_user_can_filter_orders_by_status(): void
    {
        Order::factory()->confirmed()->create(['user_id' => $this->user->id]);
        Order::factory()->cancelled()->create(['user_id' => $this->user->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/orders?status=confirmed');

        $response->assertStatus(200);
        $data = $response->json('data.data');
        $this->assertNotEmpty($data);
        $this->assertEquals('confirmed', $data[0]['status']);
    }

    /**
     * Test user can create an order with valid data.
     */
    public function test_user_can_create_order_with_valid_data(): void
    {
        $orderData = [
            'address' => '123 Main St',
            'phone' => '1234567890',
            'items' => [
                [
                    'product_name' => 'Product 1',
                    'quantity' => 2,
                    'price' => 10.50,
                ],
                [
                    'product_name' => 'Product 2',
                    'quantity' => 1,
                    'price' => 25.00,
                ],
            ],
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/orders', $orderData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['id', 'user_id', 'status', 'total_amount', 'items'],
            ])
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'address' => '123 Main St',
            'status' => OrderStatus::PENDING->value,
        ]);

        // Verify total is calculated correctly
        $order = Order::latest()->first();
        $expectedTotal = (2 * 10.50) + (1 * 25.00);
        $this->assertEquals($expectedTotal, $order->total_amount);
    }

    /**
     * Test user cannot create order without address.
     */
    public function test_user_cannot_create_order_without_address(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/orders', [
            'phone' => '1234567890',
            'items' => [
                ['product_name' => 'Product 1', 'quantity' => 1, 'price' => 10.00],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['address']);
    }

    /**
     * Test user cannot create order without items.
     */
    public function test_user_cannot_create_order_without_items(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/orders', [
            'address' => '123 Main St',
            'phone' => '1234567890',
            'items' => [],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['items']);
    }

    /**
     * Test user can view a specific order.
     */
    public function test_user_can_view_specific_order(): void
    {
        $order = Order::factory()->create(['user_id' => $this->user->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson("/api/orders/{$order->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => ['id', 'user_id', 'status', 'total_amount'],
            ])
            ->assertJson(['data' => ['id' => $order->id]]);
    }

    /**
     * Test user cannot view non-existent order.
     */
    public function test_user_cannot_view_nonexistent_order(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/orders/99999');

        $response->assertStatus(404);
    }

    /**
     * Test user can update order without payments.
     */
    public function test_user_can_update_order_without_payments(): void
    {
        $order = Order::factory()->create(['user_id' => $this->user->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->putJson("/api/orders/{$order->id}", [
            'address' => 'Updated Address',
            'phone' => '9876543210',
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'address' => 'Updated Address',
        ]);
    }

    /**
     * Test user cannot update order with payments.
     */
    public function test_user_cannot_update_order_with_payments(): void
    {
        $order = Order::factory()->create(['user_id' => $this->user->id]);
        Payment::factory()->create(['order_id' => $order->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->putJson("/api/orders/{$order->id}", [
            'address' => 'Updated Address',
        ]);

        $response->assertStatus(422)
            ->assertJson(['success' => false]);
    }

    /**
     * Test user can delete order without payments.
     */
    public function test_user_can_delete_order_without_payments(): void
    {
        $order = Order::factory()->create(['user_id' => $this->user->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->deleteJson("/api/orders/{$order->id}");

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    /**
     * Test user cannot delete order with payments.
     */
    public function test_user_cannot_delete_order_with_payments(): void
    {
        $order = Order::factory()->create(['user_id' => $this->user->id]);
        Payment::factory()->create(['order_id' => $order->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->deleteJson("/api/orders/{$order->id}");

        $response->assertStatus(422)
            ->assertJson(['success' => false]);
    }

    /**
     * Test order total is calculated correctly.
     */
    public function test_order_total_is_calculated_correctly(): void
    {
        $orderData = [
            'address' => '123 Main St',
            'phone' => '1234567890',
            'items' => [
                ['product_name' => 'Product 1', 'quantity' => 3, 'price' => 10.00],
                ['product_name' => 'Product 2', 'quantity' => 2, 'price' => 15.00],
            ],
        ];

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/orders', $orderData);

        $order = Order::latest()->first();
        $expectedTotal = (3 * 10.00) + (2 * 15.00); // 60.00
        $this->assertEquals($expectedTotal, $order->total_amount);
    }
}
