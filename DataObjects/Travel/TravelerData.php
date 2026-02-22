<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Travel;

use App\Integrations\Contracts\DataObject;

class TravelerData implements DataObject
{
    public function __construct(
        public readonly ?PersonDTO $person,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            person: isset($data['person']) ? PersonDTO::fromArray($data['person']) : null,
        );
    }

    public function toArray(): array
    {
        return [
            'person' => $this->person?->toArray(),
        ];
    }
}
