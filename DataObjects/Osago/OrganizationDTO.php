<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class OrganizationDTO implements DataObject
{
    public function __construct(
        public readonly string $inn,
        public readonly string $name,
        public readonly string $phoneNumber,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            inn: $data['inn'],
            name: $data['name'],
            phoneNumber: $data['phoneNumber'],
        );
    }

    public function toArray(): array
    {
        return [
            'inn' => $this->inn,
            'name' => $this->name,
            'phoneNumber' => substr($this->phoneNumber, -12),
        ];
    }
}
