<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class Policy implements DataObject
{
    public function __construct(
        public readonly string $series,
        public readonly string $number,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            series: $data['series'],
            number: $data['number'],
        );
    }

    public function toArray(): array
    {
        return [
            'series' => $this->series,
            'number' => $this->number,
        ];
    }
}
