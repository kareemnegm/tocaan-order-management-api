<?php

namespace App\PaymentGateways\Gateways;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\PaymentGateways\Interfaces\PaymentGatewayInterface;

class CreditCardGateway implements PaymentGatewayInterface
{
    /**
     * CreditCardGateway constructor.
     *
     * @param array $config Gateway configuration (API keys, etc.)
     */
    public function __construct(private array $config = [])
    {
    }

    /**
     * Process a payment.
     *
     * @param array $data Payment data
     * @return Payment
     */
    public function processPayment(array $data): Payment
    {
        // Simulate payment processing
        // In real implementation, this would call the credit card API

        $payment = new Payment();
        $payment->payment_id = $data['payment_id'] ?? 'CC_' . uniqid();
        $payment->order_id = $data['order_id'];
        $payment->payment_gateway_id = $data['payment_gateway_id'];
        $payment->payment_method = $data['payment_method'] ?? 'credit_card';
        $payment->amount = $data['amount'];

        // Simulate payment processing logic
        // In production, this would make API calls to payment provider
        $success = $this->simulatePaymentProcessing($data);

        $payment->status = $success ? PaymentStatus::SUCCESSFUL : PaymentStatus::FAILED;
        $payment->metadata = [
            'gateway' => 'credit_card',
            'card_last_four' => $data['card_last_four'] ?? '****',
            'processing_time' => now()->toDateTimeString(),
        ];

        return $payment;
    }

    /**
     * Get the gateway name.
     *
     * @return string
     */
    public function getName(): string
    {
        return 'Credit Card';
    }

    /**
     * Check if the gateway is available.
     *
     * @return bool
     */
    public function isAvailable(): bool
    {
        // Check if API keys are configured
        return !empty($this->config['api_key'] ?? null);
    }

    /**
     * Get gateway configuration.
     *
     * @return array
     */
    public function getConfig(): array
    {
        return $this->config;
    }

    /**
     * Simulate payment processing.
     * In production, this would call the actual payment API.
     *
     * @param array $data
     * @return bool
     */
    private function simulatePaymentProcessing(array $data): bool
    {
        // Simulate: 90% success
        return rand(1, 10) <= 9;
    }
}
