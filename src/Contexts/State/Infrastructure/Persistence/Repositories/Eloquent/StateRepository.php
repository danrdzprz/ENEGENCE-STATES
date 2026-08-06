<?php

namespace Src\Contexts\State\Infrastructure\Persistence\Repositories\Eloquent;

use App\Models\State as StateModel;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;
use Src\Shared\Application\DTOs\Pagination;
use Src\Shared\Application\DTOs\PaginationOptions;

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
        $query = StateModel::query()->pagination($options, $valid_columns)->toArray();

        return Pagination::create([
            'draw' => $options->draw,
            'recordsTotal' => $query['total'],
            'recordsFiltered' => $query['total'],
            'data' => $query['data'],
        ]);

    }

    public function getStateById(int $id): ?State
    {
        $state = StateModel::query()->find($id);

        if ($state === null) {
            return null;
        }

        return $this->mapToEntity($state);
    }

    public function getStateByCveent(string $cveEnt): ?State
    {
        $state = StateModel::query()
            ->where('cve_ent', $cveEnt)
            ->first();

        if ($state === null) {
            return null;
        }

        return $this->mapToEntity($state);
    }

    public function createState(array $data): State
    {
        $state = StateModel::query()->create($data);

        return $this->mapToEntity($state);
    }

    public function sync(array $data): array
    {
        if (count($data) === 0) {
            return [];
        }

        StateModel::query()->upsert(
            $data,
            ['cvegeo', 'cve_ent'],
            ['nomgeo', 'nom_abrev', 'pob_total', 'pob_femenina', 'pob_masculina', 'updated_at']
        );

        $cvegeoList = array_column($data, 'cvegeo');

        $states = StateModel::query()
            ->whereIn('cvegeo', $cvegeoList)
            ->get();

        return $states->map(fn (StateModel $state): State => $this->mapToEntity($state))->all();
    }

    public function updateState(int $id, array $data): ?State
    {
        $state = StateModel::query()->find($id);

        if ($state === null) {
            return null;
        }

        $state->update($data);

        return $this->mapToEntity($state->fresh());
    }

    public function deleteState(int $id): bool
    {
        $state = StateModel::query()->find($id);

        if ($state === null) {
            return false;
        }

        return (bool) $state->delete();
    }

    private function mapToEntity(StateModel $state): State
    {
        return State::create([
            'cvegeo' => $state->cvegeo,
            'cve_ent' => $state->cve_ent,
            'nomgeo' => $state->nomgeo,
            'nom_abrev' => $state->nom_abrev,
            'pob_total' => (int) $state->pob_total,
            'pob_femenina' => (int) $state->pob_femenina,
            'pob_masculina' => (int) $state->pob_masculina,
        ]);
    }
}
