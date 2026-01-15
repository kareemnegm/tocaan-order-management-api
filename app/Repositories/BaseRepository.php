<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

abstract class BaseRepository
{
    /**
     * Get the model class name.
     *
     * @return string
     */
    abstract public function model(): string;

    /**
     * Get a new instance of the model.
     *
     * @return Model
     */
    protected function makeModel(): Model
    {
        $model = app($this->model());

        if (!$model instanceof Model) {
            throw new \Exception("Class {$this->model()} must be an instance of Illuminate\\Database\\Eloquent\\Model");
        }

        return $model;
    }

    /**
     * General list function for models with automatic pagination.
     * Reads page and per_page from request, defaults to page 1 and per_page 15.
     * Similar to royake's BaseQueryBuilder::list() pattern.
     *
     * @param array $withRelations
     * @param array $withCountRelations
     * @param string $orderBy
     * @param string $orderType
     * @param bool $enableDefaultSort
     * @param callable|null $callback
     * @return LengthAwarePaginator
     */
    public function list(
        array $withRelations = [],
        array $withCountRelations = [],
        string $orderBy = 'id',
        string $orderType = 'desc',
        bool $enableDefaultSort = true,
        callable $callback = null
    ): LengthAwarePaginator {
        $query = $this->makeModel()->query();

        if ($enableDefaultSort) {
            $query->orderBy($orderBy, $orderType);
        }

        if (!empty($withCountRelations)) {
            $query->withCount($withCountRelations);
        }

        if (!empty($withRelations)) {
            $query->with($withRelations);
        }

        if ($callback) {
            $callback($query);
        }

        // Get pagination params from request, with defaults
        $page = (int) (request('page', 1));
        $perPage = (int) (request('per_page', 15));

        // Ensure valid values
        if ($page < 1) {
            $page = 1;
        }
        if ($perPage < 1) {
            $perPage = 15;
        }

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Get all records with pagination.
     * Uses list() method internally for consistency.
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
     * Find a record by ID.
     *
     * @param int $id
     * @param array $relations
     * @return Model|null
     */
    public function findById(int $id, array $relations = []): ?Model
    {
        $query = $this->makeModel()->query();

        if (!empty($relations)) {
            $query->with($relations);
        }

        return $query->find($id);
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
        return $this->makeModel()->where($column, $value)->first();
    }

    /**
     * Create a new record.
     *
     * @param array $data
     * @return Model
     */
    public function create(array $data): Model
    {
        return $this->makeModel()->create($data);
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
        $model = $this->findById($id);

        if (!$model) {
            throw new \Exception("Record with ID {$id} not found");
        }

        $model->update($data);
        $model->refresh();

        return $model;
    }

    /**
     * Delete a record.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $model = $this->findById($id);

        if (!$model) {
            return false;
        }

        return $model->delete();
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
        $query = $this->makeModel()->where($conditions);

        if (!empty($relations)) {
            $query->with($relations);
        }

        return $query->get();
    }

    /**
     * Count records by conditions.
     *
     * @param array $conditions
     * @return int
     */
    public function count(array $conditions = []): int
    {
        $query = $this->makeModel()->query();

        if (!empty($conditions)) {
            $query->where($conditions);
        }

        return $query->count();
    }

    /**
     * Check if record exists.
     *
     * @param int $id
     * @return bool
     */
    public function exists(int $id): bool
    {
        return $this->makeModel()->where('id', $id)->exists();
    }
}
