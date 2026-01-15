<?php

namespace App\Repositories\Interfaces;

use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PaymentRepositoryInterface
{
    /**
     * Get all payments with pagination.
     * Pagination is automatically handled from request (per_page, page).
     *
     * @param array $relations
     * @return LengthAwarePaginator
     */
    public function getAll(array $relations = []): LengthAwarePaginator;

    /**
     * Get payments by order ID.
     *
     * @param int $orderId
     * @return Collection
     */
    public function getByOrderId(int $orderId): Collection;

    /**
     * Find payment by ID.
     *
     * @param int $id
     * @param array $relations
     * @return Payment|null
     */
    public function findById(int $id, array $relations = []): ?Payment;

    /**
     * Find payment by external payment ID.
     *
     * @param string $paymentId
     * @return Payment|null
     */
    public function findByPaymentId(string $paymentId): ?Payment;

    /**
     * Create a new payment.
     *
     * @param array $data
     * @return Payment
     */
    public function create(array $data): Payment;

    /**
     * Update a payment.
     *
     * @param int $id
     * @param array $data
     * @return Payment
     */
    public function update(int $id, array $data): Payment;
}
