<?php

namespace Src\Contexts\States\Domain\Entities;

final readonly class States
{
    public function __construct(
        public string $cvegeo,
        public string $cve_ent,
        public string $nomgeo,
        public string $nom_abrev,
        public int $pob_total,
        public int $pob_femenina,
        public int $pob_masculina
    ) {}

    public static function create(array $data): static 
    {
        return new self(
            $data['cvegeo'],
            $data['cve_ent'],
            $data['nomgeo'],
            $data['nom_abrev'],
            $data['pob_total'],
            $data['pob_femenina'],
            $data['pob_masculina']
        );
    }
}