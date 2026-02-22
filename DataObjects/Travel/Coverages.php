<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class Coverages implements DataObject
{
    public function __construct(
        public readonly float $medicine,
        public readonly float $accident,
        public readonly float $covid,
        public readonly float $evacuation,
        public readonly float $transportation,
        public readonly float $compensation,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            medicine: $data['medicine'],
            accident: $data['accident'],
            covid: $data['covid'],
            evacuation: $data['evacuation'],
            transportation: $data['transportation'],
            compensation: $data['compensation'],
        );
    }

    public function toArray(): array
    {
        return [
            'medicine' => $this->medicine,
            'accident' => $this->accident,
            'covid' => $this->covid,
            'evacuation' => $this->evacuation,
            'transportation' => $this->transportation,
            'compensation' => $this->compensation,
        ];
    }
}
