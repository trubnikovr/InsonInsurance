<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class Person implements DataObject
{
    public function __construct(
        public readonly int $regionId,
        public readonly int $gender,
        public readonly string $birthDate,
        public readonly string $address,
        public readonly int $residentType,
        public readonly int $countryId,
        public readonly string $phone,
        public readonly string $email,
        public readonly string $activityCode,
        public readonly PassportData $passportData,
        public readonly FullName $fullName,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            regionId: $data['regionId'],
            gender: $data['gender'],
            birthDate: $data['birthDate'],
            address: $data['address'],
            residentType: $data['residentType'],
            countryId: $data['countryId'],
            phone: $data['phone'],
            email: $data['email'],
            activityCode: $data['activityCode'],
            passportData: PassportData::fromArray($data['passportData']),
            fullName: FullName::fromArray($data['fullName']),
        );
    }

    public function toArray(): array
    {
        return [
            'regionId' => $this->regionId,
            'gender' => $this->gender,
            'birthDate' => $this->birthDate,
            'address' => $this->address,
            'residentType' => $this->residentType,
            'countryId' => $this->countryId,
            'phone' => $this->phone,
            'email' => $this->email,
            'activityCode' => $this->activityCode,
            'passportData' => $this->passportData->toArray(),
            'fullName' => $this->fullName->toArray(),
        ];
    }
}
