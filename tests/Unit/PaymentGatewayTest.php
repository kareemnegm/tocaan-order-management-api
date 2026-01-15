<?php

namespace Tests\Unit;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\PaymentGateways\Gateways\CreditCardGateway;
use App\PaymentGateways\Gateways\PayPalGateway;
use Tests\TestCase;

class PaymentGatewayTest extends TestCase
{
    /**
     * Test PayPal gateway processes payment.
     */
    public function test_paypal_gateway_processes_payment(): void
    {
        $config = [
            'client_id' => 'test_client_id',
            'client_secret' => 'test_client_secret',
        ];

        $gateway = new PayPalGateway($config);

        $data = [
            'order_id' => 1,
            'payment_gateway_id' => 1,
            'payment_method' => 'paypal',
            'amount' => 100.00,
        ];

        $payment = $gateway->processPayment($data);

        $this->assertInstanceOf(Payment::class, $payment);
        $this->assertEquals(1, $payment->order_id);
        $this->assertEquals(100.00, $payment->amount);
        $this->assertContains($payment->status, [PaymentStatus::SUCCESSFUL, PaymentStatus::FAILED]);
    }

    /**
     * Test PayPal gateway is available with valid config.
     */
    public function test_paypal_gateway_is_available_with_valid_config(): void
    {
        $config = [
            'client_id' => 'test_client_id',
            'client_secret' => 'test_client_secret',
        ];

        $gateway = new PayPalGateway($config);

        $this->assertTrue($gateway->isAvailable());
    }

    /**
     * Test PayPal gateway is not available without config.
     */
    public function test_paypal_gateway_is_not_available_without_config(): void
    {
        $gateway = new PayPalGateway([]);

        $this->assertFalse($gateway->isAvailable());
    }

    /**
     * Test PayPal gateway returns correct name.
     */
    public function test_paypal_gateway_returns_correct_name(): void
    {
        $gateway = new PayPalGateway([]);

        $this->assertEquals('PayPal', $gateway->getName());
    }

    /**
     * Test Credit Card gateway processes payment.
     */
    public function test_credit_card_gateway_processes_payment(): void
    {
        $config = [
            'api_key' => 'test_api_key',
        ];

        $gateway = new CreditCardGateway($config);

        $data = [
            'order_id' => 1,
            'payment_gateway_id' => 1,
            'payment_method' => 'credit_card',
            'amount' => 100.00,
        ];

        $payment = $gateway->processPayment($data);

        $this->assertInstanceOf(Payment::class, $payment);
        $this->assertEquals(1, $payment->order_id);
        $this->assertEquals(100.00, $payment->amount);
        $this->assertContains($payment->status, [PaymentStatus::SUCCESSFUL, PaymentStatus::FAILED]);
    }

    /**
     * Test Credit Card gateway is available with valid config.
     */
    public function test_credit_card_gateway_is_available_with_valid_config(): void
    {
        $config = [
            'api_key' => 'test_api_key',
        ];

        $gateway = new CreditCardGateway($config);

        $this->assertTrue($gateway->isAvailable());
    }

    /**
     * Test Credit Card gateway is not available without config.
     */
    public function test_credit_card_gateway_is_not_available_without_config(): void
    {
        $gateway = new CreditCardGateway([]);

        $this->assertFalse($gateway->isAvailable());
    }

    /**
     * Test Credit Card gateway returns correct name.
     */
    public function test_credit_card_gateway_returns_correct_name(): void
    {
        $gateway = new CreditCardGateway([]);

        $this->assertEquals('Credit Card', $gateway->getName());
    }
}
