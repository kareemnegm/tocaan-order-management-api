<?php

namespace App\Repositories\Implementations;

use App\Models\Payment;
use App\Repositories\BaseRepository;
use App\Repositories\Interfaces\PaymentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PaymentRepository extends BaseRepository implements PaymentRepositoryInterface
{
    /**
     * Get the model class name.
     *
     * @return string
     */
    public function model(): string
    {
        return Payment::class;
    }
    /**
     * Get all payments with pagination.
     * Uses BaseRepository::list() which automatically handles pagination from request.
     *
     * @param array $relations
     * @return LengthAwarePaginator
     */
    public function getAll(array $relations = []): LengthAwarePaginator
    {
        $defaultRelations = ['order', 'paymentGateway'];
        $relations = !empty($relations) ? $relations : $defaultRelations;

        return $this->list(
            withRelations: $relations,
            orderBy: 'id',
            orderType: 'desc',
            enableDefaultSort: true
        );
    }

    /**
     * Get payments by order ID.
     *
     * @param int $orderId
     * @return Collection
     */
    public function getByOrderId(int $orderId): Collection
    {
        return Payment::with(['order', 'paymentGateway'])
            ->where('order_id', $orderId)
            ->latest()
            ->get();
    }

    /**
     * Find payment by ID.
     *
     * @param int $id
     * @param array $relations
     * @return Payment|null
     */
    public function findById(int $id, array $relations = []): ?Payment
    {
        $defaultRelations = ['order', 'paymentGateway'];
        $relations = !empty($relations) ? $relations : $defaultRelations;
        return parent::findById($id, $relations);
    }

    /**
     * Find payment by external payment ID.
     *
     * @param string $paymentId
     * @return Payment|null
     */
    public function findByPaymentId(string $paymentId): ?Payment
    {
        return Payment::where('payment_id', $paymentId)->first();
    }

    /**
     * Create a new payment.
     *
     * @param array $data
     * @return Payment
     */
    public function create(array $data): Payment
    {
        return parent::create($data);
    }

    /**
     * Update a payment.
     *
     * @param int $id
     * @param array $data
     * @return Payment
     */
    public function update(int $id, array $data): Payment
    {
        return parent::update($id, $data);
    }
}
