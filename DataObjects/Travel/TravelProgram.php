<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class TravelProgram implements DataObject
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly float $liability,
        public readonly ?Coverages $coverages,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            liability: $data['liability'],
            coverages: isset($data['coverages']) ? Coverages::fromArray($data['coverages']) : null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'liability' => $this->liability,
            'coverages' => $this->coverages?->toArray(),
        ];
    }
}
