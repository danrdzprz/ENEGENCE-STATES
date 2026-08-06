<?php

namespace Src\Contexts\State\Application\Services;

use App\Models\State as StateModel;
use Src\Shared\Domain\Contracts\INEGIServiceContract;
use Src\Contexts\State\Application\UseCases\GetStateByCveentUseCase;
use Src\Contexts\State\Application\UseCases\SyncStatesUseCase;

final class SyncStatesFromInegiService
{
    public function __construct(
        private readonly INEGIServiceContract $inegiService,
        private readonly GetStateByCveentUseCase $getStateByCveentUseCase,
        private readonly SyncStatesUseCase $syncStatesUseCase
    ) {}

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

        dd($rows);

        if (count($rows) === 0) {
            return 0;
        }

        $this->syncStatesUseCase->execute($rows);

        return count($rows);
    }
}
