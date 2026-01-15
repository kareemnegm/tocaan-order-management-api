<?php

namespace App\PaymentGateways\Interfaces;

use App\Models\Payment;

interface PaymentGatewayInterface
{
    /**
     * Process a payment.
     *
     * @param array $data Payment data (amount, order_id, payment_method, etc.)
     * @return Payment Payment model with status
     */
    public function processPayment(array $data): Payment;

    /**
     * Get the gateway name.
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Check if the gateway is available.
     *
     * @return bool
     */
    public function isAvailable(): bool;

    /**
     * Get gateway configuration.
     *
     * @return array
     */
    public function getConfig(): array;
}
