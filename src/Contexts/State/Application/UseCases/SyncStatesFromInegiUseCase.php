<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Shared\Domain\Contracts\INEGIServiceContract;

final class SyncStatesFromInegiUseCase
{
    public function __construct(
        private readonly INEGIServiceContract $inegiService,
        private readonly SyncStatesUseCase $syncStatesUseCase,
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

        if (count($rows) === 0) {
            return 0;
        }

        $this->syncStatesUseCase->execute($rows);

        return count($rows);
    }
}
