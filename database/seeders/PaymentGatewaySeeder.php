<?php

namespace Database\Seeders;

use App\Models\PaymentGateway;
use Illuminate\Database\Seeder;

class PaymentGatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gateways = [
            [
                'name' => 'Credit Card',
                'class_name' => \App\PaymentGateways\Gateways\CreditCardGateway::class,
                'is_active' => true,
                'config' => [
                    'api_key' => env('CREDIT_CARD_API_KEY', 'test_api_key_123'),
                    'api_secret' => env('CREDIT_CARD_API_SECRET', 'test_api_secret_123'),
                ],
                'description' => 'Credit card payment gateway for processing card payments',
            ],
            [
                'name' => 'PayPal',
                'class_name' => \App\PaymentGateways\Gateways\PayPalGateway::class,
                'is_active' => true,
                'config' => [
                    'client_id' => env('PAYPAL_CLIENT_ID', 'test_paypal_client_id'),
                    'client_secret' => env('PAYPAL_CLIENT_SECRET', 'test_paypal_client_secret'),
                ],
                'description' => 'PayPal payment gateway for processing PayPal payments',
            ],
        ];

        foreach ($gateways as $gatewayData) {
            $gateway = PaymentGateway::firstOrNew(
                ['class_name' => $gatewayData['class_name']]
            );

            $gateway->name = $gatewayData['name'];
            $gateway->is_active = $gatewayData['is_active'];
            $gateway->config = $gatewayData['config']; // Will be encrypted automatically by model
            $gateway->description = $gatewayData['description'];
            $gateway->save();
        }
    }
}
