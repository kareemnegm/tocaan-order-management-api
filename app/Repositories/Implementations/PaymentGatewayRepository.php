<?php

namespace App\Repositories\Implementations;

use App\Models\PaymentGateway;
use App\Repositories\BaseRepository;
use App\Repositories\Interfaces\PaymentGatewayRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PaymentGatewayRepository extends BaseRepository implements PaymentGatewayRepositoryInterface
{
    /**
     * Get the model class name.
     *
     * @return string
     */
    public function model(): string
    {
        return PaymentGateway::class;
    }
    /**
     * Get all payment gateways with pagination.
     * Pagination is automatically handled from request (per_page, page).
     *
     * @param array $relations
     * @return LengthAwarePaginator
     */
    public function getAll(array $relations = []): LengthAwarePaginator
    {
        return $this->list(
            withRelations: $relations,
            orderBy: 'id',
            orderType: 'desc',
            enableDefaultSort: true
        );
    }

    /**
     * Get all active payment gateways.
     *
     * @return Collection
     */
    public function getActive(): Collection
    {
        return PaymentGateway::active()->get();
    }

    /**
     * Find gateway by ID.
     *
     * @param int $id
     * @param array $relations
     * @return PaymentGateway|null
     */
    public function findById(int $id, array $relations = []): ?PaymentGateway
    {
        return parent::findById($id, $relations);
    }

    /**
     * Find gateway by class name.
     *
     * @param string $className
     * @return PaymentGateway|null
     */
    public function findByClassName(string $className): ?PaymentGateway
    {
        return PaymentGateway::where('class_name', $className)->first();
    }

    /**
     * Create a new payment gateway.
     *
     * @param array $data
     * @return PaymentGateway
     */
    public function create(array $data): PaymentGateway
    {
        return parent::create($data);
    }

    /**
     * Update a payment gateway.
     *
     * @param int $id
     * @param array $data
     * @return PaymentGateway
     */
    public function update(int $id, array $data): PaymentGateway
    {
        return parent::update($id, $data);
    }
}
