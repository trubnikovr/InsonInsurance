<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;
use Carbon\Carbon;

class TechPassportData implements DataObject
{
    public function __construct(
        public readonly string $series,
        public readonly string $number,
        public readonly string $issueDate,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            series: $data['series'],
            number: $data['number'],
            issueDate: $data['issueDate'],
        );
    }

    public function toArray(): array
    {
        return [
            'series' => $this->series,
            'number' => $this->number,
            'issueDate' => Carbon::make($this->issueDate)->format('Y-m-d'),
        ];
    }
}
