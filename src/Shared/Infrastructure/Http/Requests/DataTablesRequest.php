<?php

namespace Src\Shared\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Src\Shared\Application\DTOs\PaginationOptions;

class DataTablesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'draw' => ['required', 'integer'],
            'start' => ['required', 'integer', 'min:0'],
            'length' => ['required', 'integer', 'min:-1'], // -1 handles "All" rows
            
            // Global Search
            'search' => ['required', 'array'],
            'search.value' => ['nullable', 'string'],
            'search.regex' => ['required', 'string', 'in:true,false'],

            // Column Sorting Array
            'order' => ['nullable', 'array'],
            'order.*.column' => ['required', 'integer', 'min:0'],
            'order.*.dir' => ['required', 'string', 'in:asc,desc'],
            'order.*.name' => ['nullable', 'string'],

            // Individual Columns Definitions Array
            'columns' => ['required', 'array'],
            'columns.*.data' => ['required', 'string'],
            'columns.*.name' => ['nullable', 'string'],
            'columns.*.searchable' => ['required', 'string', 'in:true,false'],
            'columns.*.orderable' => ['required', 'string', 'in:true,false'],
            'columns.*.search' => ['required', 'array'],
            'columns.*.search.value' => ['nullable', 'string'],
            'columns.*.search.regex' => ['required', 'string', 'in:true,false'],
        ];
    }

    public function toPaginationOptions(): PaginationOptions
    {
        return PaginationOptions::create((object) $this->validated());
    }
}