<?php

namespace App\Services;

use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class BaseService
{
    /**
     * Base service constructor.
     *
     * @param BaseRepository $baseRepository
     */
    public function __construct(protected BaseRepository $baseRepository)
    {
    }

    /**
     * Get all records with pagination.
     * Pagination is automatically handled from request (per_page, page).
     *
     * @param array $relations
     * @return LengthAwarePaginator
     */
    public function getAll(array $relations = []): LengthAwarePaginator
    {
        return $this->baseRepository->getAll($relations);
    }

    /**
     * Find a record by ID.
     *
     * @param int $id
     * @param array $relations
     * @return Model|null
     */
    public function findById(int $id, array $relations = []): ?Model
    {
        return $this->baseRepository->findById($id, $relations);
    }

    /**
     * Find a record by column name.
     *
     * @param string $column
     * @param mixed $value
     * @return Model|null
     */
    public function findByColumn(string $column, $value): ?Model
    {
        return $this->baseRepository->findByColumn($column, $value);
    }

    /**
     * Create a new record.
     *
     * @param array $data
     * @return Model
     */
    public function create(array $data): Model
    {
        return $this->baseRepository->create($data);
    }

    /**
     * Update a record.
     *
     * @param int $id
     * @param array $data
     * @return Model
     */
    public function update(int $id, array $data): Model
    {
        return $this->baseRepository->update($id, $data);
    }

    /**
     * Delete a record.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->baseRepository->delete($id);
    }

    /**
     * Get records by conditions.
     *
     * @param array $conditions
     * @param array $relations
     * @return Collection
     */
    public function findByConditions(array $conditions, array $relations = []): Collection
    {
        return $this->baseRepository->findByConditions($conditions, $relations);
    }

    /**
     * Count records by conditions.
     *
     * @param array $conditions
     * @return int
     */
    public function count(array $conditions = []): int
    {
        return $this->baseRepository->count($conditions);
    }

    /**
     * Check if record exists.
     *
     * @param int $id
     * @return bool
     */
    public function exists(int $id): bool
    {
        return $this->baseRepository->exists($id);
    }
}
