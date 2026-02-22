<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class TravelCountry implements DataObject
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly int $isInSchengen,
        public readonly array $programs,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            isInSchengen: $data['isInSchengen'],
            programs: array_map(fn (array $item) => TravelProgram::fromArray($item), $data['programs']),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'isInSchengen' => $this->isInSchengen,
            'programs' => array_map(fn (TravelProgram $program) => $program->toArray(), $this->programs),
        ];
    }
}
