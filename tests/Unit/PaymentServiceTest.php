<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\PaymentGateways\Gateways\PayPalGateway;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    private PaymentService $paymentService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->paymentService = app(PaymentService::class);
    }

    /**
     * Test processing payment successfully.
     */
    public function test_process_payment_successfully(): void
    {
        $order = Order::factory()->confirmed()->create(['total_amount' => 100.00]);

        $gateway = PaymentGateway::create([
            'name' => 'PayPal',
            'class_name' => PayPalGateway::class,
            'is_active' => true,
            'config' => [
                'client_id' => 'test_client_id',
                'client_secret' => 'test_client_secret',
            ],
            'description' => 'PayPal gateway',
        ]);

        $data = [
            'order_id' => $order->id,
            'payment_gateway_id' => $gateway->id,
            'payment_method' => 'paypal',
        ];

        $result = $this->paymentService->processPayment($data);

        $this->assertInstanceOf(Payment::class, $result);
        $this->assertEquals($order->id, $result->order_id);
        $this->assertEquals(100.00, $result->amount);
    }

    /**
     * Test cannot process payment for non-confirmed order.
     */
    public function test_cannot_process_payment_for_non_confirmed_order(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::PENDING]);

        $gateway = PaymentGateway::create([
            'name' => 'PayPal',
            'class_name' => PayPalGateway::class,
            'is_active' => true,
            'config' => [
                'client_id' => 'test_client_id',
                'client_secret' => 'test_client_secret',
            ],
            'description' => 'PayPal gateway',
        ]);

        $this->expectException(ValidationException::class);

        $this->paymentService->processPayment([
            'order_id' => $order->id,
            'payment_gateway_id' => $gateway->id,
            'payment_method' => 'paypal',
        ]);
    }

    /**
     * Test cannot process payment for order with existing successful payment.
     */
    public function test_cannot_process_payment_for_order_with_successful_payment(): void
    {
        $order = Order::factory()->confirmed()->create();
        Payment::factory()->successful()->create(['order_id' => $order->id]);

        $gateway = PaymentGateway::create([
            'name' => 'PayPal',
            'class_name' => PayPalGateway::class,
            'is_active' => true,
            'config' => [
                'client_id' => 'test_client_id',
                'client_secret' => 'test_client_secret',
            ],
            'description' => 'PayPal gateway',
        ]);

        $this->expectException(ValidationException::class);

        $this->paymentService->processPayment([
            'order_id' => $order->id,
            'payment_gateway_id' => $gateway->id,
            'payment_method' => 'paypal',
        ]);
    }

    /**
     * Test cannot process payment when gateway is not available.
     */
    public function test_cannot_process_payment_when_gateway_not_available(): void
    {
        $order = Order::factory()->confirmed()->create();

        $gateway = PaymentGateway::create([
            'name' => 'PayPal',
            'class_name' => PayPalGateway::class,
            'is_active' => true,
            'config' => [], // Empty config makes gateway unavailable
            'description' => 'PayPal gateway',
        ]);

        $this->expectException(ValidationException::class);

        $this->paymentService->processPayment([
            'order_id' => $order->id,
            'payment_gateway_id' => $gateway->id,
            'payment_method' => 'paypal',
        ]);
    }
}
