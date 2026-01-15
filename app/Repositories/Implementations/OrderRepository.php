<?php

namespace App\Repositories\Implementations;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Repositories\BaseRepository;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    /**
     * Get the model class name.
     *
     * @return string
     */
    public function model(): string
    {
        return Order::class;
    }
    /**
     * Get all orders with pagination.
     *
     *
     * @param array $relations
     * @return LengthAwarePaginator
     */
    public function getAll(array $relations = []): LengthAwarePaginator
    {
        $defaultRelations = ['user', 'items', 'payments'];
        $relations = !empty($relations) ? $relations : $defaultRelations;

        return $this->list(
            withRelations: $relations,
            orderBy: 'id',
            orderType: 'desc',
            enableDefaultSort: true
        );
    }

    /**
     * Get orders by status with pagination.
     *
     *
     * @param OrderStatus $status
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getByStatus(OrderStatus $status, int $perPage = 15): LengthAwarePaginator
    {
        return $this->list(
            withRelations: ['user', 'items', 'payments'],
            orderBy: 'id',
            orderType: 'desc',
            enableDefaultSort: true,
            callback: function ($query) use ($status) {
                $query->where('status', $status);
            }
        );
    }

    /**
     * Get orders by user ID with pagination.
     * Pagination is automatically handled from request (per_page, page).
     *
     * @param int $userId
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getByUserId(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->list(
            withRelations: ['user', 'items', 'payments'],
            orderBy: 'id',
            orderType: 'desc',
            enableDefaultSort: true,
            callback: function ($query) use ($userId) {
                $query->where('user_id', $userId);
            }
        );
    }

    /**
     * Find order by ID.
     *
     * @param int $id
     * @param array $relations
     * @return Order|null
     */
    public function findById(int $id, array $relations = []): ?Order
    {
        return parent::findById($id, $relations);
    }

    /**
     * Find order by ID with relationships.
     *
     * @param int $id
     * @param array $relations
     * @return Order|null
     */
    public function findByIdWithRelations(int $id, array $relations = []): ?Order
    {
        return Order::with($relations)->find($id);
    }

    /**
     * Create a new order.
     *
     * @param array $data
     * @return Order
     */
    public function create(array $data): Order
    {
        return parent::create($data);
    }

    /**
     * Update an order.
     *
     * @param int $id
     * @param array $data
     * @return Order
     */
    public function update(int $id, array $data): Order
    {
        return parent::update($id, $data);
    }

    /**
     * Delete an order.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return parent::delete($id);
    }

    /**
     * Check if order has payments.
     *
     * @param int $id
     * @return bool
     */
    public function hasPayments(int $id): bool
    {
        $order = $this->findById($id);

        if (!$order) {
            return false;
        }

        return $order->hasPayments();
    }
}
