<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Src\Shared\Application\DTOs\PaginationOptions;

trait PaginationTrait
{
    /**
     * Boot the pagination trait for a model.
     */
    public function customPagination(Builder $_query, PaginationOptions $options, array $valid_columns = []): LengthAwarePaginator
    {
        $length = isset($options->length) ? $options->length : 10;
        $start = isset($options->start) ? $options->start : 0;
        $page = ($start / $length) + 1;

        if (isset($options->search) && isset($valid_columns) && count($valid_columns) > 0) {
            $search_value = $options->search['value'] ?? null;
            $regex = $options->search['regex'] ?? false;
            if ($search_value !== null && $search_value !== '') {
                if ($regex === 'true') {
                    $_query->where(function ($query) use ($search_value, $valid_columns) {
                        foreach ($valid_columns as $key => $column) {
                            $query->orWhere($column, 'regexp', $search_value);
                        }
                    });
                } else {
                    $_query->where(function ($query) use ($search_value, $valid_columns) {
                        foreach ($valid_columns as $key => $column) {
                            $query->orWhere($column, 'like', "%{$search_value}%");
                        }
                    });
                }
            }
        }

        if (isset($options->orders) && count($options->orders) > 0) {
            foreach ($options->orders as $order) {
                if (isset($valid_columns[$order['name']])) {
                    $_query->orderBy($valid_columns[$order['name']], $order['dir']);
                }
            }
        }

        if (isset($options->columns) && count($options->columns) > 0) {
            foreach ($options->columns as $column) {
                if (isset($valid_columns[$column['name']]) && isset($column['search']['value']) && $column['search']['value'] !== '' && $column['searchable'] === 'true') {
                    if ($column['search']['regex'] === 'true') {
                        $_query->where($valid_columns[$column['name']], 'regexp', $column['search']['value']);
                    } else {
                        $_query->where($valid_columns[$column['name']], 'like', "%{$column['search']['value']}%");
                    }
                }
            }
        }

        return $length > 0 ? $_query->paginate($length, ['*'], 'page', $page) : $_query->paginate(function ($total) use ($length) {
            return $total;
        });
    }
}
