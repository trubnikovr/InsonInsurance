<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class FullNameDTO implements DataObject
{
    public function __construct(
        public readonly string $firstname,
        public readonly string $lastname,
        public readonly string $middlename,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            firstname: $data['firstname'],
            lastname: $data['lastname'],
            middlename: $data['middlename'],
        );
    }

    public function toArray(): array
    {
        return [
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'middlename' => $this->middlename,
        ];
    }
}
