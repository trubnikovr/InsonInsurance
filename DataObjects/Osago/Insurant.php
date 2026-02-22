<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class Insurant implements DataObject
{
    public function __construct(
        public readonly ?Person $person,
        public readonly ?Organization $organization,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            person: isset($data['person']) ? Person::fromArray($data['person']) : null,
            organization: isset($data['organization']) ? Organization::fromArray($data['organization']) : null,
        );
    }

    public function toArray(): array
    {
        return [
            'person' => $this->person?->toArray(),
            'organization' => $this->organization?->toArray(),
        ];
    }
}
