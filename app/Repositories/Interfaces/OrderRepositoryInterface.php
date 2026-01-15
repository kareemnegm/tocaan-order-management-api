<?php

namespace App\Repositories\Interfaces;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    /**
     * Get all orders with pagination.
     * Pagination is automatically handled from request (per_page, page).
     *
     * @param array $relations
     * @return LengthAwarePaginator
     */
    public function getAll(array $relations = []): LengthAwarePaginator;

    /**
     * Get orders by status with pagination.
     *
     * @param OrderStatus $status
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getByStatus(OrderStatus $status, int $perPage = 15): LengthAwarePaginator;

    /**
     * Get orders by user ID.
     *
     * @param int $userId
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getByUserId(int $userId, int $perPage = 15): LengthAwarePaginator;

    /**
     * Find order by ID.
     *
     * @param int $id
     * @param array $relations
     * @return Order|null
     */
    public function findById(int $id, array $relations = []): ?Order;

    /**
     * Find order by ID with relationships.
     *
     * @param int $id
     * @param array $relations
     * @return Order|null
     */
    public function findByIdWithRelations(int $id, array $relations = []): ?Order;

    /**
     * Create a new order.
     *
     * @param array $data
     * @return Order
     */
    public function create(array $data): Order;

    /**
     * Update an order.
     *
     * @param int $id
     * @param array $data
     * @return Order
     */
    public function update(int $id, array $data): Order;

    /**
     * Delete an order.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;

    /**
     * Check if order has payments.
     *
     * @param int $id
     * @return bool
     */
    public function hasPayments(int $id): bool;
}
