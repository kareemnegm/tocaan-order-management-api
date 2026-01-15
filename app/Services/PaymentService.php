<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\PaymentGateways\Factory\PaymentGatewayFactory;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\Interfaces\PaymentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class PaymentService extends BaseService
{
    /**
     * PaymentService constructor.
     *
     * @param PaymentRepositoryInterface $paymentRepository
     * @param OrderRepositoryInterface $orderRepository
     * @param PaymentGatewayFactory $gatewayFactory
     */
    public function __construct(
        private PaymentRepositoryInterface $paymentRepository,
        private OrderRepositoryInterface $orderRepository,
        private PaymentGatewayFactory $gatewayFactory
    ) {
        parent::__construct($paymentRepository);
    }

    /**
     * Process a payment for an order.
     *
     * @param array $data Payment data
     * @return Payment
     * @throws PaymentException
     */
    public function processPayment(array $data): Payment
    {
        $order = $this->orderRepository->findById($data['order_id']);

        if (!$order) {
            throw new ModelNotFoundException(__('errors.payment.order_not_found'));
        }

        if ($order->status !== OrderStatus::CONFIRMED) {
            throw ValidationException::withMessages(['message' => __('errors.payment.order_not_confirmed')]);
        }

        // Check if order already has a successful payment
        $existingPayments = $this->paymentRepository->getByOrderId($order->id);


        $hasSuccessfulPayment = $existingPayments->contains(function ($payment) {
            return $payment->isSuccessful();
        });


        if ($hasSuccessfulPayment) {
            throw ValidationException::withMessages(['message' => __('errors.payment.order_already_paid')]);
        }

        // Get payment gateway using Factory pattern
        $gateway = $this->gatewayFactory->create($data['payment_gateway_id']);

        // Check if gateway is available
        if (!$gateway->isAvailable()) {
            throw ValidationException::withMessages(['message' => __('errors.payment.gateway_not_available')]);
        }

        // Use order's total_amount instead of request amount
        $data['amount'] = $order->total_amount;

        // Process payment using Strategy pattern
        $payment = $gateway->processPayment($data);

        // Save payment to database
        $payment->save();

        // Update payment status if needed
        if ($payment->isSuccessful()) {

            // we can add other busines logic here
        }

        return $payment->load(['order', 'paymentGateway']);
    }

    /**
     * List payments
     *
     * @param array $query
     * @return LengthAwarePaginator
     */
    public function listPayments(array $query = []): LengthAwarePaginator
    {
        return $this->paymentRepository->getAll();
    }

    /**
     * Get payments for a specific order.
     *
     * @param int $orderId
     * @return Collection
     */
    public function getPaymentsByOrderId(int $orderId): Collection
    {
        return $this->paymentRepository->getByOrderId($orderId);
    }

    /**
     * Get payment by ID or throw.
     *
     * @param int $id
     * @return Payment
     * @throws PaymentException
     */
    public function getPaymentOrFail(int $id): Payment
    {
        $payment = $this->paymentRepository->findById($id);
        if (!$payment) {
            throw new ModelNotFoundException(__('errors.payment.not_found'));
        }

        return $payment;
    }
}
