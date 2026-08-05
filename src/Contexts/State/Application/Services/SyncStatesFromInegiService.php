<?php

namespace Src\Contexts\State\Application\Services;

use App\Models\State as StateModel;
use Src\Shared\Domain\Contracts\INEGIServiceContract;

final class SyncStatesFromInegiService
{
    public function __construct(private readonly INEGIServiceContract $inegiService) {}

    public function execute(): int
    {
        $states = $this->inegiService->getStates();
        $now = now();

        $rows = array_map(static function ($item) use ($now): array {
            return [
                'cvegeo' => $item->cvegeo,
                'cve_ent' => $item->cveEnt,
                'nomgeo' => $item->nomgeo,
                'nom_abrev' => $item->nomAbrev,
                'pob_total' => (int) $item->pobTotal,
                'pob_femenina' => (int) $item->pobFemenina,
                'pob_masculina' => (int) $item->pobMasculina,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $states->datos);

        if (count($rows) === 0) {
            return 0;
        }

        StateModel::query()->upsert(
            $rows,
            ['cvegeo'],
            ['cve_ent', 'nomgeo', 'nom_abrev', 'pob_total', 'pob_femenina', 'pob_masculina', 'updated_at']
        );

        return count($rows);
    }
}
