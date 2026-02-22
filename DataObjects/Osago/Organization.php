<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class Organization implements DataObject
{
    public function __construct(
        public readonly string $inn,
        public readonly string $name,
        public readonly ?string $representativeName,
        public readonly string $address,
        public readonly ?string $position,
        public readonly ?string $checkingAccount,
        public readonly string $phone,
        public readonly ?string $email,
        public readonly string $regionId,
        public readonly string $oked,
        public readonly ?string $ownershipFormId,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            inn: $data['inn'],
            name: $data['name'],
            representativeName: $data['representativeName'] ?? null,
            address: $data['address'],
            position: $data['position'] ?? null,
            checkingAccount: $data['checkingAccount'] ?? null,
            phone: $data['phone'],
            email: $data['email'] ?? null,
            regionId: $data['regionId'],
            oked: $data['oked'],
            ownershipFormId: $data['ownershipFormId'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'inn' => $this->inn,
            'name' => $this->name,
            'representativeName' => $this->representativeName,
            'address' => $this->address,
            'position' => $this->position,
            'checkingAccount' => $this->checkingAccount,
            'phone' => $this->phone,
            'email' => $this->email,
            'regionId' => $this->regionId,
            'oked' => $this->oked,
            'ownershipFormId' => $this->ownershipFormId,
        ];
    }
}
