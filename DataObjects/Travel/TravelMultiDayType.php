<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class TravelMultiDayType implements DataObject
{
    public function __construct(
        public readonly int $id,
        public readonly int $days,
        public readonly string $name,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            days: $data['days'],
            name: $data['name'],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'days' => $this->days,
            'name' => $this->name,
        ];
    }
}
