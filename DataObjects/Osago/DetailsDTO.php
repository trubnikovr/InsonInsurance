<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;
use Carbon\Carbon;

class DetailsDTO implements DataObject
{
    public function __construct(
        public readonly string $startDate,
        public readonly int $period,
        public readonly bool $driverNumberRestricted,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            startDate: $data['startDate'],
            period: $data['period'],
            driverNumberRestricted: $data['driverNumberRestricted'],
        );
    }

    public function toArray(): array
    {
        return [
            'startDate' => Carbon::make($this->startDate)->format('Y-m-d'),
            'period' => $this->period,
            'driverNumberRestricted' => $this->driverNumberRestricted,
        ];
    }
}
