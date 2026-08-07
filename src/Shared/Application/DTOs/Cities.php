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
        public string $cve_ent,
        public string $cve_mun,
        public string $nomgeo,
        public string $cve_cab,
        public ?string $nom_cab,
        public ?int $pob_total,
        public int $pob_femenina,
        public int $pob_masculina,
        public int $total_viviendas_habitadas,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            cvegeo: $data['cvegeo'],
            cve_ent: $data['cve_ent'],
            cve_mun: $data['cve_mun'],
            nomgeo: $data['nomgeo'],
            cve_cab: $data['cve_cab'],
            nom_cab: $data['nom_cab'] ?? null,
            pob_total: (int) (isset($data['pob_total']) ? $data['pob_total'] : null),
            pob_femenina: (int) (isset($data['pob_femenina']) ? $data['pob_femenina'] : null),
            pob_masculina: (int) (isset($data['pob_masculina']) ? $data['pob_masculina'] : null),
            total_viviendas_habitadas: (int) (isset($data['total_viviendas_habitadas']) ? $data['total_viviendas_habitadas'] : null),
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
