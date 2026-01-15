<?php

namespace App\Repositories\Interfaces;

use App\Models\PaymentGateway;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PaymentGatewayRepositoryInterface
{
    /**
     * Get all payment gateways with pagination.
     *
     * @param array $relations
     * @return LengthAwarePaginator
     */
    public function getAll(array $relations = []): LengthAwarePaginator;

    /**
     * Get all active payment gateways.
     *
     * @return Collection
     */
    public function getActive(): Collection;

    /**
     * Find gateway by ID.
     *
     * @param int $id
     * @param array $relations
     * @return PaymentGateway|null
     */
    public function findById(int $id, array $relations = []): ?PaymentGateway;

    /**
     * Find gateway by class name.
     *
     * @param string $className
     * @return PaymentGateway|null
     */
    public function findByClassName(string $className): ?PaymentGateway;

    /**
     * Create a new payment gateway.
     *
     * @param array $data
     * @return PaymentGateway
     */
    public function create(array $data): PaymentGateway;

    /**
     * Update a payment gateway.
     *
     * @param int $id
     * @param array $data
     * @return PaymentGateway
     */
    public function update(int $id, array $data): PaymentGateway;
}
