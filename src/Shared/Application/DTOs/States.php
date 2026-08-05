<?php

namespace App\Shared\Application\DTOs;

use JsonSerializable;

readonly class States
{
    /**
     * @param array<AllStates> $datos
     */
    public function __construct(
        public array $datos,
        public Metadatos $metadatos,
        public int $numReg,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            datos: array_map(
                static fn (array $item): AllStates => AllStates::fromArray($item),
                $data['datos']
            ),
            metadatos: Metadatos::fromArray($data['metadatos']),
            numReg: (int) $data['numReg'],
        );
    }

    public static function fromJson(string $json): self
    {
        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        return self::fromArray($decoded);
    }

    public function toArray(): array
    {
        return [
            'datos' => array_map(
                static fn (AllStates $item): array => $item->toArray(),
                $this->datos
            ),
            'metadatos' => $this->metadatos->toArray(),
            'numReg' => $this->numReg,
        ];
    }
}

readonly class Metadatos
{
    public function __construct(
        public string $fuenteInformacionEstadistica,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            fuenteInformacionEstadistica: $data['Fuente_informacion_estadistica'],
        );
    }

    public function toArray(): array
    {
        return [
            'Fuente_informacion_estadistica' => $this->fuenteInformacionEstadistica,
        ];
    }
}

readonly class AllStates
{
    public function __construct(
        public string $cvegeo,
        public string $cveEnt,
        public string $nomgeo,
        public string $nomAbrev,
        public int $pobTotal,
        public int $pobFemenina,
        public int $pobMasculina,
        public int $totalViviendasHabitadas,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            cvegeo: $data['cvegeo'],
            cveEnt: $data['cve_ent'],
            nomgeo: $data['nomgeo'],
            nomAbrev: $data['nom_abrev'],
            pobTotal: (int) $data['pob_total'],
            pobFemenina: (int) $data['pob_femenina'],
            pobMasculina: (int) $data['pob_masculina'],
            totalViviendasHabitadas: (int) $data['total_viviendas_habitadas'],
        );
    }

    public function toArray(): array
    {
        return [
            'cvegeo' => $this->cvegeo,
            'cve_ent' => $this->cveEnt,
            'nomgeo' => $this->nomgeo,
            'nom_abrev' => $this->nomAbrev,
            'pob_total' => (string) $this->pobTotal,
            'pob_femenina' => (string) $this->pobFemenina,
            'pob_masculina' => (string) $this->pobMasculina,
            'total_viviendas_habitadas' => (string) $this->totalViviendasHabitadas,
        ];
    }
}