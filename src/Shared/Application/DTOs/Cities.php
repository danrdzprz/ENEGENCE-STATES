<?php

namespace Src\Shared\Application\DTOs;

readonly class Cities
{
    /**
     * @param  array<City>  $datos
     */
    public function __construct(
        public array $datos,
        public CityMetadatos $metadatos,
        public int $numReg,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            datos: array_map(
                static fn (array $item): City => City::fromArray($item),
                $data['datos']
            ),
            metadatos: CityMetadatos::fromArray($data['metadatos']),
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
                static fn (City $item): array => $item->toArray(),
                $this->datos
            ),
            'metadatos' => $this->metadatos->toArray(),
            'numReg' => $this->numReg,
        ];
    }
}

readonly class City
{
    public function __construct(
        public string $cvegeo,
        public string $cveEnt,
        public string $cveMun,
        public string $nomgeo,
        public string $cveCab,
        public ?string $nomCab,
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
            cveMun: $data['cve_mun'],
            nomgeo: $data['nomgeo'],
            cveCab: $data['cve_cab'],
            nomCab: $data['nom_cab'] ?? null,
            pobTotal: (int) $data['pob_total'],
            pobFemenina: (int) $data['pob_femenina'],
            pobMasculina: (int) $data['pob_masculina'],
            totalViviendasHabitadas: (int) $data['total_viviendas_habitadas'],
        );
    }
}

readonly class CityMetadatos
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
