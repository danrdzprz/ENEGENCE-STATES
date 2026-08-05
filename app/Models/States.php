<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\PaginationTrait;
use App\Shared\Application\DTOs\PaginationOptions;

class States extends Model
{
    use PaginationTrait, HasFactory, SoftDeletes;

    protected $table = 'states';

    protected $fillable = [
        'cvegeo',
        'cve_ent',
        'nomgeo',
        'nom_abrev',
        'pob_total',
        'pob_femenina',
        'pob_masculina',
    ];

    // custom pagination method for the model
    public function scopePagination(Builder $query, PaginationOptions $options, array $valid_columns = []): LengthAwarePaginator
    {
        return $this->customPagination($query, $options, $valid_columns);
    }
}
