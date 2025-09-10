<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use InvalidArgumentException;

abstract class BaseCRUDService
{
    protected Model $model;

    public function __construct(public string $modelName)
    {
        if (!class_exists($modelName)) {
            throw new InvalidArgumentException("Model $modelName does not exist.");
        }
        $this->model = App::make($modelName);
    }

    private function buildFilterQuery(string $filter, Builder $query): Builder
    {
        $filters = Str::of($filter)->explode("|");

        foreach ($filters as $filter) {
            [$type, $condition] = Str::of($filter)->explode(":")->toArray() + [null, null];

            if (empty($type) || empty($condition)) {
                continue;
            }

            parse_str(Str::replace(',', '&', $condition), $conditions);

            foreach ($conditions as $key => $value) {
                switch ($type) {
                    case 'match': // LIKE %value%
                        $query->where($key, 'LIKE', "%{$value}%");
                        break;

                    case 'equal': // Exact match
                        $query->where($key, '=', $value);
                        break;

                    case 'between': // Date range filtering
                        $values = array_values($conditions); // Extract values dynamically

                        if (count($values) == 2) {
                            $query->whereBetween($key, [$values[0], $values[1]]);
                        }
                        break;

                    case 'greater': // Greater than
                        $query->where($key, '>', $value);
                        break;

                    case 'less': // Less than
                        $query->where($key, '<', $value);
                        break;

                    case 'in': // WHERE IN (...)
                        $query->whereIn($key, explode(',', $value));
                        break;

                    default:
                        break;
                }
            }
        }

        return $query;
    }

    private function buildSortQuery(string $sort, Builder $query): Builder
    {
        $sorts = explode('|', $sort); // Split sorting parameters

        foreach ($sorts as $sort) {
            $sort_pair = explode(':', $sort, 2);

            if (count($sort_pair) !== 2) {
                continue; // Skip invalid sort formats
            }

            [$column, $direction] = $sort_pair;
            $direction = strtolower($direction) === 'desc' ? 'desc' : 'asc'; // Default to 'asc'

            $query->orderBy($column, $direction);
        }

        return $query;
    }

    public function buildPaginationQuery(int $page, int $pageSize, Builder $query, array $relationships = []): LengthAwarePaginator
    {
        return $query
            ->with($relationships)
            ->paginate(
                page: $page,
                perPage: $pageSize
            );
    }

    public function applySoftDeleteFilter($query)
{
    if (in_array(SoftDeletes::class, class_uses_recursive($query->getModel()))) {
        $query->whereNull('deleted_at');
    }

    return $query;
}

    public function getAll(
        array $columns = ["*"],
        array $queryParams = [],
        array $relationships = []
    ): Collection {

        $page = $queryParams['page'] ?? null;
        $pageSize = $queryParams['page_size'] ?? 10;
        $filter = $queryParams['filter'] ?? null;
        $sort = $queryParams['sort'] ?? null;


        $query = $this->model
            ->query()
            ->select($columns);

        $query = $this->applySoftDeleteFilter($query);

        if (!empty($filter))
            $query = $this->buildFilterQuery(
                $filter,
                $query
            );

        if (!empty($sort))
            $query = $this->buildSortQuery(
                $sort,
                $query
            );

        if (!empty($page)) {
            $pagination = $this->buildPaginationQuery(
                $page,
                $pageSize ?? 10,
                $query,
                $relationships
            );
            return collect([
                'items' => $pagination->items(), // Change "data" to "items"
                'pagination' => [
                    'total' => $pagination->total(),
                    'per_page' => $pagination->perPage(),
                    'current_page' => $pagination->currentPage(),
                    'last_page' => $pagination->lastPage(),
                    'next_page_url' => $pagination->nextPageUrl(),
                    'prev_page_url' => $pagination->previousPageUrl(),
                ],
            ]);
        }

        return $query
            ->with($relationships)
            ->get();
    }

    public function findById(string $id, array $relationships = []): Model|null
    {
        return $this->model->with($relationships)->find($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(string $id, array $data): Model|null
    {
        $model = $this->findById($id);
        if ($model) {
            $model->update($data);
            return $model;
        }
        return null;
    }

    public function delete(string $id): Model|null
    {
        $model = $this->findById($id);
        if ($model) {
            $willBeDeleted = $model;
            $model->delete();
            return $willBeDeleted;
        }
        return null;
    }

    public function bulkUpsert(array $values, array|string $uniqueBy, array|null $update = null)
    {
        $this->model::upsert(
            $values,
            $uniqueBy,
            $update
        );
    }

    public function updateOrCreate(array $search, array $values): Model
    {
        return $this->model::updateOrCreate(
            $search,
            $values,
        );
    }

    public function massDelete(array $ids): array
    {
        $this->model::whereIn('id', $ids)->delete();
        return $ids;
    }
}
