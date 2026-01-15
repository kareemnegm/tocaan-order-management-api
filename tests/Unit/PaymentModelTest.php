<?php

namespace Tests\Unit;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test payment belongs to order.
     */
    public function test_payment_belongs_to_order(): void
    {
        $order = Order::factory()->create();
        $payment = Payment::factory()->create(['order_id' => $order->id]);

        $this->assertEquals($order->id, $payment->order->id);
    }

    /**
     * Test payment belongs to payment gateway.
     */
    public function test_payment_belongs_to_payment_gateway(): void
    {
        $gateway = PaymentGateway::factory()->create();
        $payment = Payment::factory()->create(['payment_gateway_id' => $gateway->id]);

        $this->assertEquals($gateway->id, $payment->paymentGateway->id);
    }

    /**
     * Test isSuccessful returns true for successful payment.
     */
    public function test_is_successful_returns_true_for_successful_payment(): void
    {
        $payment = Payment::factory()->successful()->create();

        $this->assertTrue($payment->isSuccessful());
    }

    /**
     * Test isSuccessful returns false for failed payment.
     */
    public function test_is_successful_returns_false_for_failed_payment(): void
    {
        $payment = Payment::factory()->failed()->create();

        $this->assertFalse($payment->isSuccessful());
    }

    /**
     * Test isPending returns true for pending payment.
     */
    public function test_is_pending_returns_true_for_pending_payment(): void
    {
        $payment = Payment::factory()->create(['status' => PaymentStatus::PENDING]);

        $this->assertTrue($payment->isPending());
    }

    /**
     * Test isFailed returns true for failed payment.
     */
    public function test_is_failed_returns_true_for_failed_payment(): void
    {
        $payment = Payment::factory()->failed()->create();

        $this->assertTrue($payment->isFailed());
    }
}
