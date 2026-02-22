<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class Details implements DataObject
{
    public function __construct(
        public readonly float $fot,
        public readonly float $okonx,
        public readonly string $startDate,
        public readonly string $endDate,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            fot: $data['fot'],
            okonx: $data['okonx'],
            startDate: $data['startDate'],
            endDate: $data['endDate'],
        );
    }

    public function toArray(): array
    {
        return [
            'fot' => $this->fot,
            'okonx' => $this->okonx,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ];
    }
}
