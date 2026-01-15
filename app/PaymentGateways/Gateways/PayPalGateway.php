<?php

namespace App\PaymentGateways\Gateways;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\PaymentGateways\Interfaces\PaymentGatewayInterface;

class PayPalGateway implements PaymentGatewayInterface
{
    /**
     * PayPalGateway constructor.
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
        // In real implementation, this would call PayPal API

        $payment = new Payment();
        $payment->payment_id = $data['payment_id'] ?? 'PP_' . uniqid();
        $payment->order_id = $data['order_id'];
        $payment->payment_gateway_id = $data['payment_gateway_id'];
        $payment->payment_method = $data['payment_method'] ?? 'paypal';
        $payment->amount = $data['amount'];

        // Simulate payment processing logic
        // In production, this would make API calls to PayPal
        $success = $this->simulatePaymentProcessing($data);

        $payment->status = $success ? PaymentStatus::SUCCESSFUL : PaymentStatus::FAILED;
        $payment->metadata = [
            'gateway' => 'paypal',
            'paypal_transaction_id' => 'PP' . uniqid(),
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
        return 'PayPal';
    }

    /**
     * Check if the gateway is available.
     *
     * @return bool
     */
    public function isAvailable(): bool
    {
        // Check if API keys are configured
        return !empty($this->config['client_id'] ?? null)
            && !empty($this->config['client_secret'] ?? null);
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
     * In production, this would call the actual PayPal API.
     *
     * @param array $data
     * @return bool
     */
    private function simulatePaymentProcessing(array $data): bool
    {
        // Simulate: 85% success rate for demo purposes
        // In production, this would be an actual API call to PayPal
        return rand(1, 10) <= 8.5;
    }
}
