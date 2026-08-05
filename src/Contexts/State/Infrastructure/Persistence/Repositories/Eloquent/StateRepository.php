<?php

namespace Src\Contexts\State\Infrastructure\Persistence\Repositories\Eloquent;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;

use Src\Contexts\State\Domain\Entities\State;

use App\Models\State as StateModel;

use App\Shared\Application\DTOs\PaginationOptions;
use App\Shared\Application\DTOs\Pagination; 

class StateRepository implements StateRepositoryContract
{
    public function list(PaginationOptions $options): Pagination
    {
        $valid_columns = [
            'id' => 'states.id',
            'cvegeo' => 'states.cvegeo',
            'cve_ent' => 'states.cve_ent',
            'nomgeo' => 'states.nomgeo',
            'nom_abrev' => 'states.nom_abrev',
            'pob_total' => 'states.pob_total',
            'pob_femenina' => 'states.pob_femenina',
            'pob_masculina' => 'states.pob_masculina',
            'created_at' => 'states.created_at',
            'updated_at' => 'states.updated_at',
        ];
        $query = StateModel::query()->pagination($options, $valid_columns);

        
        return Pagination::create($query);
        
    }
}