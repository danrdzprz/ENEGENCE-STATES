<?php

namespace Src\Shared\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Src\Shared\Application\DTOs\PaginationOptions;

class PaginationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "page" => 'required|numeric',
            "itemsPerPage" => 'required|numeric',
            "order" => 'filled|array',
            "order.*" => 'required|string',
            "search" => 'filled|string',
            "filter" => 'filled|array',
            "filter.*" => 'required|string',
            "between" => 'filled|array',
            "between.*.start" => 'required|date',
            "between.*.end" => 'required|date',
            "where" => 'filled|array',
            "where.*.operator" => 'required|string',
            "where.*.value" => 'required|string',
            "withTrashed" => 'filled|boolean',
            "searchInColumns" => 'filled|array',
            "searchInColumns.*.column" => 'required|string',
            "searchInColumns.*.value" => 'required|string',
        ];
    }

    public function toPaginationOptions(): PaginationOptions
    {
        return PaginationOptions::create((object) $this->validated());
    }
}
