<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class OrderService extends BaseService
{
    /**
     * OrderService constructor.
     *
     * @param OrderRepositoryInterface $orderRepository
     */
    public function __construct(
        private OrderRepositoryInterface $orderRepository
    ) {
        parent::__construct($orderRepository);
    }

    /**
     * Create a new order.
     *
     * @param User $user
     * @param array $data Order data (address, phone, items)
     * @return Order
     * @throws ValidationException|ModelNotFoundException
     */
    public function createOrder(User $user, array $data): Order
    {
        try {
            // Create order (total_amount will be calculated after all items are created)
            $order = $this->orderRepository->create([
                'user_id' => $user->id,
                'status' => OrderStatus::PENDING,
                'total_amount' => 0,
                'address' => $data['address'],
                'phone' => $data['phone'],
            ]);

            // Create all items without triggering observer
            // we calculate total once at the end
            OrderItem::withoutEvents(function () use ($order, $data) {
                foreach ($data['items'] as $item) {
                    $order->items()->create([
                        'product_name' => $item['product_name'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['quantity'] * $item['price'],
                    ]);
                }
            });

            // Calculate total once after all items are created
            $order->calculateTotal();

            return $order->load(['user', 'items']);
        } catch (\Exception $e) {
            throw ValidationException::withMessages(['message' => __('errors.order.create_failed') . ': ' . $e->getMessage()]);
        }
    }

    /**
     * Update an order.
     *
     * @param int $id
     * @param array $data
     * @return Order
     * @throws ValidationException|ModelNotFoundException
     */
    public function updateOrder(int $id, array $data): Order
    {
        $order = $this->orderRepository->findById($id);

        if (!$order) {
            throw new ModelNotFoundException(__('errors.order.not_found'));
        }

        if ($order->hasPayments()) {
            throw ValidationException::withMessages(['message' => __('errors.order.cannot_update_with_payments')]);
        }

        return $this->orderRepository->update($id, $data);
    }

    /**
     * Delete an order.
     *
     * @param int $id
     * @return bool
     * @throws ValidationException|ModelNotFoundException
     */
    public function deleteOrder(int $id): bool
    {
        $order = $this->orderRepository->findById($id);

        if (!$order) {
            throw new ModelNotFoundException(__('errors.order.not_found'));
        }

        // Business rule: Cannot delete order if it has payments
        if ($order->hasPayments()) {
            throw ValidationException::withMessages(['message' => __('errors.order.cannot_delete_with_payments')]);
        }

        return $this->orderRepository->delete($id);
    }

    /**
     * List orders
     *
     * @param array $query
     * @return LengthAwarePaginator
     * @throws ValidationException|ModelNotFoundException
     */
    public function listOrders(array $query = []): LengthAwarePaginator
    {
        $status = $query['status'] ?? null;

        // If no status filter, return all orders
        if ($status === null || $status === '') {
            return $this->orderRepository->getAll();
        }

        // Validate and filter by status
        $statusEnum = OrderStatus::tryFrom((string) $status);
        if (!$statusEnum) {
            throw ValidationException::withMessages(['message' => __('errors.order.invalid_status')]);
        }

        return $this->orderRepository->getByStatus($statusEnum);
    }

    /**
     * Get order by ID or throw.
     *
     * @param int $id
     * @return Order
     * @throws ValidationException|ModelNotFoundException
     */
    public function getOrderOrFail(int $id): Order
    {
        $order = $this->orderRepository->findByIdWithRelations($id, ['user', 'items', 'payments']);
        if (!$order) {
            throw new ModelNotFoundException(__('errors.order.not_found'));
        }

        return $order;
    }
}
