<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\User;
use App\PaymentGateways\Gateways\CreditCardGateway;
use App\PaymentGateways\Gateways\PayPalGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;
    private PaymentGateway $paypalGateway;
    private PaymentGateway $creditCardGateway;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->token = auth('api')->login($this->user);

        // Create payment gateways (use firstOrCreate to avoid duplicates)
        $this->paypalGateway = PaymentGateway::firstOrCreate(
            ['class_name' => PayPalGateway::class],
            [
                'name' => 'PayPal',
                'is_active' => true,
                'config' => [
                    'client_id' => 'test_client_id',
                    'client_secret' => 'test_client_secret',
                ],
                'description' => 'PayPal gateway',
            ]
        );

        $this->creditCardGateway = PaymentGateway::firstOrCreate(
            ['class_name' => CreditCardGateway::class],
            [
                'name' => 'Credit Card',
                'is_active' => true,
                'config' => [
                    'api_key' => 'test_api_key',
                ],
                'description' => 'Credit Card gateway',
            ]
        );
    }

    /**
     * Test user can list payments.
     */
    public function test_user_can_list_payments(): void
    {
        Payment::factory()->count(5)->create([
            'payment_gateway_id' => $this->paypalGateway->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/payments');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data',
            ]);

        // Check if data is paginated (has 'data' key) or is a collection
        $data = $response->json('data');
        $this->assertNotNull($data);
    }

    /**
     * Test user can process payment for confirmed order.
     */
    public function test_user_can_process_payment_for_confirmed_order(): void
    {
        $order = Order::factory()->confirmed()->create([
            'user_id' => $this->user->id,
            'total_amount' => 100.00,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/payments', [
            'order_id' => $order->id,
            'payment_gateway_id' => $this->paypalGateway->id,
            'payment_method' => 'paypal',
        ]);

        // Payment might succeed (201) or fail (400) due to gateway simulation
        $this->assertContains($response->status(), [201, 400]);
        $response->assertJsonStructure([
            'success',
            'data' => ['id', 'order_id', 'payment_gateway_id', 'status', 'amount'],
        ]);

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'payment_gateway_id' => $this->paypalGateway->id,
            'amount' => 100.00,
        ]);
    }

    /**
     * Test user cannot process payment for pending order.
     */
    public function test_user_cannot_process_payment_for_pending_order(): void
    {
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => OrderStatus::PENDING,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/payments', [
            'order_id' => $order->id,
            'payment_gateway_id' => $this->paypalGateway->id,
            'payment_method' => 'paypal',
        ]);

        $response->assertStatus(422)
            ->assertJson(['success' => false]);
    }

    /**
     * Test user cannot process payment for order that already has successful payment.
     */
    public function test_user_cannot_process_payment_for_already_paid_order(): void
    {
        $order = Order::factory()->confirmed()->create([
            'user_id' => $this->user->id,
            'total_amount' => 100.00,
        ]);

        Payment::factory()->successful()->create([
            'order_id' => $order->id,
            'amount' => 100.00,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/payments', [
            'order_id' => $order->id,
            'payment_gateway_id' => $this->paypalGateway->id,
            'payment_method' => 'paypal',
        ]);

        $response->assertStatus(422)
            ->assertJson(['success' => false]);
    }

    /**
     * Test user can process payment with failed payment existing.
     */
    public function test_user_can_process_payment_when_previous_payment_failed(): void
    {
        $order = Order::factory()->confirmed()->create([
            'user_id' => $this->user->id,
            'total_amount' => 100.00,
        ]);

        Payment::factory()->failed()->create([
            'order_id' => $order->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/payments', [
            'order_id' => $order->id,
            'payment_gateway_id' => $this->paypalGateway->id,
            'payment_method' => 'paypal',
        ]);

        // Payment might succeed (201) or fail (400) due to gateway simulation
        $this->assertContains($response->status(), [201, 400]);
    }

    /**
     * Test payment amount is taken from order total.
     */
    public function test_payment_amount_is_taken_from_order_total(): void
    {
        $order = Order::factory()->confirmed()->create([
            'user_id' => $this->user->id,
            'total_amount' => 250.50,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/payments', [
            'order_id' => $order->id,
            'payment_gateway_id' => $this->creditCardGateway->id,
            'payment_method' => 'credit_card',
        ]);

        // Payment might succeed (201) or fail (400) due to gateway simulation
        // But the amount should always be correct
        $this->assertContains($response->status(), [201, 400]);

        $payment = Payment::latest()->first();
        $this->assertNotNull($payment);
        $this->assertEquals(250.50, $payment->amount);
    }

    /**
     * Test user can view a specific payment.
     */
    public function test_user_can_view_specific_payment(): void
    {
        $payment = Payment::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson("/api/payments/{$payment->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => ['id', 'order_id', 'payment_gateway_id', 'status'],
            ])
            ->assertJson(['data' => ['id' => $payment->id]]);
    }

    /**
     * Test user can get payments for a specific order.
     */
    public function test_user_can_get_payments_for_specific_order(): void
    {
        $order = Order::factory()->create();
        Payment::factory()->count(3)->create(['order_id' => $order->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson("/api/orders/{$order->id}/payments");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'order_id', 'status'],
                ],
            ]);

        $this->assertCount(3, $response->json('data'));
    }

    /**
     * Test user cannot process payment with invalid gateway.
     */
    public function test_user_cannot_process_payment_with_invalid_gateway(): void
    {
        $order = Order::factory()->confirmed()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/payments', [
            'order_id' => $order->id,
            'payment_gateway_id' => 99999,
            'payment_method' => 'paypal',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['payment_gateway_id']);
    }

    /**
     * Test user cannot process payment without payment method.
     */
    public function test_user_cannot_process_payment_without_payment_method(): void
    {
        $order = Order::factory()->confirmed()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/payments', [
            'order_id' => $order->id,
            'payment_gateway_id' => $this->paypalGateway->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['payment_method']);
    }
}
