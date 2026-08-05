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
    public function customPagination(Builder $_query,PaginationOptions $request, array $valid_columns = [], array $having_columns = []): LengthAwarePaginator
    {
        $itemsPerPage = isset($request->itemsPerPage) ? $request->itemsPerPage : 10;

        if (isset($request->search) && isset($valid_columns) && count($valid_columns) > 0 && (!isset($request->searchInColumns) || count($request->searchInColumns) === 0)) {
            $search = $request->search;
            $_query->where(function ($query) use ($search, $valid_columns, $having_columns) {
                foreach ($valid_columns as $key => $column) {
                    $query->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        if( isset($request->searchInColumns) && count($request->searchInColumns) > 0 ) {
            $_query->where(function ($query) use ($request, $valid_columns) {
                foreach ($request->searchInColumns as $column) {
                    if (isset($valid_columns[$column['column']]) && isset($column['value'])) {
                        $query->orWhere($valid_columns[$column['column']], 'like', "%{$column['value']}%");
                    }
                }
            });
        }

        if (isset($request->order) > 0) {
            foreach ($request->order as $key => $order) {
                if (isset($valid_columns[$key])) {
                    $_query->orderBy($valid_columns[$key], $order);
                }
            }
        }

        if (isset($request->filter) && count($request->filter) > 0) {
            foreach ($request->filter as $key => $value) {
                if (isset($valid_columns[$key])) {
                    $_query->where($valid_columns[$key], $value);
                }
            }
        }

        if( isset($request->between) && count($request->between) > 0 ) {
            foreach ($request->between as $key => $value) {
                if (isset($valid_columns[$key])) {
                    $_query->whereBetween($valid_columns[$key], [$value['start'], $value['end']]);
                }
            }
        }

        if( isset($request->where) && count($request->where) > 0 ) {
            foreach ($request->where as $key => $value) {
                if (isset($valid_columns[$key])) {
                    $_query->where($valid_columns[$key], $value['operator'], $value['value']);
                }
            }
        }

        return $_query->paginate(function($total) use ($itemsPerPage){
            if($itemsPerPage < 0) {
                return $total;
            }
            return $itemsPerPage;
        });
    }
}
