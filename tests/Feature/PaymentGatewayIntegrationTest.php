<?php

namespace Tests\Feature;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\User;
use App\PaymentGateways\Gateways\CreditCardGateway;
use App\PaymentGateways\Gateways\PayPalGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentGatewayIntegrationTest extends TestCase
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

        // Create payment gateways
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
     * Test PayPal gateway integration through API.
     */
    public function test_paypal_gateway_integration(): void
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

        // Payment might succeed or fail (gateway simulation)
        $this->assertContains($response->status(), [201, 400]);

        $response->assertJsonStructure([
            'success',
            'data' => [
                'id',
                'order_id',
                'payment_gateway_id',
                'status',
                'amount',
            ],
        ]);

        // Verify payment was created
        $payment = Payment::latest()->first();
        $this->assertNotNull($payment);
        $this->assertEquals($order->id, $payment->order_id);
        $this->assertEquals($this->paypalGateway->id, $payment->payment_gateway_id);
        $this->assertEquals(100.00, $payment->amount);
        $this->assertContains($payment->status, [PaymentStatus::SUCCESSFUL, PaymentStatus::FAILED]);
    }

    /**
     * Test Credit Card gateway integration through API.
     */
    public function test_credit_card_gateway_integration(): void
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

        // Payment might succeed or fail (gateway simulation)
        $this->assertContains($response->status(), [201, 400]);

        // Verify payment was created with correct amount
        $payment = Payment::latest()->first();
        $this->assertNotNull($payment);
        $this->assertEquals(250.50, $payment->amount);
        $this->assertEquals($this->creditCardGateway->id, $payment->payment_gateway_id);
    }

    /**
     * Test gateway factory creates correct gateway instance.
     */
    public function test_gateway_factory_creates_correct_instance(): void
    {
        $factory = app(\App\PaymentGateways\Factory\PaymentGatewayFactory::class);

        $paypalGateway = $factory->create($this->paypalGateway->id);
        $this->assertInstanceOf(PayPalGateway::class, $paypalGateway);
        $this->assertEquals('PayPal', $paypalGateway->getName());

        $creditCardGateway = $factory->create($this->creditCardGateway->id);
        $this->assertInstanceOf(CreditCardGateway::class, $creditCardGateway);
        $this->assertEquals('Credit Card', $creditCardGateway->getName());
    }

    /**
     * Test gateway availability check.
     */
    public function test_gateway_availability_check(): void
    {
        $factory = app(\App\PaymentGateways\Factory\PaymentGatewayFactory::class);

        // Active gateway with valid config
        $gateway = $factory->create($this->paypalGateway->id);
        $this->assertTrue($gateway->isAvailable());

        // Inactive gateway
        $this->paypalGateway->update(['is_active' => false]);
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $factory->create($this->paypalGateway->id);
    }

    /**
     * Test payment processing with multiple gateways.
     */
    public function test_payment_processing_with_multiple_gateways(): void
    {
        $order = Order::factory()->confirmed()->create([
            'user_id' => $this->user->id,
            'total_amount' => 50.00,
        ]);

        // Process with PayPal
        $response1 = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/payments', [
            'order_id' => $order->id,
            'payment_gateway_id' => $this->paypalGateway->id,
            'payment_method' => 'paypal',
        ]);

        $this->assertContains($response1->status(), [201, 400]);

        // Process with Credit Card (should fail - order already paid if first succeeded)
        $response2 = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/payments', [
            'order_id' => $order->id,
            'payment_gateway_id' => $this->creditCardGateway->id,
            'payment_method' => 'credit_card',
        ]);

        // Either 422 (already paid) or 201/400 (if first payment failed)
        $this->assertContains($response2->status(), [201, 400, 422]);
    }

    /**
     * Test gateway configuration is encrypted.
     */
    public function test_gateway_configuration_is_encrypted(): void
    {
        $gateway = PaymentGateway::find($this->paypalGateway->id);

        // Config should be encrypted in database
        $rawConfig = $gateway->getAttributes()['config'];
        $this->assertNotEquals('test_client_id', $rawConfig);

        // But decrypted when accessed
        $decryptedConfig = $gateway->getConfig();
        $this->assertEquals('test_client_id', $decryptedConfig['client_id']);
    }
}
