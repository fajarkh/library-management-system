<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

trait HandlesTableQueries
{
    /**
     * @param  array<int, string>  $searchColumns
     * @param  array<string, string|array<int, string>>  $filterColumns
     */
    protected function paginateTable(
        Request $request,
        Builder $query,
        array $searchColumns,
        array $filterColumns
    ): LengthAwarePaginator {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'filters' => ['sometimes', 'array:'.implode(',', array_keys($filterColumns))],
            'filters.*' => ['nullable', 'string', 'max:100'],
            'per_page' => ['sometimes', 'integer', Rule::in([25, 50, 100])],
        ]);

        $search = trim($validated['search'] ?? '');

        if ($search !== '') {
            $query->where(function (Builder $searchQuery) use ($searchColumns, $search): void {
                foreach ($searchColumns as $index => $column) {
                    $this->applyColumnCondition($searchQuery, $column, $search, $index > 0);
                }
            });
        }

        foreach ($validated['filters'] ?? [] as $filter => $value) {
            $value = trim($value ?? '');

            if ($value === '') {
                continue;
            }

            $columns = $filterColumns[$filter];
            $columns = is_array($columns) ? $columns : [$columns];

            $query->where(function (Builder $filterQuery) use ($columns, $value): void {
                foreach ($columns as $index => $column) {
                    $this->applyColumnCondition($filterQuery, $column, $value, $index > 0);
                }
            });
        }

        return $query
            ->paginate((int) ($validated['per_page'] ?? 25))
            ->withQueryString();
    }

    private function applyColumnCondition(Builder $query, string $column, string $value, bool $or): void
    {
        if (str_contains($column, '.')) {
            [$relation, $relatedColumn] = explode('.', $column, 2);
            $method = $or ? 'orWhereHas' : 'whereHas';

            $query->{$method}($relation, function (Builder $relatedQuery) use ($relatedColumn, $value): void {
                $this->applyColumnCondition($relatedQuery, $relatedColumn, $value, false);
            });

            return;
        }

        $method = $or ? 'orWhere' : 'where';
        $query->{$method}($column, 'like', '%'.$value.'%');
    }
}
