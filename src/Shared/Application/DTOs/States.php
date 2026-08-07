<?php

namespace Src\Shared\Application\DTOs;

readonly class States
{
    /**
     * @param  array<AllStates>  $datos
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
        public string $cve_ent,
        public string $nomgeo,
        public string $nom_abrev,
        public int $pob_total,
        public int $pob_femenina,
        public int $pob_masculina,
        public int $total_viviendas_habitadas,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            cvegeo: $data['cvegeo'],
            cve_ent: $data['cve_ent'],
            nomgeo: $data['nomgeo'],
            nom_abrev: $data['nom_abrev'],
            pob_total: (int) $data['pob_total'],
            pob_femenina: (int) $data['pob_femenina'],
            pob_masculina: (int) $data['pob_masculina'],
            total_viviendas_habitadas: (int) $data['total_viviendas_habitadas'],
        );
    }

    public function toArray(): array
    {
        return [
            'cvegeo' => $this->cvegeo,
            'cve_ent' => $this->cve_ent,
            'nomgeo' => $this->nomgeo,
            'nom_abrev' => $this->nom_abrev,
            'pob_total' => (string) $this->pob_total,
            'pob_femenina' => (string) $this->pob_femenina,
            'pob_masculina' => (string) $this->pob_masculina,
            'total_viviendas_habitadas' => (string) $this->total_viviendas_habitadas,
        ];
    }
}
