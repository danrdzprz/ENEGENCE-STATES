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
                'cve_ent' => $item->cve_ent,
                'nomgeo' => $item->nomgeo,
                'nom_abrev' => $item->nom_abrev,
                'pob_total' => (int) $item->pob_total,
                'pob_femenina' => (int) $item->pob_femenina,
                'pob_masculina' => (int) $item->pob_masculina,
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
